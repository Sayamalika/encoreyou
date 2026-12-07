<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TiketController extends Controller
{
    public function index(Request $request): View
    {
        $tikets = Tiket::query()
            ->where('id_pemilik', $request->user()->id_user)
            ->with([
                'pesanan:id_pesanan,tgl_pesanan,status',
                'kategoriTiket.jadwalKonser.konser.organizer',
            ])
            ->orderByRaw("CASE status WHEN 'aktif' THEN 1 WHEN 'checkin' THEN 2 WHEN 'refund' THEN 3 ELSE 4 END")
            ->orderByDesc('id_tiket')
            ->get();

        return view('customer.tiket.index', compact('tikets'));
    }
}
