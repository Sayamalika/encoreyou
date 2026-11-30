<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalKonser extends Model
{
    protected $table = 'jadwal_konser';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;

    protected $fillable = [
        'id_konser',
        'id_venue',
        'tanggal',
        'jam_buka',
        'jam_mulai',
        'sesi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function konser(): BelongsTo
    {
        return $this->belongsTo(Konser::class, 'id_konser', 'id_konser');
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'id_venue', 'id_venue');
    }

    public function kategoriTiket(): HasMany
    {
        return $this->hasMany(KategoriTiket::class, 'id_jadwal', 'id_jadwal');
    }

    public function penugasanGate(): HasMany
    {
        return $this->hasMany(PenugasanGate::class, 'id_jadwal', 'id_jadwal');
    }
}
