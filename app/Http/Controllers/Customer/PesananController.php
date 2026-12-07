<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'isExpired' => $pesanan->status === Pesanan::STATUS_MENUNGGU_BAYAR
                && $pesanan->batas_pembayaran->isPast(),
        ]);
    }
    public function konfirmasiBayar(Request $request, Pesanan $pesanan): RedirectResponse
{
    $pesanan = $request->user()
        ->pesanan()
        ->with('pembayaran')
        ->findOrFail($pesanan->id_pesanan);

    if ($pesanan->status !== Pesanan::STATUS_MENUNGGU_BAYAR) {
        return back()->with('error', 'Pesanan ini tidak sedang menunggu pembayaran.');
    }

    if ($pesanan->batas_pembayaran->isPast()) {
        return back()->with('error', 'Batas waktu pembayaran sudah kedaluwarsa.');
    }

    $pembayaran = $pesanan->pembayaran
        ->where('status', Pembayaran::STATUS_PENDING)
        ->first();

    if (! $pembayaran) {
        return back()->with('error', 'Data pembayaran pending tidak ditemukan.');
    }

    $validated = $request->validate([
        'nomor_referensi' => ['required', 'string', 'max:100'],
    ], [
        'nomor_referensi.required' => 'Nomor referensi / bukti transfer wajib diisi.',
    ]);

    $pembayaran->update([
        'nomor_referensi' => trim($validated['nomor_referensi']),
        'waktu_bayar' => now(),
    ]);

    return back()->with('status', 'Konfirmasi pembayaran terkirim. Menunggu verifikasi admin.');
}
}
