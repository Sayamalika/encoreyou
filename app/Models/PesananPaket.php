<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PesananPaket extends Model
{
    protected $table = 'pesanan_paket';
    protected $primaryKey = 'id_pesanan_paket';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_paket',
        'qty',
        'harga_satuan',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_satuan' => 'decimal:2',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'id_pesanan_paket', 'id_pesanan_paket');
    }
}
