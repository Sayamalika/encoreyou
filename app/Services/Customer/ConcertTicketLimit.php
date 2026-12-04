<?php

namespace App\Services\Customer;

use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ConcertTicketLimit
{
    /**
     * @param  array<int>  $concertIds
     * @return array<int, int>
     */
    public function existingQuantitiesByConcert(User $customer, array $concertIds): array
    {
        $concertIds = array_values(array_unique(array_map('intval', $concertIds)));
        $quantities = array_fill_keys($concertIds, 0);

        if ($concertIds === []) {
            return $quantities;
        }

        $ownedTickets = DB::table('tiket')
            ->join('kategori_tiket', 'kategori_tiket.id_kategori', '=', 'tiket.id_kategori')
            ->join('jadwal_konser', 'jadwal_konser.id_jadwal', '=', 'kategori_tiket.id_jadwal')
            ->where('tiket.id_pemilik', $customer->id_user)
            ->whereIn('tiket.status', [Tiket::STATUS_AKTIF, Tiket::STATUS_CHECKIN])
            ->whereIn('jadwal_konser.id_konser', $concertIds)
            ->groupBy('jadwal_konser.id_konser')
            ->selectRaw('jadwal_konser.id_konser, COUNT(*) AS quantity')
            ->pluck('quantity', 'id_konser');

        $pendingDirectOrders = DB::table('pesanan_kategori')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'pesanan_kategori.id_pesanan')
            ->join('kategori_tiket', 'kategori_tiket.id_kategori', '=', 'pesanan_kategori.id_kategori')
            ->join('jadwal_konser', 'jadwal_konser.id_jadwal', '=', 'kategori_tiket.id_jadwal')
            ->where('pesanan.id_user', $customer->id_user)
            ->where('pesanan.status', Pesanan::STATUS_MENUNGGU_BAYAR)
            ->where('pesanan.batas_pembayaran', '>', now())
            ->whereIn('jadwal_konser.id_konser', $concertIds)
            ->groupBy('jadwal_konser.id_konser')
            ->selectRaw('jadwal_konser.id_konser, SUM(pesanan_kategori.qty) AS quantity')
            ->pluck('quantity', 'id_konser');

        $pendingPackageOrders = DB::table('pesanan_paket')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'pesanan_paket.id_pesanan')
            ->join('detail_paket', 'detail_paket.id_paket', '=', 'pesanan_paket.id_paket')
            ->join('kategori_tiket', 'kategori_tiket.id_kategori', '=', 'detail_paket.id_kategori')
            ->join('jadwal_konser', 'jadwal_konser.id_jadwal', '=', 'kategori_tiket.id_jadwal')
            ->where('pesanan.id_user', $customer->id_user)
            ->where('pesanan.status', Pesanan::STATUS_MENUNGGU_BAYAR)
            ->where('pesanan.batas_pembayaran', '>', now())
            ->whereIn('jadwal_konser.id_konser', $concertIds)
            ->groupBy('jadwal_konser.id_konser')
            ->selectRaw('jadwal_konser.id_konser, SUM(detail_paket.qty * pesanan_paket.qty) AS quantity')
            ->pluck('quantity', 'id_konser');

        foreach ([$ownedTickets, $pendingDirectOrders, $pendingPackageOrders] as $groupedQuantities) {
            foreach ($groupedQuantities as $concertId => $quantity) {
                $quantities[(int) $concertId] += (int) $quantity;
            }
        }

        return $quantities;
    }

    /**
     * @param  array<int, int>  $existingQuantities
     * @param  array<int, int>  $requestedQuantities
     */
    public function exceedsLimit(array $existingQuantities, array $requestedQuantities): bool
    {
        return $this->exceededConcertIds($existingQuantities, $requestedQuantities) !== [];
    }

    /**
     * @param  array<int, int>  $existingQuantities
     * @param  array<int, int>  $requestedQuantities
     * @return array<int>
     */
    public function exceededConcertIds(array $existingQuantities, array $requestedQuantities): array
    {
        $exceededConcertIds = [];

        foreach ($requestedQuantities as $concertId => $quantity) {
            if (($existingQuantities[$concertId] ?? 0) + $quantity > Pesanan::MAX_TICKETS_PER_CONCERT_PER_ACCOUNT) {
                $exceededConcertIds[] = (int) $concertId;
            }
        }

        return $exceededConcertIds;
    }
}
