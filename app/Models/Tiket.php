<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tiket extends Model
{
    public const STATUS_AKTIF = 'aktif';
    public const STATUS_CHECKIN = 'checkin';
    public const STATUS_REFUND = 'refund';
    public const STATUS_BATAL = 'batal';

    protected $table = 'tiket';
    protected $primaryKey = 'id_tiket';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_pesanan_paket',
        'id_kategori',
        'id_pemilik',
        'kode_qr',
        'harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pesananPaket(): BelongsTo
    {
        return $this->belongsTo(PesananPaket::class, 'id_pesanan_paket', 'id_pesanan_paket');
    }

    public function kategoriTiket(): BelongsTo
    {
        return $this->belongsTo(KategoriTiket::class, 'id_kategori', 'id_kategori');
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pemilik', 'id_user');
    }

    public function transferTiket(): HasMany
    {
        return $this->hasMany(TransferTiket::class, 'id_tiket', 'id_tiket');
    }

    public function checkin(): HasOne
    {
        return $this->hasOne(Checkin::class, 'id_tiket', 'id_tiket');
    }

    public function detailRefund(): HasMany
    {
        return $this->hasMany(DetailRefund::class, 'id_tiket', 'id_tiket');
    }
    public function hasActiveOrCompletedRefund(): bool
    {
        return $this->detailRefund()
            ->whereHas('refund', fn ($q) => $q->whereIn('status', [
                Refund::STATUS_DIAJUKAN,
                Refund::STATUS_DISETUJUI,
                Refund::STATUS_SELESAI,
            ]))
            ->exists();
    }
}
