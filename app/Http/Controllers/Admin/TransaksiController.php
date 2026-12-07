<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Refund;
use App\Models\Tiket;
use App\Models\User;
use App\Services\Customer\ConcertTicketLimit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'pesanan');

        return view('admin.transaksi.index', [
            'tab' => $tab,
            'pesanans' => Pesanan::with([
                'user',
                'pembayaran.metodePembayaran',
                'pesananKategori.kategoriTiket.jadwalKonser.konser',
                'pesananPaket.paket.detailPaket.kategoriTiket',
                'tiket.kategoriTiket.jadwalKonser.konser',
            ])
                ->orderByDesc('tgl_pesanan')
                ->get(),
            'refunds' => Refund::with(['pesanan.user', 'detailRefund.tiket.kategoriTiket.jadwalKonser.konser', 'admin'])
                ->orderByRaw("CASE status WHEN 'diajukan' THEN 1 WHEN 'disetujui' THEN 2 WHEN 'selesai' THEN 3 ELSE 4 END")
                ->orderByDesc('tgl_pengajuan')
                ->get(),
        ]);
    }

    public function prosesRefund(Request $request, Refund $refund)
    {
        $data = $request->validate([
            'aksi' => 'required|in:setujui,tolak,selesai',
        ]);

        DB::transaction(function () use ($refund, $data) {
            $statusMap = [
                'setujui' => Refund::STATUS_DISETUJUI,
                'tolak' => Refund::STATUS_DITOLAK,
                'selesai' => Refund::STATUS_SELESAI,
            ];

            $refund->update([
                'status' => $statusMap[$data['aksi']],
                'id_admin' => Auth::id(),
                'tgl_diproses' => now(),
            ]);

            if ($data['aksi'] === 'setujui') {
                $tiketIds = $refund->detailRefund()->pluck('id_tiket');
                Tiket::whereIn('id_tiket', $tiketIds)->update(['status' => Tiket::STATUS_REFUND]);

                $pesanan = $refund->pesanan;
                $sisaAktif = $pesanan->tiket()->whereNotIn('status', [Tiket::STATUS_REFUND, Tiket::STATUS_BATAL])->count();
                $pesanan->update([
                    'status' => $sisaAktif === 0 ? Pesanan::STATUS_REFUND : Pesanan::STATUS_REFUND_SEBAGIAN,
                ]);
            }
        });

        return redirect()->route('admin.transaksi.index', ['tab' => 'refund'])
            ->with('status', "Pengajuan refund #{$refund->id_refund} diperbarui.");
    }

    public function tolakPesanan(Pesanan $pesanan): RedirectResponse
    {
        DB::transaction(function () use ($pesanan): void {
            $lockedPesanan = Pesanan::query()
                ->whereKey($pesanan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPesanan->status !== Pesanan::STATUS_MENUNGGU_BAYAR) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan ini tidak lagi menunggu pembayaran.',
                ]);
            }

            $pembayaran = $lockedPesanan->pembayaran()
                ->where('status', Pembayaran::STATUS_PENDING)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPesanan->update(['status' => Pesanan::STATUS_BATAL]);
            $pembayaran->update(['status' => Pembayaran::STATUS_GAGAL]);
        }, attempts: 3);

        return redirect()->route('admin.transaksi.index', ['tab' => 'pesanan'])
            ->with('status', "Pesanan #{$pesanan->id_pesanan} ditolak dan kuota tiket dilepas.");
    }

    public function konfirmasiPembayaran(Pesanan $pesanan, ConcertTicketLimit $ticketLimit): RedirectResponse
    {
        $confirmed = DB::transaction(function () use ($pesanan, $ticketLimit): bool {
            $lockedPesanan = Pesanan::query()
                ->whereKey($pesanan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPesanan->status !== Pesanan::STATUS_MENUNGGU_BAYAR) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan ini tidak lagi menunggu pembayaran.',
                ]);
            }

            $pembayaran = $lockedPesanan->pembayaran()
                ->where('status', Pembayaran::STATUS_PENDING)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPesanan->batas_pembayaran->isPast()) {
                $lockedPesanan->update(['status' => Pesanan::STATUS_BATAL]);
                $pembayaran->update(['status' => Pembayaran::STATUS_GAGAL]);

                return false;
            }

            if (
                ! $lockedPesanan->pesananKategori()->exists()
                && ! $lockedPesanan->pesananPaket()->exists()
            ) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan ini tidak memiliki item tiket untuk diterbitkan.',
                ]);
            }

            $customer = User::query()
                ->whereKey($lockedPesanan->id_user)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedPesanan->load([
                'pesananKategori.kategoriTiket.jadwalKonser',
                'pesananPaket.paket.detailPaket.kategoriTiket.jadwalKonser',
            ]);
            $concertIds = $lockedPesanan->pesananKategori
                ->toBase()
                ->map(fn ($item) => $item->kategoriTiket?->jadwalKonser?->id_konser)
                ->merge($lockedPesanan->pesananPaket->toBase()->flatMap(
                    fn ($item) => $item->paket->detailPaket->toBase()->map(
                        fn ($detail) => $detail->kategoriTiket?->jadwalKonser?->id_konser,
                    ),
                ))
                ->filter()
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->all();
            $existingQuantities = $ticketLimit->existingQuantitiesByConcert($customer, $concertIds);

            if ($ticketLimit->exceedsLimit($existingQuantities, array_fill_keys($concertIds, 0))) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan ini tidak dapat dikonfirmasi karena akun akan melebihi batas 5 tiket untuk satu konser.',
                ]);
            }

            if ($pembayaran->jumlah !== $lockedPesanan->total_bayar) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Jumlah pembayaran tidak sesuai dengan total pesanan.',
                ]);
            }

            $pembayaran->update([
                'status' => Pembayaran::STATUS_BERHASIL,
                'waktu_bayar' => now(),
            ]);
            $lockedPesanan->update(['status' => Pesanan::STATUS_LUNAS]);
            $lockedPesanan->issueTickets();

            return true;
        }, attempts: 3);

        if (! $confirmed) {
            return redirect()->route('admin.transaksi.index')
                ->with('error', "Pesanan #{$pesanan->id_pesanan} kedaluwarsa. Pesanan dibatalkan dan kuota dilepas.");
        }

        return redirect()->route('admin.transaksi.index')
            ->with('status', "Pembayaran pesanan #{$pesanan->id_pesanan} dikonfirmasi dan tiket diterbitkan.");
    }
}
