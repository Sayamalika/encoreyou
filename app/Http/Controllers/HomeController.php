<?php
namespace App\Http\Controllers;

use App\Models\Konser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $searchTerm = trim((string) $request->query('q', ''));

        // Jadwal konser menggunakan waktu lokal Indonesia.
        $nowJakarta = now('Asia/Jakarta');
        $today = $nowJakarta->toDateString();
        $currentTime = $nowJakarta->format('H:i:s');

        // Hanya mengambil jadwal yang belum dimulai.
        $upcomingSchedule = static function (Builder $query) use ($today, $currentTime): void {
            $query->where(function (Builder $dateQuery) use ($today, $currentTime) {
                $dateQuery->whereDate('tanggal', '>', $today)
                    ->orWhere(function (Builder $sameDateQuery) use ($today, $currentTime) {
                        $sameDateQuery->whereDate('tanggal', '=', $today)
                            ->whereTime('jam_mulai', '>=', $currentTime);
                    });
            });
        };

        $events = Konser::query()
            ->select([
                'id_konser',
                'id_organizer',
                'nama_konser',
                'deskripsi',
                'poster',
                'status',
                'tgl_verifikasi',
            ])
            ->where('status', Konser::STATUS_DISETUJUI)
            ->whereHas('jadwalKonser', $upcomingSchedule)

            // Pencarian berdasarkan nama konser atau organizer.
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm) {
                $query->where(function (Builder $searchQuery) use ($searchTerm) {
                    $searchQuery->where(
                        'nama_konser',
                        'ILIKE',
                        "%{$searchTerm}%"
                    )->orWhereHas('organizer', function (Builder $organizerQuery) use ($searchTerm) {
                        $organizerQuery->where(
                            'nama_organizer',
                            'ILIKE',
                            "%{$searchTerm}%"
                        );
                    });
                });
            })

            // Mengambil relasi untuk kebutuhan kartu konser.
            ->with([
                'organizer:id_organizer,nama_organizer',

                'jadwalKonser' => function ($query) use ($upcomingSchedule) {
                    $upcomingSchedule($query);

                    $query->orderBy('tanggal')
                        ->orderBy('jam_mulai')
                        ->with('kategoriTiket:id_kategori,id_jadwal,nama_kategori,harga,kuota');
                },
            ])

            // Mengurutkan berdasarkan tanggal konser terdekat.
            ->withMin([
                'jadwalKonser as tanggal_terdekat' => $upcomingSchedule,
            ], 'tanggal')
            ->orderBy('tanggal_terdekat')
            ->orderBy('nama_konser')
            ->limit(12)
            ->get();

        // Mengambil nama kategori tiket yang benar-benar tersedia.
        $ticketCategories = $events
            ->flatMap(fn ($konser) => $konser->jadwalKonser
                ->flatMap(fn ($jadwal) => $jadwal->kategoriTiket->pluck('nama_kategori')))
            ->filter()
            ->unique()
            ->take(8)
            ->values();

        // Tiga konser pertama menjadi konser unggulan.
        $featuredEvents = $events->take(3);

        // Sisanya ditampilkan pada bagian konser mendatang.
        $upcomingEvents = $events->skip(3)->values();

        return view('welcome', compact(
            'featuredEvents',
            'upcomingEvents',
            'ticketCategories',
            'searchTerm'
        ));
    }
}
