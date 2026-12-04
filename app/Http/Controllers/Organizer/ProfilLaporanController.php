<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilLaporanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'laporan');
        $organizer = Auth::user()->organizer ?? new Organizer(['status_verifikasi' => Organizer::STATUS_MENUNGGU]);

        $konsers = $organizer->exists
            ? $organizer->konser()->with(['jadwalKonser.kategoriTiket.tiket'])->orderByDesc('id_konser')->get()
            : collect();

        $selectedKonserId = $request->query('konser');
        $filteredKonsers = $selectedKonserId
            ? $konsers->where('id_konser', (int) $selectedKonserId)
            : $konsers;

        $rows = [];
        foreach ($filteredKonsers as $k) {
            foreach ($k->jadwalKonser as $j) {
                foreach ($j->kategoriTiket as $kat) {
                    $terjual = $kat->tiket->whereIn('status', [Tiket::STATUS_AKTIF, Tiket::STATUS_CHECKIN])->count();
                    $checkin = $kat->tiket->where('status', Tiket::STATUS_CHECKIN)->count();
                    $refund  = $kat->tiket->where('status', Tiket::STATUS_REFUND)->count();
                    $omzet   = $kat->tiket->whereIn('status', [Tiket::STATUS_AKTIF, Tiket::STATUS_CHECKIN])->sum('harga');

                    $rows[] = [
                        'konser' => $k->nama_konser,
                        'sponsor' => $k->nominal_sponsor,
                        'jadwal' => $j->tanggal->format('d M Y') . ($j->sesi ? " ({$j->sesi})" : ''),
                        'lokasi' => $j->lokasi . ($j->kota ? ", {$j->kota}" : ''),
                        'kategori' => $kat->nama_kategori,
                        'kuota' => $kat->kuota,
                        'terjual' => $terjual,
                        'sisa' => max(0, $kat->kuota - $terjual),
                        'checkin' => $checkin,
                        'refund' => $refund,
                        'omzet' => $omzet,
                    ];
                }
            }
        }

        return view('organizer.profil-laporan.index', [
            'tab' => $tab,
            'organizer' => $organizer,
            'konsers' => $konsers,
            'selectedKonserId' => $selectedKonserId,
            'rows' => $rows,
        ]);
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'nama_organizer' => 'required|max:100',
            'kontak' => 'required|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $user = Auth::user();
        if ($user->organizer) {
            $user->organizer->update($data);
        } else {
            Organizer::create(array_merge($data, [
                'id_user' => $user->id_user,
                'status_verifikasi' => Organizer::STATUS_MENUNGGU,
            ]));
        }

        return redirect()->route('organizer.profil-laporan.index', ['tab' => 'profil'])
            ->with('status', 'Profil organizer berhasil disimpan.');
    }
}
