@extends('layouts.app')

@section('title', 'Transaksi & Refund — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Transaksi &amp; Refund</h1>
        <p class="page-sub">Pantau detail pesanan, pembayaran, dan proses pengajuan refund.</p>
    </div>
</div>

<nav class="tab-bar">
    <a href="{{ route('admin.transaksi.index', ['tab' => 'pesanan']) }}" class="tab-link {{ $tab === 'pesanan' ? 'tab-link-active' : '' }}">Pesanan &amp; Pembayaran</a>
    <a href="{{ route('admin.transaksi.index', ['tab' => 'refund']) }}" class="tab-link {{ $tab === 'refund' ? 'tab-link-active' : '' }}">Persetujuan Refund</a>
</nav>

@if ($tab === 'pesanan')
    <div class="tbl-wrap">
        <table class="tbl">
            <thead>
                <tr><th>ID</th><th>Pembeli</th><th>Tanggal</th><th>Item Pesanan</th><th>Total Bayar</th><th>Pembayaran</th><th>Status Pesanan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $p)
                    <tr>
                        <td class="font-mono">#{{ $p->id_pesanan }}</td>
                        <td>{{ $p->user->nama ?? '-' }}<br><span class="muted">{{ $p->user->email ?? '' }}</span></td>
                        <td class="whitespace-nowrap">{{ $p->tgl_pesanan?->format('d/m/Y H:i') }}</td>
                        <td>
                            @foreach ($p->pesananKategori as $item)
                                <div>{{ $item->qty }}x {{ $item->kategoriTiket->nama_kategori ?? 'Kategori tiket' }}</div>
                            @endforeach
                            @foreach ($p->pesananPaket as $item)
                                <div>{{ $item->qty }}x {{ $item->paket->nama_paket ?? 'Paket tiket' }}</div>
                            @endforeach
                            @if ($p->pesananKategori->isEmpty() && $p->pesananPaket->isEmpty())
                                <span class="muted">Tidak ada rincian item</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap font-mono">Rp{{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                        <td>
                            @forelse ($p->pembayaran as $bayar)
                                <div class="mb-1 flex items-center gap-2 text-xs">
                                    {{ $bayar->metodePembayaran->nama_metode ?? '-' }}
                                    @include('partials.status-badge', ['status' => $bayar->status])
                                </div>
                            @empty
                                <span class="muted">Belum ada pembayaran</span>
                            @endforelse
                        </td>
                        <td>
                            @include('partials.status-badge', ['status' => $p->status])
                        </td>
                        <td>
                            <a href="{{ route('admin.transaksi.show', $p) }}" class="btn btn-outline btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="tbl-empty">Belum ada data pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@else
    <div class="tbl-wrap">
        <table class="tbl">
            <thead>
                <tr><th>ID Refund</th><th>Pesanan &amp; Pembeli</th><th>Alasan</th><th>Nominal</th><th>Status</th><th class="w-[230px]">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($refunds as $r)
                    <tr>
                        <td class="font-mono">#{{ $r->id_refund }}</td>
                        <td>Pesanan #{{ $r->id_pesanan }}<br><span class="muted">{{ $r->pesanan->user->nama ?? '-' }}</span></td>
                        <td>{{ $r->alasan }}</td>
                        <td class="whitespace-nowrap font-mono">Rp{{ number_format($r->nominal, 0, ',', '.') }}</td>
                        <td>@include('partials.status-badge', ['status' => $r->status])</td>
                        <td>
                            @if ($r->status === 'diajukan')
                                <form method="POST" action="{{ route('admin.transaksi.refund', $r) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <button name="aksi" value="setujui" class="btn btn-success btn-sm">Setujui</button>
                                    <button name="aksi" value="tolak" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @elseif ($r->status === 'disetujui')
                                <form method="POST" action="{{ route('admin.transaksi.refund', $r) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button name="aksi" value="selesai" class="btn btn-outline btn-sm">Tandai Dana Cair</button>
                                </form>
                            @else
                                <span class="muted">Diproses {{ $r->tgl_diproses?->format('d/m/Y') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tbl-empty">Belum ada pengajuan refund.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
