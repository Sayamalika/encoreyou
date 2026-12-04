<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananKategori extends Model
{
    protected $table = 'pesanan_kategori';

    protected $primaryKey = 'id_pesanan_kategori';

    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_kategori',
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

    public function kategoriTiket(): BelongsTo
    {
        return $this->belongsTo(KategoriTiket::class, 'id_kategori', 'id_kategori');
    }
}
