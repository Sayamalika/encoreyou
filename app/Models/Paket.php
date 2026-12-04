<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    public const JENIS_COUPLE = 'couple';

    public const JENIS_BUNDLING = 'bundling';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_NONAKTIF = 'nonaktif';

    protected $table = 'paket';

    protected $primaryKey = 'id_paket';

    public $timestamps = false;

    protected $fillable = [
        'id_konser',
        'nama_paket',
        'jenis',
        'harga_paket',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga_paket' => 'decimal:2',
        ];
    }

    public function konser(): BelongsTo
    {
        return $this->belongsTo(Konser::class, 'id_konser', 'id_konser');
    }

    public function detailPaket(): HasMany
    {
        return $this->hasMany(DetailPaket::class, 'id_paket', 'id_paket');
    }

    public function pesananPaket(): HasMany
    {
        return $this->hasMany(PesananPaket::class, 'id_paket', 'id_paket');
    }

    public function isAvailableForSale(int $quantity = 1): bool
    {
        $this->loadMissing([
            'konser',
            'detailPaket.kategoriTiket.jadwalKonser.konser',
        ]);

        if (
            $this->status !== self::STATUS_AKTIF
            || $this->konser?->status !== Konser::STATUS_DISETUJUI
            || $this->detailPaket->isEmpty()
        ) {
            return false;
        }

        foreach ($this->detailPaket as $detail) {
            $category = $detail->kategoriTiket;

            if (
                $category === null
                || $category->jadwalKonser?->id_konser !== $this->id_konser
                || ! $category->isAvailableForSale()
                || $category->availableQuantity() < $detail->qty * $quantity
            ) {
                return false;
            }
        }

        return true;
    }
}
