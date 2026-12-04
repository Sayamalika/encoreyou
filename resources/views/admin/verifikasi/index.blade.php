@extends('layouts.app')

@section('title', 'Verifikasi — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Verifikasi Pengajuan</h1>
        <p class="page-sub">Setujui atau tolak organizer dan konser, lalu tentukan nominal sponsor.</p>
    </div>
</div>

<nav class="tab-bar">
    <a href="{{ route('admin.verifikasi.index', ['tab' => 'konser']) }}" class="tab-link {{ $tab === 'konser' ? 'tab-link-active' : '' }}">Konser &amp; Sponsor</a>
    <a href="{{ route('admin.verifikasi.index', ['tab' => 'organizer']) }}" class="tab-link {{ $tab === 'organizer' ? 'tab-link-active' : '' }}">Organizer</a>
</nav>

@if ($tab === 'konser')
    <div class="tbl-wrap">
        <table class="tbl !min-w-[1000px]">
            <thead>
                <tr>
                    <th>Konser &amp; Organizer</th>
                    <th>Jadwal &amp; Lokasi</th>
                    <th>Tiket</th>
                    <th>Sponsor</th>
                    <th>Status</th>
                    <th class="w-[300px]">Keputusan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($konsers as $k)
                    <tr>
                        <td>
                            <div class="font-bold text-white">{{ $k->nama_konser }}</div>
                            <div class="muted mt-1">Organizer: {{ $k->organizer->nama_organizer ?? '-' }} &middot; {{ $k->genre ?: 'Umum' }} ({{ $k->batas_usia ?: 'Semua Umur' }})</div>
                            @if ($k->lineup)<div class="muted">Lineup: {{ $k->lineup }}</div>@endif
                            @if ($k->catatan_verifikasi)
                                <div class="mt-1 text-xs font-semibold text-red-300">Catatan: {{ $k->catatan_verifikasi }}</div>
                            @endif
                        </td>
                        <td>
                            @foreach ($k->jadwalKonser as $j)
                                <div class="mb-2 text-xs">
                                    <strong class="text-white">{{ $j->tanggal->format('d M Y') }}</strong> ({{ substr($j->jam_mulai, 0, 5) }})<br>
                                    {{ $j->lokasi }}{{ $j->kota ? ', ' . $j->kota : '' }}
                                    @if ($j->alamat)<br><span class="text-[#A7A2AE]">{{ $j->alamat }}</span>@endif
                                </div>
                            @endforeach
                        </td>
                        <td>
                            @foreach ($k->kategoriTiket as $kat)
                                <div class="text-xs">{{ $kat->nama_kategori }}: <span class="font-mono">Rp{{ number_format($kat->harga, 0, ',', '.') }}</span> ({{ $kat->kuota }})</div>
                            @endforeach
                        </td>
                        <td class="whitespace-nowrap font-mono">Rp{{ number_format($k->nominal_sponsor, 0, ',', '.') }}</td>
                        <td>@include('partials.status-badge', ['status' => $k->status])</td>
                        <td>
                            <form method="POST" action="{{ route('admin.verifikasi.konser', $k) }}" class="flex flex-col gap-2">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-2">
                                    <span class="muted whitespace-nowrap">Sponsor Rp</span>
                                    <input type="number" name="nominal_sponsor" class="field-input !py-1.5" min="0" step="1000"
                                           value="{{ old('nominal_sponsor', (int) $k->nominal_sponsor) }}">
                                </div>
                                <input type="text" name="catatan_verifikasi" class="field-input !py-1.5"
                                       placeholder="Catatan (wajib jika ditolak)" value="{{ $k->catatan_verifikasi }}">
                                <div class="flex gap-2">
                                    <button name="status" value="disetujui" class="btn btn-success btn-sm flex-1">Setujui</button>
                                    <button name="status" value="ditolak" class="btn btn-danger btn-sm flex-1">Tolak</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tbl-empty">Belum ada konser yang diajukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@else
    <div class="tbl-wrap">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Nama Organizer</th>
                    <th>Akun Pemilik</th>
                    <th>Kontak</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th class="w-[190px]">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($organizers as $o)
                    <tr>
                        <td class="font-bold text-white">{{ $o->nama_organizer }}</td>
                        <td>{{ $o->user->nama ?? '-' }}<br><span class="muted">{{ $o->user->email ?? '' }}</span></td>
                        <td>{{ $o->kontak }}</td>
                        <td>{{ $o->deskripsi ?: '-' }}</td>
                        <td>@include('partials.status-badge', ['status' => $o->status_verifikasi])</td>
                        <td>
                            <form method="POST" action="{{ route('admin.verifikasi.organizer', $o) }}" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <button name="status_verifikasi" value="terverifikasi" class="btn btn-success btn-sm">Verifikasi</button>
                                <button name="status_verifikasi" value="ditolak" class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tbl-empty">Belum ada data organizer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
