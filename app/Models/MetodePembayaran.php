<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePembayaran extends Model
{
    public const JENIS_TRANSFER = 'transfer';
    public const JENIS_E_WALLET = 'e_wallet';
    public const JENIS_VA = 'va';

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_NONAKTIF = 'nonaktif';

    protected $table = 'metode_pembayaran';
    protected $primaryKey = 'id_metode';
    public $timestamps = false;

    protected $fillable = [
        'nama_metode',
        'jenis',
        'status',
    ];

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_metode', 'id_metode');
    }
}
