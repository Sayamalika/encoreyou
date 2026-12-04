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
}
