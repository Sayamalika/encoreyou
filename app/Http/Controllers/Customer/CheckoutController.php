<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\KategoriTiket;
use App\Models\MetodePembayaran;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Role;
use App\Models\User;
use App\Services\Customer\ConcertTicketLimit;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(ConcertTicketLimit $ticketLimit): View|RedirectResponse
    {
        $authenticatedUser = Auth::user();

        if ($authenticatedUser !== null) {
            abort_unless(
                $authenticatedUser instanceof User
                    && $authenticatedUser->hasRole(Role::CUSTOMER)
                    && $authenticatedUser->status === User::STATUS_AKTIF,
                403,
            );
        }

        $cart = session('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $items = [];

        foreach ($cart as $line) {
            $type = $line['type'] ?? '';
            $id = (int) ($line['id'] ?? 0);
            $quantity = max(1, (int) ($line['quantity'] ?? 1));

            if ($type === 'kategori') {
                $category = KategoriTiket::with('jadwalKonser.konser')->find($id);
                $items[] = [
                    'name' => $category
                        ? $category->nama_kategori.' — '.$category->jadwalKonser->konser->nama_konser
                        : 'Kategori tiket tidak lagi tersedia',
                    'quantity' => $quantity,
                    'unit_price' => $category?->harga ?? 0,
                    'concert_id' => $category?->jadwalKonser?->id_konser,
                    'ticket_quantity' => $quantity,
                    'available' => $category !== null
                        && $category->isAvailableForSale()
                        && $category->availableQuantity() >= $quantity,
                ];

                continue;
            }

            if ($type === 'paket') {
                $package = Paket::with(['konser', 'detailPaket.kategoriTiket.jadwalKonser.konser'])->find($id);
                $items[] = [
                    'name' => $package
                        ? $package->nama_paket.' — '.$package->konser->nama_konser
                        : 'Paket tiket tidak lagi tersedia',
                    'quantity' => $quantity,
                    'unit_price' => $package?->harga_paket ?? 0,
                    'concert_id' => $package?->id_konser,
                    'ticket_quantity' => $package?->detailPaket->sum('qty') * $quantity,
                    'available' => $package?->isAvailableForSale($quantity) ?? false,
                ];
            }
        }

        $requestedQuantitiesByConcert = collect($items)
            ->filter(fn (array $item) => $item['concert_id'] !== null)
            ->groupBy('concert_id')
            ->map(fn ($concertItems) => $concertItems->sum('ticket_quantity'))
            ->all();
        $existingQuantitiesByConcert = $authenticatedUser instanceof User
            ? $ticketLimit->existingQuantitiesByConcert($authenticatedUser, array_keys($requestedQuantitiesByConcert))
            : array_fill_keys(array_keys($requestedQuantitiesByConcert), 0);
        $exceededConcertIds = $ticketLimit->exceededConcertIds($existingQuantitiesByConcert, $requestedQuantitiesByConcert);

        foreach ($items as &$item) {
            $item['limit_exceeded'] = $item['concert_id'] !== null
                && in_array((int) $item['concert_id'], $exceededConcertIds, true);
            $item['available'] = $item['available'] && ! $item['limit_exceeded'];
        }
        unset($item);

        return view('customer.checkout.create', [
            'items' => $items,
            'total' => collect($items)->sum(fn (array $item) => (float) $item['unit_price'] * $item['quantity']),
            'metodes' => MetodePembayaran::query()
                ->where('status', MetodePembayaran::STATUS_AKTIF)
                ->orderBy('nama_metode')
                ->get(),
            'canCheckout' => collect($items)->every(fn (array $item) => $item['available']),
        ]);
    }

    public function store(Request $request, ConcertTicketLimit $ticketLimit): RedirectResponse
    {
        $authenticatedUser = Auth::user();
        $authenticatedCustomer = $authenticatedUser instanceof User ? $authenticatedUser : null;
        $rules = [
            'id_metode' => [
                'required',
                'integer',
                Rule::exists('metode_pembayaran', 'id_metode')
                    ->where(fn (QueryBuilder $query) => $query->where('status', MetodePembayaran::STATUS_AKTIF)),
            ],
        ];

        if ($authenticatedUser === null) {
            $rules = array_merge($rules, [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
                'no_hp' => ['nullable', 'string', 'max:20'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        } else {
            abort_unless(
                $authenticatedCustomer !== null
                    && $authenticatedCustomer->hasRole(Role::CUSTOMER)
                    && $authenticatedCustomer->status === User::STATUS_AKTIF,
                403,
            );
        }

        $data = $request->validate($rules, [
            'email.unique' => 'Email sudah terdaftar. Silakan masuk untuk melanjutkan checkout.',
        ]);
        $cart = session('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        [$pesanan, $customer] = DB::transaction(function () use ($cart, $data, $authenticatedCustomer, $ticketLimit): array {
            $directLines = [];
            $packageIds = [];
            $categoryIds = [];

            foreach ($cart as $line) {
                $type = $line['type'] ?? '';
                $id = filter_var($line['id'] ?? null, FILTER_VALIDATE_INT);
                $quantity = filter_var($line['quantity'] ?? null, FILTER_VALIDATE_INT);

                if (! in_array($type, ['kategori', 'paket'], true) || $id === false || $id < 1 || $quantity === false || $quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang berisi item yang tidak valid. Periksa kembali item sebelum checkout.',
                    ]);
                }

                if ($type === 'kategori') {
                    $directLines[] = ['id' => $id, 'quantity' => $quantity];
                    $categoryIds[] = $id;

                    continue;
                }

                $packageIds[] = $id;
            }

            $packages = Paket::query()
                ->with(['konser', 'detailPaket'])
                ->whereIn('id_paket', array_unique($packageIds))
                ->orderBy('id_paket')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_paket');

            foreach ($packageIds as $packageId) {
                $package = $packages->get($packageId);

                if ($package === null) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu paket di keranjang sudah tidak tersedia.',
                    ]);
                }

                foreach ($package->detailPaket as $detail) {
                    $categoryIds[] = $detail->id_kategori;
                }
            }

            $categoryIds = array_values(array_unique($categoryIds));

            if ($categoryIds === []) {
                throw ValidationException::withMessages([
                    'cart' => 'Paket di keranjang tidak memiliki kategori tiket yang dapat diterbitkan.',
                ]);
            }

            $categories = KategoriTiket::query()
                ->with('jadwalKonser.konser')
                ->whereIn('id_kategori', $categoryIds)
                ->orderBy('id_kategori')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_kategori');

            if ($categories->count() !== count($categoryIds)) {
                throw ValidationException::withMessages([
                    'cart' => 'Salah satu kategori tiket di keranjang sudah tidak tersedia.',
                ]);
            }

            $requestedQuantities = [];
            $totalCents = 0;

            foreach ($directLines as $line) {
                $category = $categories->get($line['id']);

                if (! $category->isAvailableForSale()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu kategori tiket sudah tidak dijual atau jadwalnya telah dimulai.',
                    ]);
                }

                $requestedQuantities[$category->id_kategori] = ($requestedQuantities[$category->id_kategori] ?? 0) + $line['quantity'];
                $totalCents += $this->amountToCents($category->harga) * $line['quantity'];
            }

            foreach ($packageIds as $packageId) {
                $package = $packages->get($packageId);

                if (
                    ! $package->isAvailableForSale((int) $cart['paket:'.$packageId]['quantity'])
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu paket di keranjang sudah tidak dijual.',
                    ]);
                }

                $packageQuantity = (int) $cart['paket:'.$packageId]['quantity'];

                foreach ($package->detailPaket as $detail) {
                    $category = $categories->get($detail->id_kategori);

                    if (
                        ! $category->isAvailableForSale()
                        || $category->jadwalKonser->id_konser !== $package->id_konser
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => 'Salah satu kategori dalam paket sudah tidak tersedia untuk konser tersebut.',
                        ]);
                    }

                    $requestedQuantities[$category->id_kategori] = ($requestedQuantities[$category->id_kategori] ?? 0)
                        + ($detail->qty * $packageQuantity);
                }

                $totalCents += $this->amountToCents($package->harga_paket) * $packageQuantity;
            }

            foreach ($requestedQuantities as $categoryId => $quantity) {
                if ($categories->get($categoryId)->availableQuantity() < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Kuota tiket tidak mencukupi untuk jumlah yang dipilih. Silakan perbarui keranjang.',
                    ]);
                }
            }

            $customer = $authenticatedCustomer;

            if ($customer === null) {
                $customerRole = Role::query()->where('nama_role', Role::CUSTOMER)->firstOrFail();
                $customer = User::create([
                    'id_role' => $customerRole->id_role,
                    'nama' => $data['nama'],
                    'email' => $data['email'],
                    'password_hash' => Hash::make($data['password']),
                    'no_hp' => $data['no_hp'] ?? null,
                    'status' => User::STATUS_AKTIF,
                ]);
            }

            $customer = User::query()
                ->whereKey($customer->id_user)
                ->lockForUpdate()
                ->firstOrFail();

            $requestedQuantitiesByConcert = [];

            foreach ($requestedQuantities as $categoryId => $quantity) {
                $concertId = (int) $categories->get($categoryId)->jadwalKonser->id_konser;
                $requestedQuantitiesByConcert[$concertId] = ($requestedQuantitiesByConcert[$concertId] ?? 0) + $quantity;
            }

            $existingQuantitiesByConcert = $ticketLimit->existingQuantitiesByConcert(
                $customer,
                array_keys($requestedQuantitiesByConcert),
            );

            if ($ticketLimit->exceedsLimit($existingQuantitiesByConcert, $requestedQuantitiesByConcert)) {
                throw ValidationException::withMessages([
                    'cart' => 'Maksimal 5 tiket per akun untuk satu konser, termasuk seluruh kategori dan isi paket.',
                ]);
            }

            if ($totalCents < 1) {
                throw ValidationException::withMessages([
                    'cart' => 'Total pembayaran harus lebih dari Rp0 untuk membuat pesanan.',
                ]);
            }

            $now = now();
            $pesanan = Pesanan::create([
                'id_user' => $customer->id_user,
                'tgl_pesanan' => $now,
                'batas_pembayaran' => $now->copy()->addMinutes(15),
                'total_bayar' => $this->formatCents($totalCents),
                'status' => Pesanan::STATUS_MENUNGGU_BAYAR,
            ]);

            foreach ($directLines as $line) {
                $category = $categories->get($line['id']);
                $pesanan->pesananKategori()->create([
                    'id_kategori' => $category->id_kategori,
                    'qty' => $line['quantity'],
                    'harga_satuan' => $category->harga,
                ]);
            }

            foreach ($packageIds as $packageId) {
                $package = $packages->get($packageId);
                $pesanan->pesananPaket()->create([
                    'id_paket' => $package->id_paket,
                    'qty' => (int) $cart['paket:'.$packageId]['quantity'],
                    'harga_satuan' => $package->harga_paket,
                ]);
            }

            $pesanan->pembayaran()->create([
                'id_metode' => $data['id_metode'],
                'jumlah' => $this->formatCents($totalCents),
                'status' => Pembayaran::STATUS_PENDING,
            ]);

            return [$pesanan, $customer];
        }, attempts: 3);

        Auth::login($customer);
        $request->session()->regenerate();
        $request->session()->forget('cart');

        return redirect()->route('customer.pesanan.show', $pesanan)
            ->with('status', 'Pesanan dibuat. Selesaikan pembayaran sebelum batas waktu agar kuota tetap tersedia.');
    }

    private function amountToCents(string|int|float $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', (string) $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    private function formatCents(int $amount): string
    {
        return sprintf('%d.%02d', intdiv($amount, 100), $amount % 100);
    }
}
