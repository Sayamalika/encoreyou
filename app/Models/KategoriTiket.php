<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
