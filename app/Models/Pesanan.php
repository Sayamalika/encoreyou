<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Pesanan extends Model
{
    public const STATUS_MENUNGGU_BAYAR = 'menunggu_bayar';

    public const STATUS_LUNAS = 'lunas';

    public const STATUS_BATAL = 'batal';

    public const STATUS_REFUND_SEBAGIAN = 'refund_sebagian';

    public const STATUS_REFUND = 'refund';

    public const MAX_TICKETS_PER_CONCERT_PER_ACCOUNT = 5;

    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'tgl_pesanan',
        'batas_pembayaran',
        'total_bayar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pesanan' => 'datetime',
            'batas_pembayaran' => 'datetime',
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

    public function pesananKategori(): HasMany
    {
        return $this->hasMany(PesananKategori::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function refund(): HasMany
    {
        return $this->hasMany(Refund::class, 'id_pesanan', 'id_pesanan');
    }

    public function issueTickets(): void
    {
        if ($this->tiket()->exists()) {
            throw new \LogicException('Tiket untuk pesanan ini sudah diterbitkan.');
        }

        $this->loadMissing([
            'pesananKategori',
            'pesananPaket.paket.detailPaket',
        ]);

        if ($this->pesananKategori->isEmpty() && $this->pesananPaket->isEmpty()) {
            throw new \LogicException('Pesanan tidak memiliki item tiket untuk diterbitkan.');
        }

        $tickets = [];

        foreach ($this->pesananKategori as $item) {
            for ($quantity = 0; $quantity < $item->qty; $quantity++) {
                $tickets[] = [
                    'id_pesanan' => $this->id_pesanan,
                    'id_pesanan_paket' => null,
                    'id_kategori' => $item->id_kategori,
                    'id_pemilik' => $this->id_user,
                    'kode_qr' => (string) Str::uuid(),
                    'harga' => $item->harga_satuan,
                    'status' => Tiket::STATUS_AKTIF,
                ];
            }
        }

        foreach ($this->pesananPaket as $item) {
            $ticketCount = $item->paket->detailPaket->sum('qty') * $item->qty;
            if ($ticketCount < 1) {
                throw new \LogicException('Paket dalam pesanan tidak memiliki kategori tiket.');
            }

            $totalCents = $this->amountToCents($item->harga_satuan) * $item->qty;
            $basePriceCents = intdiv($totalCents, $ticketCount);
            $extraCents = $totalCents % $ticketCount;
            $issued = 0;

            foreach ($item->paket->detailPaket as $detail) {
                for ($quantity = 0; $quantity < $detail->qty * $item->qty; $quantity++) {
                    $priceCents = $basePriceCents + ($issued < $extraCents ? 1 : 0);

                    $tickets[] = [
                        'id_pesanan' => $this->id_pesanan,
                        'id_pesanan_paket' => $item->id_pesanan_paket,
                        'id_kategori' => $detail->id_kategori,
                        'id_pemilik' => $this->id_user,
                        'kode_qr' => (string) Str::uuid(),
                        'harga' => sprintf('%d.%02d', intdiv($priceCents, 100), $priceCents % 100),
                        'status' => Tiket::STATUS_AKTIF,
                    ];

                    $issued++;
                }
            }
        }

        if ($tickets !== []) {
            Tiket::query()->insert($tickets);
        }
    }

    private function amountToCents(string|int|float $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', (string) $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
