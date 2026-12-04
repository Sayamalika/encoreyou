<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferTiket extends Model
{
    protected $table = 'transfer_tiket';
    protected $primaryKey = 'id_transfer';
    public $timestamps = false;

    protected $fillable = [
        'id_tiket',
        'id_user_asal',
        'id_user_tujuan',
        'waktu_transfer',
    ];

    protected function casts(): array
    {
        return [
            'waktu_transfer' => 'datetime',
        ];
    }

    public function tiket(): BelongsTo
    {
        return $this->belongsTo(Tiket::class, 'id_tiket', 'id_tiket');
    }

    public function userAsal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_asal', 'id_user');
    }

    public function userTujuan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_tujuan', 'id_user');
    }
}
