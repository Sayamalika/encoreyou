<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    public const STATUS_MENUNGGU_BAYAR = 'menunggu_bayar';
    public const STATUS_LUNAS = 'lunas';
    public const STATUS_BATAL = 'batal';
    public const STATUS_REFUND_SEBAGIAN = 'refund_sebagian';
    public const STATUS_REFUND = 'refund';

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'tgl_pesanan',
        'total_bayar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pesanan' => 'datetime',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'id_pesanan', 'id_pesanan');
    }

    public function pesananPaket(): HasMany
    {
        return $this->hasMany(PesananPaket::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function refund(): HasMany
    {
        return $this->hasMany(Refund::class, 'id_pesanan', 'id_pesanan');
    }
}
