<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenugasanGate extends Model
{
    protected $table = 'penugasan_gate';
    protected $primaryKey = 'id_penugasan';
    public $timestamps = false;

    protected $fillable = [
        'id_petugas',
        'id_jadwal',
        'nama_gate',
    ];

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    public function jadwalKonser(): BelongsTo
    {
        return $this->belongsTo(JadwalKonser::class, 'id_jadwal', 'id_jadwal');
    }
}
