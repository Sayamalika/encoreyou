@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id_pesanan . ' — EncoreYou')

@section('content')
<a href="{{ route('customer.pesanan.index') }}" class="back-link">&larr; Kembali ke Pesanan Saya</a>

<div class="page-head mt-5">
    <div>
        <h1 class="page-title">Pesanan #{{ $pesanan->id_pesanan }}</h1>
        <p class="page-sub">Dibuat {{ $pesanan->tgl_pesanan?->format('d/m/Y H:i') }}</p>
    </div>
    @if ($isExpired)
        <span class="badge badge-bad">Kedaluwarsa</span>
    @else
        @include('partials.status-badge', ['status' => $pesanan->status])
    @endif
</div>

@if ($pesanan->status === \App\Models\Pesanan::STATUS_MENUNGGU_BAYAR)
    @php
        $pembayaranPending = $pesanan->pembayaran->firstWhere('status', \App\Models\Pembayaran::STATUS_PENDING);
        $jenisMetode = $pembayaranPending?->metodePembayaran?->jenis;
        $tujuanBayar = match ($jenisMetode) {
            'va' => 'Virtual Account BCA: 88010' . str_pad((string) $pesanan->id_pesanan, 8, '0', STR_PAD_LEFT),
            'e_wallet' => 'E-Wallet (GoPay / OVO / DANA): 0812-3456-7890 a.n. EncoreYou Indonesia',
            default => 'Bank Mandiri: 140-00-1234567-8 a.n. PT EncoreYou Ticketing',
        };
    @endphp

    <div class="mb-6 rounded-xl border border-amber-400/40 bg-amber-500/10 p-5 text-sm text-amber-100">
        @if ($isExpired)
            <p class="font-bold text-red-300">Batas pembayaran telah lewat.</p>
            <p class="mt-1">Kuota sudah tidak ditahan dan admin tidak dapat mengonfirmasi pesanan ini.</p>
        @else
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="font-bold text-white">Instruksi Pembayaran ({{ $pembayaranPending?->metodePembayaran?->nama_metode ?? 'Transfer' }})</p>
                    <p class="mt-1">Tujuan Pembayaran: <strong class="font-mono text-[#F2BE4A]">{{ $tujuanBayar }}</strong></p>
                    <p class="mt-1">Total Tagihan: <strong class="font-mono text-[#F2BE4A]">Rp{{ number_format((float) $pesanan->total_bayar, 0, ',', '.') }}</strong></p>
                </div>
                <div class="rounded-lg border border-amber-400/40 bg-[#16151A] px-4 py-2 text-right">
                    <span class="block text-xs text-[#A7A2AE]">Sisa Waktu Bayar</span>
                    <span id="countdown-bayar" data-deadline="{{ $pesanan->batas_pembayaran->toIso8601String() }}" class="font-mono text-lg font-extrabold text-[#F2BE4A]">--:--</span>
                </div>
            </div>

            @if ($pembayaranPending)
                <form method="POST" action="{{ route('customer.pesanan.pembayaran.store', $pesanan) }}" class="mt-4 border-t border-amber-400/20 pt-4">
                    @csrf
                    <label for="nomor_referensi" class="block text-xs font-semibold uppercase tracking-wide text-amber-200">
                        Nomor Referensi / ID Transaksi Transfer
                    </label>
                    <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                        <input
                            type="text"
                            id="nomor_referensi"
                            name="nomor_referensi"
                            value="{{ old('nomor_referensi', $pembayaranPending->nomor_referensi) }}"
                            placeholder="Contoh: TRF-20261204-99182"
                            required
                            class="w-full rounded-lg border border-[#383242] bg-[#16151A] px-3 py-2 font-mono text-sm text-white focus:border-[#F2BE4A] focus:outline-none"
                        >
                        <button type="submit" class="whitespace-nowrap rounded-lg bg-[#F2BE4A] px-4 py-2 font-bold text-[#16151A] hover:opacity-90">
                            Saya Sudah Membayar
                        </button>
                    </div>
                    @error('nomor_referensi')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                    @if ($pembayaranPending->nomor_referensi)
                        <p class="mt-2 text-xs text-emerald-300">
                            Referensi terakhir dikirim: <span class="font-mono">{{ $pembayaranPending->nomor_referensi }}</span> (menunggu verifikasi admin).
                        </p>
                    @endif
                </form>
            @endif
        @endif
    </div>

    @if (! $isExpired)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const el = document.getElementById('countdown-bayar');
                if (!el) return;
                const deadline = new Date(el.dataset.deadline).getTime();

                const timer = setInterval(function () {
                    const diff = deadline - Date.now();
                    if (diff <= 0) {
                        clearInterval(timer);
                        el.textContent = '00:00 (Kedaluwarsa)';
                        return;
                    }
                    const mins = String(Math.floor(diff / 60000)).padStart(2, '0');
                    const secs = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                    el.textContent = mins + ':' + secs;
                }, 1000);
            });
        </script>
    @endif
