<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konser;
use App\Models\Organizer;
use App\Models\Refund;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'pendingOrganizers' => Organizer::with('user')
                ->where('status_verifikasi', Organizer::STATUS_MENUNGGU)
                ->orderByDesc('id_organizer')
                ->get(),
            'pendingKonsers' => Konser::with('organizer.user')
                ->where('status', Konser::STATUS_DIAJUKAN)
                ->orderBy('tgl_pengajuan')
                ->get(),
            'pendingRefunds' => Refund::with('pesanan.user')
                ->where('status', Refund::STATUS_DIAJUKAN)
                ->orderBy('tgl_pengajuan')
                ->get(),
            'counts' => [
                'organizer' => Organizer::where('status_verifikasi', Organizer::STATUS_MENUNGGU)->count(),
                'konser'    => Konser::where('status', Konser::STATUS_DIAJUKAN)->count(),
                'refund'    => Refund::where('status', Refund::STATUS_DIAJUKAN)->count(),
            ],
        ]);
    }
}
