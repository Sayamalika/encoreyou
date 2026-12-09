@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id_pesanan . ' — EncoreYou')

@section('content')
<a href="{{ route('customer.pesanan.index') }}" class="back-link">&larr; Kembali ke Pesanan Saya</a>

<div class="page-head mt-5">
    <div>
        <h1 class="page-title">Pesanan #{{ $pesanan->id_pesanan }}</h1>
        <p class="page-sub">Dibuat {{ $pesanan->tgl_pesanan?->format('d/m/Y H:i') }}</p>
    </div>
    @include('partials.status-badge', ['status' => $pesanan->status])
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

    <div class="mb-6 rounded-xl border border-emerald-400/40 bg-emerald-500/10 p-5 text-sm text-emerald-100">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="font-bold text-white">Instruksi Pembayaran ({{ $pembayaranPending?->metodePembayaran?->nama_metode ?? 'Transfer' }})</p>
                <p class="mt-1">Tujuan Pembayaran: <strong class="font-mono text-[#F2BE4A]">{{ $tujuanBayar }}</strong></p>
                <p class="mt-1">Total Tagihan: <strong class="font-mono text-[#F2BE4A]">Rp{{ number_format((float) $pesanan->total_bayar, 0, ',', '.') }}</strong></p>
            </div>

            <form method="POST" action="{{ route('customer.pesanan.pembayaran.store', $pesanan) }}">
                @csrf
                <button type="submit" class="cursor-pointer whitespace-nowrap rounded-lg bg-emerald-500 px-5 py-2.5 font-extrabold text-[#16151A] shadow-sm transition hover:bg-emerald-400">
                    Pembayaran Selesai
                </button>
            </form>
        </div>
    </div>
@elseif ($pesanan->status === \App\Models\Pesanan::STATUS_LUNAS)
    <div class="mb-6 flex flex-col justify-between gap-3 rounded-xl border border-emerald-400/40 bg-emerald-500/15 px-5 py-4 sm:flex-row sm:items-center">
        <div class="flex items-center gap-2.5">
            <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
            <span class="text-sm font-extrabold text-emerald-300">Pembayaran Lunas &mdash; E-Ticket Anda Sudah Aktif</span>
        </div>
        <a href="{{ route('customer.tiket.index') }}" class="inline-flex h-9 items-center justify-center rounded-lg bg-[#F2BE4A] px-4 text-xs font-extrabold text-[#16151A] hover:opacity-90">
            Lihat E-Ticket &amp; QR Code
        </a>
    </div>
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
                    @if ($pembayaran->waktu_bayar)
                        <p class="mt-0.5 text-xs text-[#A7A2AE]">Dibayar: {{ \Illuminate\Support\Carbon::parse($pembayaran->waktu_bayar)->format('d/m/Y H:i') }}</p>
                    @endif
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
                <p class="text-sm text-[#A7A2AE]">Tiket belum tersedia.</p>
            @endforelse
        @else
            <p class="text-sm text-[#A7A2AE]">Klik tombol <strong>Pembayaran Selesai</strong> di atas untuk menerbitkan e-ticket Anda.</p>
        @endif

    </section>
</div>
@endsection
