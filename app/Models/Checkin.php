<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Checkin extends Model
{
    protected $table = 'checkin';
    protected $primaryKey = 'id_checkin';
    public $timestamps = false;

    protected $fillable = [
        'id_tiket',
        'id_petugas',
        'nama_gate',
        'waktu_checkin',
    ];

    protected function casts(): array
    {
        return [
            'waktu_checkin' => 'datetime',
        ];
    }

    public function tiket(): BelongsTo
    {
        return $this->belongsTo(Tiket::class, 'id_tiket', 'id_tiket');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }
}
