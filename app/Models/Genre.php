<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    public const STATUS_AKTIF = 'aktif';
    public const STATUS_NONAKTIF = 'nonaktif';

    protected $table = 'genre';
    protected $primaryKey = 'id_genre';
    public $timestamps = false;

    protected $fillable = [
        'nama_genre',
        'status',
    ];

    public function scopeAktif($query)
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /** Jumlah konser yang memakai genre ini (genre disimpan sebagai teks di tabel konser). */
    public function jumlahKonser(): int
    {
        return Konser::where('genre', $this->nama_genre)->count();
    }
}
