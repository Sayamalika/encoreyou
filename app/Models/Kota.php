<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    public const STATUS_AKTIF = 'aktif';
    public const STATUS_NONAKTIF = 'nonaktif';

    protected $table = 'kota';
    protected $primaryKey = 'id_kota';
    public $timestamps = false;

    protected $fillable = [
        'nama_kota',
        'provinsi',
        'status',
    ];

    public function scopeAktif($query)
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /** Jumlah jadwal konser yang memakai kota ini (kota disimpan sebagai teks di jadwal_konser). */
    public function jumlahJadwal(): int
    {
        return JadwalKonser::where('kota', $this->nama_kota)->count();
    }
}
