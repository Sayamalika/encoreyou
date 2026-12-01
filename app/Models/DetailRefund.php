<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailRefund extends Model
{
    protected $table = 'detail_refund';
    protected $primaryKey = 'id_detail_refund';
    public $timestamps = false;

    protected $fillable = [
        'id_refund',
        'id_tiket',
        'nominal_item',
    ];

    protected function casts(): array
    {
        return [
            'nominal_item' => 'decimal:2',
        ];
    }

    public function refund(): BelongsTo
    {
        return $this->belongsTo(Refund::class, 'id_refund', 'id_refund');
    }

    public function tiket(): BelongsTo
    {
        return $this->belongsTo(Tiket::class, 'id_tiket', 'id_tiket');
    }
}
