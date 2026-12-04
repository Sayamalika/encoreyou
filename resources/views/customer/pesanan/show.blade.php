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
    <div class="mb-6 rounded-xl border border-amber-400/40 bg-amber-500/10 p-4 text-sm text-amber-100">
        @if ($isExpired)
            Batas pembayaran telah lewat. Kuota sudah tidak ditahan dan admin tidak dapat mengonfirmasi pesanan ini.
        @else
            Selesaikan pembayaran sebelum <strong>{{ $pesanan->batas_pembayaran->format('d/m/Y H:i') }}</strong>.
            Pembayaran diperiksa admin secara manual. Informasi rekening atau instruksi pembayaran belum tersedia di aplikasi.
        @endif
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
