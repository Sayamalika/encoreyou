<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organizer extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_TERVERIFIKASI = 'terverifikasi';
    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'organizer';
    protected $primaryKey = 'id_organizer';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_organizer',
        'deskripsi',
        'kontak',
        'status_verifikasi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function konser(): HasMany
    {
        return $this->hasMany(Konser::class, 'id_organizer', 'id_organizer');
    }
}
