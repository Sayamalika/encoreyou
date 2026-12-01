<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPaket extends Model
{
    protected $table = 'detail_paket';
    protected $primaryKey = 'id_detail_paket';
    public $timestamps = false;

    protected $fillable = [
        'id_paket',
        'id_kategori',
        'qty',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
        ];
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }

    public function kategoriTiket(): BelongsTo
    {
        return $this->belongsTo(KategoriTiket::class, 'id_kategori', 'id_kategori');
    }
}
