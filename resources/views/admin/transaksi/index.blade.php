@extends('layouts.app')

@section('title', 'Transaksi & Refund — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Transaksi &amp; Refund</h1>
        <p class="page-sub">Pantau pesanan, pembayaran, dan proses pengajuan refund.</p>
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
                            @if ($p->status === \App\Models\Pesanan::STATUS_MENUNGGU_BAYAR && $p->batas_pembayaran->isPast())
                                <span class="badge badge-bad">kedaluwarsa</span>
                            @else
                                @include('partials.status-badge', ['status' => $p->status])
                            @endif
                        </td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="btn btn-outline btn-sm"
                                        onclick="document.getElementById('detail-{{ $p->id_pesanan }}').showModal()">Detail</button>

                                @if ($p->status === \App\Models\Pesanan::STATUS_MENUNGGU_BAYAR)
                                    @if ($p->batas_pembayaran->isFuture())
                                        <form method="POST" action="{{ route('admin.transaksi.konfirmasi', $p) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Konfirmasi</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.transaksi.tolak', $p) }}" onsubmit="return confirm('Tolak pesanan ini? Pesanan akan dibatalkan dan kuota tiket dilepas.')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                    </form>
                                @endif
                            </div>

                            <dialog id="detail-{{ $p->id_pesanan }}"
                                    class="panel w-full max-w-xl text-left text-white backdrop:bg-black/70"
                                    onclick="if (event.target === this) this.close()">
                                <div class="panel-header flex items-center justify-between">
                                    <span>Detail Pesanan #{{ $p->id_pesanan }}</span>
                                    <form method="dialog"><button class="btn btn-outline btn-sm">Tutup</button></form>
                                </div>

                                <div class="panel-body space-y-4 text-sm">
                                    <div>
                                        <div class="font-semibold">{{ $p->user->nama ?? '-' }}</div>
                                        <div class="muted">{{ $p->user->email ?? '' }}</div>
                                        <div class="muted">Dipesan {{ $p->tgl_pesanan?->format('d/m/Y H:i') }}</div>
                                        @if ($p->status === \App\Models\Pesanan::STATUS_MENUNGGU_BAYAR)
                                            <div class="muted">Batas bayar {{ $p->batas_pembayaran->format('d/m/Y H:i') }}</div>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="field-label">Item Pesanan</div>
                                        @foreach ($p->pesananKategori as $item)
                                            @php $kat = $item->kategoriTiket; $jdw = $kat?->jadwalKonser; @endphp
                                            <div class="mb-2">
                                                <strong>{{ $item->qty }}x {{ $kat->nama_kategori ?? 'Kategori tiket' }}</strong>
                                                <div class="muted">
                                                    {{ $jdw?->konser?->nama_konser ?? '-' }}
                                                    @if ($jdw) &middot; {{ $jdw->tanggal->format('d M Y') }} &middot; {{ $jdw->lokasi }}, {{ $jdw->kota }} @endif
                                                </div>
                                            </div>
                                        @endforeach
                                        @foreach ($p->pesananPaket as $item)
                                            <div class="mb-2">
                                                <strong>{{ $item->qty }}x {{ $item->paket->nama_paket ?? 'Paket tiket' }}</strong>
                                                @foreach ($item->paket->detailPaket ?? [] as $dp)
                                                    <div class="muted">{{ $dp->qty }}x {{ $dp->kategoriTiket->nama_kategori ?? '-' }}</div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>

                                    <div>
                                        <div class="field-label">Pembayaran</div>
                                            @forelse ($p->pembayaran as $bayar)
                                                <div class="mb-3">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        {{ $bayar->metodePembayaran->nama_metode ?? '-' }}
                                                        &middot; Rp{{ number_format($bayar->jumlah, 0, ',', '.') }}
                                                        @include('partials.status-badge', ['status' => $bayar->status])
                                                    </div>
                                                    <div class="muted">
                                                        No. Referensi:
                                                        <span class="font-mono text-white">{{ $bayar->nomor_referensi ?: '-' }}</span>
                                                    </div>
                                                    @if ($bayar->waktu_bayar)
                                                        <div class="muted">
                                                            Waktu bayar: {{ \Illuminate\Support\Carbon::parse($bayar->waktu_bayar)->format('d/m/Y H:i') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @empty
                                                <span class="muted">Belum ada pembayaran</span>
                                            @endforelse
                                        <div class="mt-2 font-semibold">Total: Rp{{ number_format($p->total_bayar, 0, ',', '.') }}</div>
                                    </div>

                                    <div>
                                        <div class="field-label">Tiket Terbit ({{ $p->tiket->count() }})</div>
                                        @forelse ($p->tiket as $t)
                                            <div class="flex items-center gap-2">
                                                <span class="font-mono">{{ $t->kode_tiket ?? '#'.$t->id_tiket }}</span>
                                                <span class="muted">{{ $t->kategoriTiket->nama_kategori ?? '-' }}</span>
                                                @include('partials.status-badge', ['status' => $t->status])
                                            </div>
                                        @empty
                                            <span class="muted">Belum ada tiket diterbitkan.</span>
                                        @endforelse
                                    </div>
                                </div>
                            </dialog>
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
