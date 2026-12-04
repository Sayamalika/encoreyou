<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Konser extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'konser';
    protected $primaryKey = 'id_konser';
    public $timestamps = false;

    protected $fillable = [
        'id_organizer',
        'nama_konser',
        'genre',
        'lineup',
        'batas_usia',
        'deskripsi',
        'syarat_ketentuan',
        'poster',
        'nominal_sponsor',
        'status',
        'id_admin_verifikator',
        'tgl_pengajuan',
        'tgl_verifikasi',
        'catatan_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'nominal_sponsor' => 'decimal:2',
            'tgl_pengajuan' => 'datetime',
            'tgl_verifikasi' => 'datetime',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class, 'id_organizer', 'id_organizer');
    }

    public function adminVerifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin_verifikator', 'id_user');
    }

    public function jadwalKonser(): HasMany
    {
        return $this->hasMany(JadwalKonser::class, 'id_konser', 'id_konser');
    }

    public function kategoriTiket(): HasManyThrough
    {
        return $this->hasManyThrough(KategoriTiket::class, JadwalKonser::class, 'id_konser', 'id_jadwal', 'id_konser', 'id_jadwal');
    }

    public function paket(): HasMany
    {
        return $this->hasMany(Paket::class, 'id_konser', 'id_konser');
    }
}
