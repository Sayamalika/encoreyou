@extends('layouts.app')

@section('title', 'Pesanan Saya — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Pesanan Saya</h1>
        <p class="page-sub">Lihat status pembayaran dan tiket yang sudah diterbitkan.</p>
    </div>
</div>

<div class="tbl-wrap">
    <table class="tbl">
        <thead>
            <tr><th>Pesanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($pesanans as $pesanan)
                <tr>
                    <td class="font-mono">#{{ $pesanan->id_pesanan }}</td>
                    <td class="whitespace-nowrap">{{ $pesanan->tgl_pesanan?->format('d/m/Y H:i') }}</td>
                    <td class="whitespace-nowrap font-mono">Rp{{ number_format((float) $pesanan->total_bayar, 0, ',', '.') }}</td>
                    <td>
                        @if ($pesanan->status === \App\Models\Pesanan::STATUS_MENUNGGU_BAYAR && $pesanan->batas_pembayaran->isPast())
                            <span class="badge badge-bad">kedaluwarsa</span>
                        @else
                            @include('partials.status-badge', ['status' => $pesanan->status])
                        @endif
                    </td>
                    <td>
                        @foreach ($pesanan->pembayaran as $pembayaran)
                            <div>{{ $pembayaran->metodePembayaran?->nama_metode ?? '-' }}</div>
                            @include('partials.status-badge', ['status' => $pembayaran->status])
                        @endforeach
                    </td>
                    <td><a href="{{ route('customer.pesanan.show', $pesanan) }}" class="btn btn-outline btn-sm">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="tbl-empty">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
