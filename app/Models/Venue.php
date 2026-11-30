<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $table = 'venue';
    protected $primaryKey = 'id_venue';
    public $timestamps = false;

    protected $fillable = [
        'nama_venue',
        'alamat',
        'kota',
        'kapasitas',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }

    public function jadwalKonser(): HasMany
    {
        return $this->hasMany(JadwalKonser::class, 'id_venue', 'id_venue');
    }
}
