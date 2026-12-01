<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Refund extends Model
{
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'refund';
    protected $primaryKey = 'id_refund';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'alasan',
        'status',
        'id_admin',
        'tgl_pengajuan',
        'tgl_diproses',
        'nominal',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pengajuan' => 'datetime',
            'tgl_diproses' => 'datetime',
            'nominal' => 'decimal:2',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }

    public function detailRefund(): HasMany
    {
        return $this->hasMany(DetailRefund::class, 'id_refund', 'id_refund');
    }
}
