<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $pesanans = $request->user()
            ->pesanan()
            ->with(['pembayaran.metodePembayaran', 'tiket.kategoriTiket.jadwalKonser.konser'])
            ->orderByDesc('tgl_pesanan')
            ->orderByDesc('id_pesanan')
            ->get();

        return view('customer.pesanan.index', compact('pesanans'));
    }

    public function show(Request $request, Pesanan $pesanan): View
    {
        $pesanan = $request->user()
            ->pesanan()
            ->with([
                'pembayaran.metodePembayaran',
                'pesananKategori.kategoriTiket.jadwalKonser.konser',
                'pesananPaket.paket.detailPaket.kategoriTiket',
                'tiket.kategoriTiket.jadwalKonser.konser',
            ])
            ->findOrFail($pesanan->id_pesanan);

        return view('customer.pesanan.show', [
            'pesanan' => $pesanan,
            'isExpired' => false,
        ]);
    }

    public function konfirmasiBayar(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $userId = $request->user()->id_user;

        DB::transaction(function () use ($pesanan, $userId): void {
            $lockedPesanan = Pesanan::query()
                ->whereKey($pesanan->id_pesanan)
                ->where('id_user', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPesanan->status !== Pesanan::STATUS_MENUNGGU_BAYAR) {
                return;
            }

            $pembayaran = $lockedPesanan->pembayaran()
                ->where('status', Pembayaran::STATUS_PENDING)
                ->lockForUpdate()
                ->first();

            if ($pembayaran) {
                $pembayaran->update([
                    'status' => Pembayaran::STATUS_BERHASIL,
                    'waktu_bayar' => now(),
                ]);
            }

            $lockedPesanan->update([
                'status' => Pesanan::STATUS_LUNAS,
            ]);

            $lockedPesanan->issueTickets();
        }, attempts: 3);

        return redirect()
            ->route('customer.pesanan.show', $pesanan)
            ->with('status', 'Pembayaran selesai! E-Ticket Anda sudah aktif dan siap digunakan.');
    }
}
