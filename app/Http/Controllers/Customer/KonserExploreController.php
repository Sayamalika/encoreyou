<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonser;
use App\Models\Konser;
use Illuminate\Http\Request;

class KonserExploreController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kota = trim((string) $request->query('kota', ''));
        $genre = trim((string) $request->query('genre', ''));

        $konsers = Konser::query()
            ->where('status', Konser::STATUS_DISETUJUI)
            ->with([
                'organizer',
                'jadwalKonser' => fn ($query) => $query
                    ->with('kategoriTiket')
                    ->orderBy('tanggal')
                    ->orderBy('jam_mulai'),
            ])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_konser', 'ilike', "%{$q}%")
                        ->orWhere('lineup', 'ilike', "%{$q}%")
                        ->orWhereHas('jadwalKonser', fn ($jq) => $jq->where('lokasi', 'ilike', "%{$q}%"));
                });
            })
            ->when($kota !== '', fn ($query) => $query->whereHas('jadwalKonser', fn ($jq) => $jq->where('kota', $kota)))
            ->when($genre !== '', fn ($query) => $query->where('genre', $genre))
            ->orderByDesc('id_konser')
            ->get();

        $daftarKota = JadwalKonser::whereHas('konser', fn ($kq) => $kq->where('status', Konser::STATUS_DISETUJUI))
            ->where('kota', '!=', '')
            ->distinct()
            ->orderBy('kota')
            ->pluck('kota');

        $daftarGenre = Konser::where('status', Konser::STATUS_DISETUJUI)
            ->whereNotNull('genre')
            ->where('genre', '!=', '')
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre');

        return view('customer.konser.index', [
            'konsers' => $konsers,
            'daftarKota' => $daftarKota,
            'daftarGenre' => $daftarGenre,
            'filters' => ['q' => $q, 'kota' => $kota, 'genre' => $genre],
        ]);
    }

    public function show(Konser $konser)
    {
        if ($konser->status !== Konser::STATUS_DISETUJUI) {
            abort(404);
        }

        $konser->load([
            'organizer',
            'jadwalKonser' => fn ($q) => $q->orderBy('tanggal')->orderBy('jam_mulai'),
            'jadwalKonser.kategoriTiket' => fn ($q) => $q->orderBy('harga'),
            'paket' => fn ($q) => $q->where('status', 'aktif')->orderBy('harga_paket'),
            'paket.detailPaket.kategoriTiket.jadwalKonser',
        ]);

        return view('customer.konser.show', [
            'konser' => $konser,
        ]);
    }
}
