@extends('layouts.app')

@section('title', 'Dashboard Admin — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Dashboard Admin</h1>
        <p class="page-sub">Antrean verifikasi dan refund yang menunggu keputusanmu.</p>
    </div>
</div>

<div class="grid gap-4 md:grid-cols-3">
    <div class="stat-card border-[#F2BE4A]/50">
        <div class="stat-label">Antrean Verifikasi Konser</div>
        <div class="stat-value">{{ $counts['konser'] }}</div>
        <a href="{{ route('admin.verifikasi.index', ['tab' => 'konser']) }}" class="auth-link mt-3 inline-block">Tinjau konser &rarr;</a>
    </div>
    <div class="stat-card border-sky-400/50">
        <div class="stat-label">Antrean Verifikasi Organizer</div>
        <div class="stat-value">{{ $counts['organizer'] }}</div>
        <a href="{{ route('admin.verifikasi.index', ['tab' => 'organizer']) }}" class="auth-link mt-3 inline-block">Tinjau organizer &rarr;</a>
    </div>
    <div class="stat-card border-red-400/50">
        <div class="stat-label">Pengajuan Refund Menunggu</div>
        <div class="stat-value">{{ $counts['refund'] }}</div>
        <a href="{{ route('admin.transaksi.index', ['tab' => 'refund']) }}" class="auth-link mt-3 inline-block">Proses refund &rarr;</a>
    </div>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
    <section class="panel">
        <h2 class="panel-header">Pengajuan Konser Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="tbl !min-w-0">
                <thead>
                    <tr><th>Konser</th><th>Organizer</th><th>Diajukan</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($pendingKonsers as $k)
                        <tr>
                            <td class="font-bold">{{ $k->nama_konser }}</td>
                            <td>{{ $k->organizer->nama_organizer ?? '-' }}</td>
                            <td class="whitespace-nowrap">{{ $k->tgl_pengajuan?->format('d/m/Y H:i') }}</td>
                            <td class="text-right"><a href="{{ route('admin.verifikasi.index', ['tab' => 'konser']) }}" class="btn btn-outline btn-sm">Cek</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="tbl-empty">Tidak ada antrean konser.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2 class="panel-header">Pengajuan Organizer &amp; Refund</h2>
        <div class="overflow-x-auto">
            <table class="tbl !min-w-0">
                <thead>
                    <tr><th>Jenis</th><th>Pemohon</th><th>Keterangan</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($pendingOrganizers as $o)
                        <tr>
                            <td><span class="badge badge-info">Organizer</span></td>
                            <td class="font-bold">{{ $o->nama_organizer }}</td>
                            <td>{{ $o->kontak }}</td>
                            <td class="text-right"><a href="{{ route('admin.verifikasi.index', ['tab' => 'organizer']) }}" class="btn btn-outline btn-sm">Cek</a></td>
                        </tr>
                    @endforeach
                    @foreach ($pendingRefunds as $r)
                        <tr>
                            <td><span class="badge badge-bad">Refund</span></td>
                            <td class="font-bold">{{ $r->pesanan->user->nama ?? '-' }}</td>
                            <td class="font-mono">Rp{{ number_format($r->nominal, 0, ',', '.') }}</td>
                            <td class="text-right"><a href="{{ route('admin.transaksi.index', ['tab' => 'refund']) }}" class="btn btn-outline btn-sm">Cek</a></td>
                        </tr>
                    @endforeach
                    @if ($pendingOrganizers->isEmpty() && $pendingRefunds->isEmpty())
                        <tr><td colspan="4" class="tbl-empty">Tidak ada antrean organizer maupun refund.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
