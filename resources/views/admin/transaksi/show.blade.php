@extends('layouts.app')

@section('title', 'Detail Transaksi #' . $pesanan->id_pesanan . ' — EncoreYou')

@section('content')
<a href="{{ route('admin.transaksi.index') }}" class="back-link">&larr; Kembali ke Transaksi &amp; Refund</a>

<div class="page-head mt-5">
    <div>
        <h1 class="page-title">Detail Transaksi #{{ $pesanan->id_pesanan }}</h1>
        <p class="page-sub">
            Pembeli: <strong class="text-white">{{ $pesanan->user->nama ?? '-' }}</strong> ({{ $pesanan->user->email ?? '-' }})
            &middot; Dibuat {{ $pesanan->tgl_pesanan?->format('d/m/Y H:i') }}
        </p>
    </div>
    @include('partials.status-badge', ['status' => $pesanan->status])
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="panel panel-body">
        <h2 class="panel-header">Rincian Item Pesanan</h2>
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
            <span>Total Tagihan</span>
            <span class="font-mono text-[#F2BE4A]">Rp{{ number_format((float) $pesanan->total_bayar, 0, ',', '.') }}</span>
        </div>
    </section>

    <section class="panel panel-body">
        <h2 class="panel-header">Riwayat Pembayaran</h2>
        <div class="space-y-3">
            @forelse ($pesanan->pembayaran as $pembayaran)
                <div class="flex items-center justify-between gap-4 rounded-lg border border-[#383242] bg-[#16151A] p-3">
                    <div>
                        <p class="font-bold text-white">{{ $pembayaran->metodePembayaran?->nama_metode ?? 'Metode pembayaran' }}</p>
                        <p class="mt-0.5 font-mono text-sm text-[#F2BE4A]">Rp{{ number_format((float) $pembayaran->jumlah, 0, ',', '.') }}</p>
                        @if ($pembayaran->waktu_bayar)
                            <p class="mt-1 text-xs text-[#A7A2AE]">Waktu Bayar: {{ \Illuminate\Support\Carbon::parse($pembayaran->waktu_bayar)->format('d/m/Y H:i:s') }}</p>
                        @endif
                    </div>
                    @include('partials.status-badge', ['status' => $pembayaran->status])
                </div>
            @empty
                <p class="text-sm text-[#A7A2AE]">Belum ada data pembayaran.</p>
            @endforelse
        </div>

        <h2 class="panel-header mt-8">E-Ticket Diterbitkan ({{ $pesanan->tiket->count() }})</h2>
        <div class="space-y-3">
            @forelse ($pesanan->tiket as $tiket)
                <div class="flex items-start justify-between gap-3 rounded-lg border border-[#383242] bg-[#16151A] p-3">
                    <div>
                        <p class="font-bold text-white">{{ $tiket->kategoriTiket->nama_kategori }}</p>
                        <p class="text-xs text-[#A7A2AE]">{{ $tiket->kategoriTiket->jadwalKonser->konser->nama_konser }}</p>
                        <p class="mt-2 break-all font-mono text-xs text-[#F2BE4A]">{{ $tiket->kode_qr }}</p>
                    </div>
                    @include('partials.status-badge', ['status' => $tiket->status])
                </div>
            @empty
                <p class="text-sm text-[#A7A2AE]">Belum ada tiket diterbitkan (pesanan masih menunggu pembayaran).</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
