<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class KategoriTiket extends Model
{
    protected $table = 'kategori_tiket';

    protected $primaryKey = 'id_kategori';

    public $timestamps = false;

    protected $fillable = [
        'id_jadwal',
        'nama_kategori',
        'harga',
        'kuota',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'kuota' => 'integer',
        ];
    }

    public function jadwalKonser(): BelongsTo
    {
        return $this->belongsTo(JadwalKonser::class, 'id_jadwal', 'id_jadwal');
    }

    public function detailPaket(): HasMany
    {
        return $this->hasMany(DetailPaket::class, 'id_kategori', 'id_kategori');
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'id_kategori', 'id_kategori');
    }

    public function pesananKategori(): HasMany
    {
        return $this->hasMany(PesananKategori::class, 'id_kategori', 'id_kategori');
    }

    public function isAvailableForSale(): bool
    {
        $this->loadMissing('jadwalKonser.konser');

        if ($this->jadwalKonser === null || $this->jadwalKonser->konser?->status !== Konser::STATUS_DISETUJUI) {
            return false;
        }

        $startsAt = $this->jadwalKonser->tanggal
            ->copy()
            ->setTimeFromTimeString((string) $this->jadwalKonser->jam_mulai);

        return $startsAt->isFuture();
    }

    public function reservedQuantity(): int
    {
        $sold = $this->tiket()
            ->whereIn('status', [Tiket::STATUS_AKTIF, Tiket::STATUS_CHECKIN])
            ->count();

        $pendingDirectOrders = $this->pesananKategori()
            ->whereHas('pesanan', fn ($query) => $query
                ->where('status', Pesanan::STATUS_MENUNGGU_BAYAR)
                ->where('batas_pembayaran', '>', now()))
            ->sum('qty');

        $pendingPackageOrders = DB::table('detail_paket')
            ->join('pesanan_paket', 'pesanan_paket.id_paket', '=', 'detail_paket.id_paket')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'pesanan_paket.id_pesanan')
            ->where('detail_paket.id_kategori', $this->id_kategori)
            ->where('pesanan.status', Pesanan::STATUS_MENUNGGU_BAYAR)
            ->where('pesanan.batas_pembayaran', '>', now())
            ->sum(DB::raw('detail_paket.qty * pesanan_paket.qty'));

        return (int) $sold + (int) $pendingDirectOrders + (int) $pendingPackageOrders;
    }

    public function availableQuantity(): int
    {
        return max(0, $this->kuota - $this->reservedQuantity());
    }
}
