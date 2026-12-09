<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Refund;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'pesanan');

        return view('admin.transaksi.index', [
            'tab' => $tab,
            'pesanans' => Pesanan::with([
                'user',
                'pembayaran.metodePembayaran',
                'pesananKategori.kategoriTiket.jadwalKonser.konser',
                'pesananPaket.paket.detailPaket.kategoriTiket',
                'tiket.kategoriTiket.jadwalKonser.konser',
            ])
                ->orderByDesc('tgl_pesanan')
                ->get(),
            'refunds' => Refund::with(['pesanan.user', 'detailRefund.tiket.kategoriTiket.jadwalKonser.konser', 'admin'])
                ->orderByRaw("CASE status WHEN 'diajukan' THEN 1 WHEN 'disetujui' THEN 2 WHEN 'selesai' THEN 3 ELSE 4 END")
                ->orderByDesc('tgl_pengajuan')
                ->get(),
        ]);
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load([
            'user',
            'pembayaran.metodePembayaran',
            'pesananKategori.kategoriTiket.jadwalKonser.konser',
            'pesananPaket.paket.detailPaket.kategoriTiket',
            'tiket.kategoriTiket.jadwalKonser.konser',
            'refund.detailRefund',
        ]);

        return view('admin.transaksi.show', compact('pesanan'));
    }

    public function prosesRefund(Request $request, Refund $refund)
    {
        $data = $request->validate([
            'aksi' => 'required|in:setujui,tolak,selesai',
        ]);

        DB::transaction(function () use ($refund, $data) {
            $statusMap = [
                'setujui' => Refund::STATUS_DISETUJUI,
                'tolak' => Refund::STATUS_DITOLAK,
                'selesai' => Refund::STATUS_SELESAI,
            ];

            $refund->update([
                'status' => $statusMap[$data['aksi']],
                'id_admin' => Auth::id(),
                'tgl_diproses' => now(),
            ]);

            if ($data['aksi'] === 'setujui') {
                $tiketIds = $refund->detailRefund()->pluck('id_tiket');
                Tiket::whereIn('id_tiket', $tiketIds)->update(['status' => Tiket::STATUS_REFUND]);

                $pesanan = $refund->pesanan;
                $sisaAktif = $pesanan->tiket()->whereNotIn('status', [Tiket::STATUS_REFUND, Tiket::STATUS_BATAL])->count();
                $pesanan->update([
                    'status' => $sisaAktif === 0 ? Pesanan::STATUS_REFUND : Pesanan::STATUS_REFUND_SEBAGIAN,
                ]);
            }
        });

        return redirect()->route('admin.transaksi.index', ['tab' => 'refund'])
            ->with('status', "Pengajuan refund #{$refund->id_refund} diperbarui.");
    }
}
