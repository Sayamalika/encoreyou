<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonser;
use App\Models\Konser;
use App\Models\Pesanan;
use App\Models\Tiket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonserExploreController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kota = trim((string) $request->query('kota', ''));
        $genre = trim((string) $request->query('genre', ''));
        $nowJakarta = now('Asia/Jakarta');
        $today = $nowJakarta->toDateString();
        $currentTime = $nowJakarta->format('H:i:s');

        $upcomingSchedule = static function (Builder|Relation $query) use ($today, $currentTime): void {
            $query->where(function (Builder $dateQuery) use ($today, $currentTime) {
                $dateQuery->whereDate('tanggal', '>', $today)
                    ->orWhere(function (Builder $sameDateQuery) use ($today, $currentTime) {
                        $sameDateQuery->whereDate('tanggal', '=', $today)
                            ->whereTime('jam_mulai', '>=', $currentTime);
                    });
            });
        };

        $konsers = Konser::query()
            ->where('status', Konser::STATUS_DISETUJUI)
            ->whereHas('jadwalKonser', $upcomingSchedule)
            ->with([
                'organizer',
                'jadwalKonser' => function ($query) use ($upcomingSchedule) {
                    $upcomingSchedule($query);

                    $query->with('kategoriTiket')
                        ->orderBy('tanggal')
                        ->orderBy('jam_mulai');
                },
            ])
            ->when($q !== '', function (Builder $query) use ($q, $upcomingSchedule) {
                $query->where(function (Builder $sub) use ($q, $upcomingSchedule) {
                    $sub->where('nama_konser', 'ilike', "%{$q}%")
                        ->orWhere('lineup', 'ilike', "%{$q}%")
                        ->orWhereHas('jadwalKonser', function (Builder $scheduleQuery) use ($q, $upcomingSchedule) {
                            $upcomingSchedule($scheduleQuery);
                            $scheduleQuery->where('lokasi', 'ilike', "%{$q}%");
                        });
                });
            })
            ->when($kota !== '', function (Builder $query) use ($kota, $upcomingSchedule) {
                $query->whereHas('jadwalKonser', function (Builder $scheduleQuery) use ($kota, $upcomingSchedule) {
                    $upcomingSchedule($scheduleQuery);
                    $scheduleQuery->where('kota', $kota);
                });
            })
            ->when($genre !== '', fn ($query) => $query->where('genre', $genre))
            ->withMin([
                'jadwalKonser as tanggal_terdekat' => $upcomingSchedule,
            ], 'tanggal')
            ->orderBy('tanggal_terdekat')
            ->orderBy('nama_konser')
            ->get();

        $daftarKota = JadwalKonser::query()
            ->where(function (Builder $query) use ($upcomingSchedule) {
                $upcomingSchedule($query);
            })
            ->whereHas('konser', fn ($query) => $query->where('status', Konser::STATUS_DISETUJUI))
            ->where('kota', '!=', '')
            ->distinct()
            ->orderBy('kota')
            ->pluck('kota');

        $daftarGenre = Konser::where('status', Konser::STATUS_DISETUJUI)
            ->whereHas('jadwalKonser', $upcomingSchedule)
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

        $now = now();

        $konser->load([
            'organizer',
            'jadwalKonser' => fn ($q) => $q->orderBy('tanggal')->orderBy('jam_mulai'),
            'jadwalKonser.kategoriTiket' => fn ($q) => $q
                ->orderBy('harga')
                ->withCount(['tiket as tiket_terjual' => fn ($tiketQuery) => $tiketQuery
                    ->whereIn('status', [Tiket::STATUS_AKTIF, Tiket::STATUS_CHECKIN])])
                ->withSum(['pesananKategori as pesanan_pending' => fn ($pesananQuery) => $pesananQuery
                    ->whereHas('pesanan', fn ($query) => $query
                        ->where('status', Pesanan::STATUS_MENUNGGU_BAYAR)
                        ->where('batas_pembayaran', '>', $now))], 'qty'),
            'paket' => fn ($q) => $q->where('status', 'aktif')->orderBy('harga_paket'),
            'paket.detailPaket.kategoriTiket.jadwalKonser.konser',
        ]);

        $kategoriTiket = $konser->jadwalKonser->flatMap(fn ($jadwal) => $jadwal->kategoriTiket);
        $reservasiPaket = [];

        if ($kategoriTiket->isNotEmpty()) {
            $reservasiPaket = DB::table('detail_paket')
                ->join('pesanan_paket', 'pesanan_paket.id_paket', '=', 'detail_paket.id_paket')
                ->join('pesanan', 'pesanan.id_pesanan', '=', 'pesanan_paket.id_pesanan')
                ->whereIn('detail_paket.id_kategori', $kategoriTiket->pluck('id_kategori'))
                ->where('pesanan.status', Pesanan::STATUS_MENUNGGU_BAYAR)
                ->where('pesanan.batas_pembayaran', '>', $now)
                ->groupBy('detail_paket.id_kategori')
                ->selectRaw('detail_paket.id_kategori, SUM(detail_paket.qty * pesanan_paket.qty) as jumlah')
                ->pluck('jumlah', 'id_kategori');
        }

        foreach ($kategoriTiket as $kategori) {
            $kategori->setAttribute('sisa_kuota', max(
                0,
                $kategori->kuota
                    - (int) $kategori->tiket_terjual
                    - (int) $kategori->pesanan_pending
                    - (int) ($reservasiPaket[$kategori->id_kategori] ?? 0),
            ));
        }

        return view('customer.konser.show', [
            'konser' => $konser,
        ]);
    }
}
