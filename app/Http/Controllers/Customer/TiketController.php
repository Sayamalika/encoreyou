<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TiketController extends Controller
{
    public function index(Request $request): View
    {
        $nowJakarta = now('Asia/Jakarta');
        $today = $nowJakarta->toDateString();
        $currentTime = $nowJakarta->format('H:i:s');

        $tikets = Tiket::query()
            ->select('tiket.*')
            ->join('kategori_tiket', 'kategori_tiket.id_kategori', '=', 'tiket.id_kategori')
            ->join('jadwal_konser', 'jadwal_konser.id_jadwal', '=', 'kategori_tiket.id_jadwal')
            ->join('konser', 'konser.id_konser', '=', 'jadwal_konser.id_konser')
            ->where('tiket.id_pemilik', $request->user()->id_user)
            ->with([
                'pesanan:id_pesanan,tgl_pesanan,status',
                'kategoriTiket.jadwalKonser.konser.organizer',
            ])
            ->orderByRaw(
                "CASE WHEN tiket.status = 'aktif' AND NOT EXISTS (
                    SELECT 1
                    FROM detail_refund
                    INNER JOIN refund ON refund.id_refund = detail_refund.id_refund
                    WHERE detail_refund.id_tiket = tiket.id_tiket
                        AND refund.status IN (?, ?, ?)
                ) THEN 0 ELSE 1 END",
                [
                    Refund::STATUS_DIAJUKAN,
                    Refund::STATUS_DISETUJUI,
                    Refund::STATUS_SELESAI,
                ],
            )
            ->orderByRaw(
                'CASE WHEN jadwal_konser.tanggal > ? OR (jadwal_konser.tanggal = ? AND jadwal_konser.jam_mulai >= ?) THEN 0 ELSE 1 END',
                [$today, $today, $currentTime],
            )
            ->orderByRaw(
                'CASE WHEN jadwal_konser.tanggal > ? OR (jadwal_konser.tanggal = ? AND jadwal_konser.jam_mulai >= ?) THEN jadwal_konser.tanggal END ASC',
                [$today, $today, $currentTime],
            )
            ->orderByRaw(
                'CASE WHEN jadwal_konser.tanggal < ? OR (jadwal_konser.tanggal = ? AND jadwal_konser.jam_mulai < ?) THEN jadwal_konser.tanggal END DESC',
                [$today, $today, $currentTime],
            )
            ->orderByRaw(
                'CASE WHEN jadwal_konser.tanggal > ? OR (jadwal_konser.tanggal = ? AND jadwal_konser.jam_mulai >= ?) THEN jadwal_konser.jam_mulai END ASC',
                [$today, $today, $currentTime],
            )
            ->orderByRaw(
                'CASE WHEN jadwal_konser.tanggal < ? OR (jadwal_konser.tanggal = ? AND jadwal_konser.jam_mulai < ?) THEN jadwal_konser.jam_mulai END DESC',
                [$today, $today, $currentTime],
            )
            ->orderBy('konser.nama_konser')
            ->orderByRaw("CASE tiket.status WHEN 'aktif' THEN 1 WHEN 'checkin' THEN 2 WHEN 'refund' THEN 3 ELSE 4 END")
            ->orderByDesc('tiket.id_tiket')
            ->get();

        return view('customer.tiket.index', compact('tikets'));
    }
}
