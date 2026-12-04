@extends('layouts.app')

@section('title', 'Profil & Laporan — EncoreYou')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Profil &amp; Laporan</h1>
        <p class="page-sub">Ringkasan penjualan per konser dan profil penyelenggara.</p>
    </div>
</div>

<nav class="tab-bar">
    <a href="{{ route('organizer.profil-laporan.index', ['tab' => 'laporan']) }}" class="tab-link {{ $tab === 'laporan' ? 'tab-link-active' : '' }}">Laporan Penjualan</a>
    <a href="{{ route('organizer.profil-laporan.index', ['tab' => 'profil']) }}" class="tab-link {{ $tab === 'profil' ? 'tab-link-active' : '' }}">Profil Organizer</a>
</nav>

@if ($tab === 'profil')
    <div class="panel panel-body max-w-2xl">
        <div class="mb-5 flex items-center gap-2 text-sm">
            Status Verifikasi: @include('partials.status-badge', ['status' => $organizer->status_verifikasi])
        </div>

        <form method="POST" action="{{ route('organizer.profil-laporan.profil.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="field">
                <label class="field-label" for="nama_organizer">Nama Organizer</label>
                <input id="nama_organizer" type="text" name="nama_organizer" class="field-input" maxlength="100" required
                       value="{{ old('nama_organizer', $organizer->nama_organizer) }}">
                @error('nama_organizer')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label class="field-label" for="kontak">Kontak (Email / WhatsApp)</label>
                <input id="kontak" type="text" name="kontak" class="field-input" maxlength="100" required
                       value="{{ old('kontak', $organizer->kontak) }}">
                @error('kontak')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label class="field-label" for="deskripsi">Deskripsi Organizer</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="field-input">{{ old('deskripsi', $organizer->deskripsi) }}</textarea>
                @error('deskripsi')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <button class="btn btn-primary">Simpan Profil</button>
        </form>
    </div>
@else
    <form method="GET" class="mb-5 grid gap-3 md:grid-cols-[320px_auto]">
        <input type="hidden" name="tab" value="laporan">
        <select name="konser" class="field-input">
            <option value="">Semua Konser</option>
            @foreach ($konsers as $k)
                <option value="{{ $k->id_konser }}" @selected((string) $selectedKonserId === (string) $k->id_konser)>{{ $k->nama_konser }}</option>
            @endforeach
        </select>
        <div><button class="btn btn-secondary">Filter</button></div>
    </form>

    <div class="tbl-wrap">
        <table class="tbl !min-w-[1000px]">
            <thead>
                <tr>
                    <th>Konser</th><th>Sponsor</th><th>Jadwal &amp; Lokasi</th><th>Kategori</th>
                    <th class="text-right">Kuota</th><th class="text-right">Terjual</th><th class="text-right">Sisa</th>
                    <th class="text-right">Check-in</th><th class="text-right">Refund</th><th class="text-right">Omzet</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td class="font-bold text-white">{{ $row['konser'] }}</td>
                        <td class="whitespace-nowrap font-mono">Rp{{ number_format($row['sponsor'], 0, ',', '.') }}</td>
                        <td>{{ $row['jadwal'] }}<br><span class="muted">{{ $row['lokasi'] }}</span></td>
                        <td>{{ $row['kategori'] }}</td>
                        <td class="text-right font-mono">{{ $row['kuota'] }}</td>
                        <td class="text-right font-mono">{{ $row['terjual'] }}</td>
                        <td class="text-right font-mono">{{ $row['sisa'] }}</td>
                        <td class="text-right font-mono">{{ $row['checkin'] }}</td>
                        <td class="text-right font-mono">{{ $row['refund'] }}</td>
                        <td class="whitespace-nowrap text-right font-mono font-semibold text-[#F2BE4A]">Rp{{ number_format($row['omzet'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="tbl-empty">Belum ada data penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
