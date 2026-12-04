<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $organizer = Auth::user()->organizer;

        $konsers = $organizer
            ? $organizer->konser()->with(['jadwalKonser.kategoriTiket.tiket'])->orderByDesc('id_konser')->get()
            : collect();

        $totalTiketTerjual = 0;
        $totalPendapatan = 0;
        $totalCheckin = 0;

        foreach ($konsers as $k) {
            foreach ($k->jadwalKonser as $j) {
                foreach ($j->kategoriTiket as $kat) {
                    $terjual = $kat->tiket->whereIn('status', [Tiket::STATUS_AKTIF, Tiket::STATUS_CHECKIN]);
                    $totalTiketTerjual += $terjual->count();
                    $totalPendapatan += $terjual->sum('harga');
                    $totalCheckin += $kat->tiket->where('status', Tiket::STATUS_CHECKIN)->count();
                }
            }
        }

        return view('organizer.dashboard', [
            'organizer' => $organizer,
            'konsers' => $konsers,
            'stats' => [
                'total_konser' => $konsers->count(),
                'tiket_terjual' => $totalTiketTerjual,
                'pendapatan' => $totalPendapatan,
                'checkin' => $totalCheckin,
            ],
        ]);
    }
}
