<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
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
}
