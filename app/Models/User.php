<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_NONAKTIF = 'nonaktif';

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'id_role',
        'nama',
        'email',
        'password_hash',
        'no_hp',
        'status',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'created_at' => 'datetime',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function hasRole(string|int ...$roles): bool
    {
        $namaRole = $this->role?->nama_role;

        foreach ($roles as $role) {
            if (is_numeric($role) && (int) $this->id_role === (int) $role) {
                return true;
            }

            if (is_string($role) && $namaRole === $role) {
                return true;
            }
        }

        return false;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function organizer(): HasOne
    {
        return $this->hasOne(Organizer::class, 'id_user', 'id_user');
    }

    public function konserDiverifikasi(): HasMany
    {
        return $this->hasMany(Konser::class, 'id_admin_verifikator', 'id_user');
    }

    public function penugasanGate(): HasMany
    {
        return $this->hasMany(PenugasanGate::class, 'id_petugas', 'id_user');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_user', 'id_user');
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'id_pemilik', 'id_user');
    }

    public function transferAsal(): HasMany
    {
        return $this->hasMany(TransferTiket::class, 'id_user_asal', 'id_user');
    }

    public function transferTujuan(): HasMany
    {
        return $this->hasMany(TransferTiket::class, 'id_user_tujuan', 'id_user');
    }

    public function checkinDiproses(): HasMany
    {
        return $this->hasMany(Checkin::class, 'id_petugas', 'id_user');
    }

    public function refundDiproses(): HasMany
    {
        return $this->hasMany(Refund::class, 'id_admin', 'id_user');
    }
}
