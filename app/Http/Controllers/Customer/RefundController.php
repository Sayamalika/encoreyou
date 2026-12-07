<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DetailRefund;
use App\Models\Pesanan;
use App\Models\Refund;
use App\Models\Tiket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RefundController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id_user;

        $pesanans = Pesanan::query()
            ->where('id_user', $userId)
            ->whereIn('status', [Pesanan::STATUS_LUNAS, Pesanan::STATUS_REFUND_SEBAGIAN])
            ->with([
                'tiket' => fn ($q) => $q->where('id_pemilik', $userId)
                    ->where('status', Tiket::STATUS_AKTIF)
                    ->whereDoesntHave('detailRefund.refund', fn ($rq) => $rq->whereIn('status', [
                        Refund::STATUS_DIAJUKAN,
                        Refund::STATUS_DISETUJUI,
                        Refund::STATUS_SELESAI,
                    ]))
                    ->with('kategoriTiket.jadwalKonser.konser'),
            ])
            ->orderByDesc('tgl_pesanan')
            ->get()
            ->filter(fn (Pesanan $p) => $p->tiket->isNotEmpty())
            ->values();

        $riwayatRefund = Refund::query()
            ->whereHas('pesanan', fn ($q) => $q->where('id_user', $userId))
            ->with([
                'pesanan',
                'detailRefund.tiket.kategoriTiket.jadwalKonser.konser',
            ])
            ->orderByDesc('tgl_pengajuan')
            ->get();

        return view('customer.refund.index', compact('pesanans', 'riwayatRefund'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_pesanan' => ['required', 'integer'],
            'tiket_ids' => ['required', 'array', 'min:1'],
            'tiket_ids.*' => ['integer'],
            'rekening_tujuan' => ['required', 'string', 'min:6', 'max:150'],
            'alasan' => ['required', 'string', 'min:10', 'max:400'],
        ], [
            'tiket_ids.required' => 'Pilih minimal satu tiket yang ingin di-refund.',
            'tiket_ids.min' => 'Pilih minimal satu tiket yang ingin di-refund.',
            'rekening_tujuan.required' => 'Rekening atau e-wallet tujuan pengembalian dana wajib diisi.',
            'alasan.required' => 'Alasan pengajuan refund wajib diisi.',
            'alasan.min' => 'Alasan refund minimal 10 karakter.',
        ]);

        $userId = $request->user()->id_user;
        $tiketIds = array_values(array_unique(array_map('intval', $validated['tiket_ids'])));

        DB::transaction(function () use ($userId, $validated, $tiketIds): void {
            $pesanan = Pesanan::query()
                ->where('id_pesanan', $validated['id_pesanan'])
                ->where('id_user', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            $tikets = Tiket::query()
                ->where('id_pesanan', $pesanan->id_pesanan)
                ->where('id_pemilik', $userId)
                ->whereIn('id_tiket', $tiketIds)
                ->with('kategoriTiket')
                ->lockForUpdate()
                ->get();

            if ($tikets->count() !== count($tiketIds)) {
                throw ValidationException::withMessages([
                    'tiket_ids' => 'Sebagian tiket tidak valid atau bukan milik akun Anda.',
                ]);
            }

            foreach ($tikets as $tiket) {
                if ($tiket->status !== Tiket::STATUS_AKTIF) {
                    throw ValidationException::withMessages([
                        'tiket_ids' => "Tiket #{$tiket->id_tiket} tidak berstatus aktif dan tidak dapat di-refund.",
                    ]);
                }

                if ($tiket->hasActiveOrCompletedRefund()) {
                    throw ValidationException::withMessages([
                        'tiket_ids' => "Tiket #{$tiket->id_tiket} sudah memiliki pengajuan refund yang sedang diproses atau selesai.",
                    ]);
                }
            }

            $totalHargaDasarPesanan = $pesanan->tiket()->with('kategoriTiket')->get()
                ->sum(fn (Tiket $t) => (float) ($t->kategoriTiket?->harga ?? 0));
            $rasioBayar = $totalHargaDasarPesanan > 0
                ? ((float) $pesanan->total_bayar / $totalHargaDasarPesanan)
                : 1.0;

            $items = [];
            $totalRefund = 0.0;

            foreach ($tikets as $tiket) {
                $hargaDasar = (float) ($tiket->kategoriTiket?->harga ?? 0);
                $nominalItem = round($hargaDasar * $rasioBayar, 2);
                $totalRefund += $nominalItem;

                $items[] = [
                    'id_tiket' => $tiket->id_tiket,
                    'nominal_item' => $nominalItem,
                ];
            }

            $refund = Refund::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'alasan' => '[Tujuan Dana: ' . trim($validated['rekening_tujuan']) . '] ' . trim($validated['alasan']),
                'status' => Refund::STATUS_DIAJUKAN,
                'tgl_pengajuan' => now(),
                'nominal' => $totalRefund,
            ]);

            foreach ($items as $item) {
                DetailRefund::create([
                    'id_refund' => $refund->id_refund,
                    'id_tiket' => $item['id_tiket'],
                    'nominal_item' => $item['nominal_item'],
                ]);
            }
        });

        return redirect()
            ->route('customer.refund.index')
            ->with('status', 'Pengajuan refund berhasil dikirim dan menunggu verifikasi Admin. QR Code tiket yang diajukan dinonaktifkan sementara.');
    }
}