@endif

<div class="grid gap-6 lg:grid-cols-2">
    <section class="panel panel-body">
        <h2 class="panel-header">Item Pesanan</h2>
        <div class="space-y-4">
            @foreach ($pesanan->pesananKategori as $item)
                <div class="flex justify-between gap-4 border-b border-[#383242] pb-3">
                    <div>
                        <p class="font-bold text-white">{{ $item->kategoriTiket->nama_kategori }}</p>
                        <p class="mt-1 text-sm text-[#A7A2AE]">{{ $item->kategoriTiket->jadwalKonser->konser->nama_konser }}</p>
                        <p class="text-sm text-[#A7A2AE]">{{ $item->qty }} tiket × Rp{{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</p>
                    </div>
                    <p class="whitespace-nowrap font-mono">Rp{{ number_format((float) $item->harga_satuan * $item->qty, 0, ',', '.') }}</p>
                </div>
            @endforeach

            @foreach ($pesanan->pesananPaket as $item)
                <div class="border-b border-[#383242] pb-3">
                    <div class="flex justify-between gap-4">
                        <div>
                            <p class="font-bold text-white">{{ $item->paket->nama_paket }}</p>
                            <p class="mt-1 text-sm text-[#A7A2AE]">{{ $item->qty }} × paket</p>
                        </div>
                        <p class="whitespace-nowrap font-mono">Rp{{ number_format((float) $item->harga_satuan * $item->qty, 0, ',', '.') }}</p>
                    </div>
                    <ul class="mt-2 list-disc pl-5 text-sm text-[#A7A2AE]">
                        @foreach ($item->paket->detailPaket as $detail)
                            <li>{{ $detail->qty * $item->qty }}x {{ $detail->kategoriTiket->nama_kategori }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <div class="mt-5 flex justify-between font-extrabold">
            <span>Total</span>
            <span class="font-mono text-[#F2BE4A]">Rp{{ number_format((float) $pesanan->total_bayar, 0, ',', '.') }}</span>
        </div>
    </section>

    <section class="panel panel-body">
        <h2 class="panel-header">Pembayaran</h2>
        @forelse ($pesanan->pembayaran as $pembayaran)
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="font-bold text-white">{{ $pembayaran->metodePembayaran?->nama_metode ?? 'Metode pembayaran' }}</p>
                    <p class="mt-1 text-sm text-[#A7A2AE]">Rp{{ number_format((float) $pembayaran->jumlah, 0, ',', '.') }}</p>
                </div>
                @include('partials.status-badge', ['status' => $pembayaran->status])
            </div>
        @empty
            <p class="text-sm text-[#A7A2AE]">Belum ada data pembayaran.</p>
        @endforelse

        <h2 class="panel-header mt-8">Tiket</h2>
        @if ($pesanan->status === \App\Models\Pesanan::STATUS_LUNAS)
            @forelse ($pesanan->tiket as $tiket)
                <div class="mb-3 rounded-lg border border-[#383242] bg-[#16151A] p-4">
                    <p class="font-bold text-white">{{ $tiket->kategoriTiket->nama_kategori }}</p>
                    <p class="mt-1 text-xs text-[#A7A2AE]">{{ $tiket->kategoriTiket->jadwalKonser->konser->nama_konser }}</p>
                    <p class="mt-3 break-all font-mono text-sm text-[#F2BE4A]">{{ $tiket->kode_qr }}</p>
                </div>
            @empty
                <p class="text-sm text-[#A7A2AE]">Tiket belum tersedia. Hubungi admin jika pembayaran telah dikonfirmasi.</p>
            @endforelse
        @else
            <p class="text-sm text-[#A7A2AE]">Tiket akan diterbitkan setelah pembayaran dikonfirmasi admin.</p>
        @endif
    </section>
</div>
@endsection
