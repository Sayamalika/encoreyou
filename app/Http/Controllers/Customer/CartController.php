<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\KategoriTiket;
use App\Models\Paket;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $items = [];

        foreach ($cart as $line) {
            $type = $line['type'] ?? '';
            $id = (int) ($line['id'] ?? 0);
            $quantity = max(1, (int) ($line['quantity'] ?? 1));

            if ($type === 'kategori') {
                $category = KategoriTiket::with('jadwalKonser.konser')->find($id);

                $items[] = [
                    'type' => $type,
                    'id' => $id,
                    'quantity' => $quantity,
                    'name' => $category
                        ? $category->nama_kategori.' — '.$category->jadwalKonser->konser->nama_konser
                        : 'Kategori tiket tidak lagi tersedia',
                    'concert' => $category?->jadwalKonser?->konser?->nama_konser,
                    'details' => [],
                    'unit_price' => $category?->harga ?? 0,
                    'max_quantity' => Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT,
                    'available' => $category !== null
                        && $category->isAvailableForSale()
                        && $category->availableQuantity() >= $quantity,
                ];

                continue;
            }

            if ($type === 'paket') {
                $package = Paket::with([
                    'konser',
                    'detailPaket.kategoriTiket.jadwalKonser.konser',
                ])->find($id);

                $items[] = [
                    'type' => $type,
                    'id' => $id,
                    'quantity' => $quantity,
                    'name' => $package
                        ? $package->nama_paket.' — '.$package->konser->nama_konser
                        : 'Paket tiket tidak lagi tersedia',
                    'concert' => $package?->konser?->nama_konser,
                    'details' => $package?->detailPaket
                        ->map(fn ($detail) => $detail->qty.'x '.$detail->kategoriTiket->nama_kategori)
                        ->all() ?? [],
                    'unit_price' => $package?->harga_paket ?? 0,
                    'max_quantity' => max(
                        1,
                        intdiv(
                            Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT,
                            max(1, $package?->detailPaket->sum('qty') ?? 1),
                        ),
                    ),
                    'available' => $package?->isAvailableForSale($quantity) ?? false,
                ];
            }
        }

        return view('customer.cart.index', [
            'items' => $items,
            'total' => collect($items)->sum(fn (array $item) => (float) $item['unit_price'] * $item['quantity']),
        ]);
    }

    public function addCategory(Request $request, KategoriTiket $kategoriTiket): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT],
        ]);

        $kategoriTiket->loadMissing('jadwalKonser.konser');
        $cart = session('cart', []);
        $alreadyAdded = (int) ($cart['kategori:'.$kategoriTiket->id_kategori]['quantity'] ?? 0);

        if ($alreadyAdded + (int) $data['quantity'] > Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT) {
            return back()->withErrors(['quantity' => 'Maksimal 5 tiket per akun untuk satu konser.']);
        }

        if (
            ! $kategoriTiket->isAvailableForSale()
            || $kategoriTiket->availableQuantity() < $alreadyAdded + (int) $data['quantity']
        ) {
            return back()->withErrors(['cart' => 'Kategori tiket ini sudah tidak tersedia untuk dibeli.']);
        }

        $this->addToCart('kategori', $kategoriTiket->id_kategori, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('status', 'Tiket ditambahkan ke keranjang.');
    }

    public function addPackage(Request $request, Paket $paket): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT],
        ]);

        $paket->loadMissing(['konser', 'detailPaket.kategoriTiket.jadwalKonser.konser']);
        $cart = session('cart', []);
        $alreadyAdded = (int) ($cart['paket:'.$paket->id_paket]['quantity'] ?? 0);

        $ticketsPerPackage = $paket->detailPaket->sum('qty');

        if ($ticketsPerPackage * ($alreadyAdded + (int) $data['quantity']) > Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT) {
            return back()->withErrors(['quantity' => 'Maksimal 5 tiket per akun untuk satu konser, termasuk isi paket.']);
        }

        if (! $paket->isAvailableForSale($alreadyAdded + (int) $data['quantity'])) {
            return back()->withErrors(['cart' => 'Paket ini sudah tidak tersedia untuk dibeli.']);
        }

        $this->addToCart('paket', $paket->id_paket, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('status', 'Paket ditambahkan ke keranjang.');
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        abort_unless(in_array($type, ['kategori', 'paket'], true), 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT],
        ]);

        $cart = session('cart', []);
        $key = $type.':'.$id;

        if (! array_key_exists($key, $cart)) {
            abort(404);
        }

        if ($type === 'paket') {
            $package = Paket::with('detailPaket')->find($id);
            $ticketsPerPackage = $package?->detailPaket->sum('qty') ?? 0;

            if (
                $ticketsPerPackage < 1
                || $ticketsPerPackage * (int) $data['quantity'] > Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT
            ) {
                return back()->withErrors(['quantity' => 'Maksimal 5 tiket per akun untuk satu konser, termasuk isi paket.']);
            }
        }

        $cart[$key]['quantity'] = (int) $data['quantity'];
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('status', 'Jumlah item diperbarui.');
    }

    public function remove(string $type, int $id): RedirectResponse
    {
        abort_unless(in_array($type, ['kategori', 'paket'], true), 404);

        $cart = session('cart', []);
        unset($cart[$type.':'.$id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('status', 'Item dihapus dari keranjang.');
    }

    private function addToCart(string $type, int $id, int $quantity): void
    {
        $cart = session('cart', []);
        $key = $type.':'.$id;

        $cart[$key] = [
            'type' => $type,
            'id' => $id,
            'quantity' => (int) ($cart[$key]['quantity'] ?? 0) + $quantity,
        ];

        session(['cart' => $cart]);
    }
}
