@extends('layouts.app')

@section('title', $konser->nama_konser . ' — Workspace')

@section('content')
@php
    $kotaOptions = $daftarKota->all();
    $allKategoris = $konser->jadwalKonser->flatMap(fn ($j) => $j->kategoriTiket->map(fn ($k) => ['kat' => $k, 'jadwal' => $j]));
    $catatanClass = match ($konser->status) {
        'disetujui' => 'text-green-300',
        'ditolak' => 'text-red-300',
        default => 'text-[#A7A2AE]',
    };
@endphp

<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div class="min-w-0">
        <a href="{{ route('organizer.konser.index') }}" class="back-link">&larr; Kembali ke Konser Saya</a>
        <h1 class="page-title mt-2">{{ $konser->nama_konser }}</h1>
        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-[#A7A2AE]">
            @include('partials.status-badge', ['status' => $konser->status])
            @if ($konser->genre)<span>Genre: <strong class="text-white">{{ $konser->genre }}</strong></span>@endif
            <span>Batas usia: <strong class="text-white">{{ $konser->batas_usia ?: 'Semua Umur' }}</strong></span>
        </div>
        @if ($konser->lineup)<p class="mt-2 text-sm text-[#A7A2AE]">Lineup: {{ $konser->lineup }}</p>@endif
        @if ($konser->catatan_verifikasi)
            <p class="mt-2 text-sm font-semibold {{ $catatanClass }}">Catatan verifikasi: {{ $konser->catatan_verifikasi }}</p>
        @endif
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('organizer.konser.edit', $konser) }}" class="btn btn-outline">Edit Detail Konser</a>
        @if (in_array($konser->status, ['draft', 'ditolak']))
            <form method="POST" action="{{ route('organizer.konser.ajukan', $konser) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-success">Ajukan ke Admin</button>
            </form>
        @endif
    </div>
</div>

<nav class="tab-bar">
    @foreach (['jadwal' => 'Jadwal & Lokasi', 'tiket' => 'Kategori Tiket', 'paket' => 'Paket Bundling', 'gate' => 'Petugas Gate'] as $key => $tablabel)
        <a href="{{ route('organizer.konser.show', ['konser' => $konser, 'tab' => $key]) }}"
           class="tab-link {{ $tab === $key ? 'tab-link-active' : '' }}">{{ $tablabel }}</a>
    @endforeach
</nav>

@if ($tab === 'jadwal')
    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <section class="panel self-start">
            <h2 class="panel-header">Tambah Jadwal &amp; Lokasi</h2>
            <form method="POST" action="{{ route('organizer.konser.jadwal.store', $konser) }}" class="panel-body space-y-4">
                @csrf
                <div class="field">
                    <label class="field-label" for="kota">Kota</label>
                    @if (count($kotaOptions))
                        <select id="kota" name="kota" class="field-input" required>
                            <option value="">Pilih kota</option>
                            @foreach ($kotaOptions as $kt)
                                <option value="{{ $kt }}" @selected(old('kota') === $kt)>{{ $kt }}</option>
                            @endforeach
                        </select>
                    @else
                        <input id="kota" type="text" name="kota" class="field-input" maxlength="60" required placeholder="Contoh: Surabaya" value="{{ old('kota') }}">
                        <p class="field-hint">Admin belum mengisi master kota.</p>
                    @endif
                </div>
                <div class="field">
                    <label class="field-label" for="lokasi">Nama Tempat / Lokasi</label>
                    <input id="lokasi" type="text" name="lokasi" class="field-input" maxlength="150" required placeholder="Contoh: Jatim Expo" value="{{ old('lokasi') }}">
                </div>
                <div class="field">
                    <label class="field-label" for="alamat">Detail Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2" class="field-input" required placeholder="Jl. Ahmad Yani No. 99, Surabaya">{{ old('alamat') }}</textarea>
                </div>
                <div class="field">
                    <label class="field-label" for="tanggal">Tanggal</label>
                    <input id="tanggal" type="date" name="tanggal" class="field-input" required value="{{ old('tanggal') }}">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="field">
                        <label class="field-label" for="jam_buka">Open Gate</label>
                        <input id="jam_buka" type="time" name="jam_buka" class="field-input" required value="{{ old('jam_buka') }}">
                    </div>
                    <div class="field">
                        <label class="field-label" for="jam_mulai">Jam Mulai</label>
                        <input id="jam_mulai" type="time" name="jam_mulai" class="field-input" required value="{{ old('jam_mulai') }}">
                    </div>
                </div>
                <div class="field">
                    <label class="field-label" for="sesi">Sesi (opsional)</label>
                    <input id="sesi" type="text" name="sesi" class="field-input" maxlength="40" placeholder="Day 1 / Sesi Malam" value="{{ old('sesi') }}">
                </div>
                <button class="btn btn-primary btn-block">Simpan Jadwal</button>
            </form>
        </section>

        <div class="tbl-wrap self-start">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Tanggal &amp; Sesi</th>
                        <th>Lokasi &amp; Alamat</th>
                        <th>Waktu</th>
                        <th class="w-[100px]"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($konser->jadwalKonser as $j)
                        <tr>
                            <td class="align-top whitespace-nowrap">
                                <div class="font-semibold text-white">{{ $j->tanggal->format('d M Y') }}</div>
                                <div class="muted">{{ $j->sesi ?: '-' }}</div>
                            </td>
                            <td class="align-top">
                                <strong class="text-white">{{ $j->lokasi }}</strong>
                                <span class="text-[#A996BC]">&middot; {{ $j->kota }}</span><br>
                                <span class="muted">{{ $j->alamat }}</span>
                            </td>
                            <td class="align-top whitespace-nowrap">
                                <div>Gate {{ substr($j->jam_buka, 0, 5) }}</div>
                                <div class="muted">Mulai {{ substr($j->jam_mulai, 0, 5) }}</div>
                            </td>
                            <td class="align-top text-right">
                                @include('partials.delete-form', ['action' => route('organizer.konser.jadwal.destroy', [$konser, $j]), 'confirm' => 'Hapus jadwal ini?'])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="tbl-empty">Belum ada jadwal konser.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@elseif ($tab === 'tiket')
    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <section class="panel self-start">
            <h2 class="panel-header">Tambah Kategori Tiket</h2>
            <form method="POST" action="{{ route('organizer.konser.kategori.store', $konser) }}" class="panel-body space-y-4">
                @csrf
                <div class="field">
                    <label class="field-label" for="id_jadwal">Jadwal Konser</label>
                    <select id="id_jadwal" name="id_jadwal" class="field-input" required @disabled($konser->jadwalKonser->isEmpty())>
                        @foreach ($konser->jadwalKonser as $j)
                            <option value="{{ $j->id_jadwal }}" @selected((string) old('id_jadwal') === (string) $j->id_jadwal)>
                                {{ $j->tanggal->format('d M Y') }} · {{ $j->lokasi }} ({{ $j->kota }}){{ $j->sesi ? " [{$j->sesi}]" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="field-label" for="nama_kategori">Nama Kategori</label>
                    <input id="nama_kategori" type="text" name="nama_kategori" class="field-input" maxlength="50" required placeholder="VIP / Festival / CAT 1" value="{{ old('nama_kategori') }}">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="field">
                        <label class="field-label" for="harga">Harga (Rp)</label>
                        <input id="harga" type="number" name="harga" class="field-input" min="0" step="1000" required value="{{ old('harga') }}">
                    </div>
                    <div class="field">
                        <label class="field-label" for="kuota">Kuota</label>
                        <input id="kuota" type="number" name="kuota" class="field-input" min="1" required value="{{ old('kuota') }}">
                    </div>
                </div>
                <div class="field">
                    <label class="field-label" for="deskripsi_kategori">Deskripsi Benefit</label>
                    <textarea id="deskripsi_kategori" name="deskripsi" rows="2" class="field-input">{{ old('deskripsi') }}</textarea>
                </div>
                <button class="btn btn-primary btn-block" @disabled($konser->jadwalKonser->isEmpty())>Tambah Kategori</button>
                @if ($konser->jadwalKonser->isEmpty())
                    <p class="field-hint">Tambahkan jadwal terlebih dahulu.</p>
                @endif
            </form>
        </section>

        <div class="tbl-wrap self-start">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Jadwal</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Kuota</th>
                        <th class="w-[100px]"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allKategoris as $item)
                        @php $j = $item['jadwal']; $kat = $item['kat']; @endphp
                        <tr>
                            <td class="align-top whitespace-nowrap">
                                <div class="font-semibold text-white">{{ $j->tanggal->format('d M Y') }}</div>
                                <div class="muted">{{ $j->lokasi }}, {{ $j->kota }}</div>
                            </td>
                            <td class="align-top">
                                <strong class="text-white">{{ $kat->nama_kategori }}</strong>
                                @if ($kat->deskripsi)
                                    <br><span class="muted">{{ $kat->deskripsi }}</span>
                                @endif
                            </td>
                            <td class="align-top whitespace-nowrap font-mono">Rp{{ number_format($kat->harga, 0, ',', '.') }}</td>
                            <td class="align-top whitespace-nowrap font-mono">{{ number_format($kat->kuota, 0, ',', '.') }}</td>
                            <td class="align-top text-right">
                                @include('partials.delete-form', ['action' => route('organizer.konser.kategori.destroy', [$konser, $kat]), 'confirm' => 'Hapus kategori tiket ini?'])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="tbl-empty">Belum ada kategori tiket.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@elseif ($tab === 'paket')
    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <section class="panel self-start">
            <h2 class="panel-header">Buat Paket Bundling</h2>
            <form method="POST" action="{{ route('organizer.konser.paket.store', $konser) }}" class="panel-body space-y-4">
                @csrf
                <div class="field">
                    <label class="field-label" for="nama_paket">Nama Paket</label>
                    <input id="nama_paket" type="text" name="nama_paket" class="field-input" maxlength="100" required placeholder="Paket Couple VIP" value="{{ old('nama_paket') }}">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="field">
                        <label class="field-label" for="jenis">Jenis</label>
                        <select id="jenis" name="jenis" class="field-input" required>
                            <option value="couple" @selected(old('jenis') === 'couple')>Couple</option>
                            <option value="bundling" @selected(old('jenis', 'bundling') === 'bundling')>Bundling</option>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label" for="status_paket">Status</label>
                        <select id="status_paket" name="status" class="field-input">
                            <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label class="field-label" for="harga_paket">Harga Paket (Rp)</label>
                    <input id="harga_paket" type="number" name="harga_paket" class="field-input" min="0" step="1000" required value="{{ old('harga_paket') }}">
                </div>

                <div class="field">
                    <span class="field-label">Isi Kategori Tiket</span>
                    <div id="paket-items" class="space-y-2">
                        <div class="paket-row grid grid-cols-[1fr_80px_auto] items-center gap-2">
                            <select name="items[0][id_kategori]" class="field-input" required @disabled($allKategoris->isEmpty())>
                                @foreach ($allKategoris as $item)
                                    <option value="{{ $item['kat']->id_kategori }}">{{ $item['jadwal']->tanggal->format('d/m') }} · {{ $item['kat']->nama_kategori }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="items[0][jumlah]" class="field-input" min="1" value="2" required aria-label="Jumlah" @disabled($allKategoris->isEmpty())>
                            <span></span>
                        </div>
                    </div>
                    <button type="button" id="paket-add" class="auth-link mt-2" @disabled($allKategoris->isEmpty())>+ Tambah baris kategori</button>
                </div>

                <div class="field">
                    <label class="field-label" for="deskripsi_paket">Deskripsi Paket</label>
                    <textarea id="deskripsi_paket" name="deskripsi" rows="2" class="field-input">{{ old('deskripsi') }}</textarea>
                </div>
                <button class="btn btn-primary btn-block" @disabled($allKategoris->isEmpty())>Simpan Paket</button>
                @if ($allKategoris->isEmpty())
                    <p class="field-hint">Tambahkan kategori tiket terlebih dahulu.</p>
                @endif
            </form>
        </section>

        <div class="tbl-wrap self-start">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Paket</th>
                        <th>Komposisi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="w-[160px]"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($konser->paket as $pkt)
                        <tr>
                            <td class="align-top">
                                <strong class="text-white">{{ $pkt->nama_paket }}</strong>
                                <span class="badge badge-muted ml-1">{{ $pkt->jenis }}</span>
                                @if ($pkt->deskripsi)
                                    <br><span class="muted">{{ $pkt->deskripsi }}</span>
                                @endif
                            </td>
                            <td class="align-top">
                                @foreach ($pkt->detailPaket as $dp)
                                    <div class="text-xs">{{ $dp->qty }}x {{ $dp->kategoriTiket->nama_kategori ?? '-' }}</div>
                                @endforeach
                            </td>
                            <td class="align-top whitespace-nowrap font-mono">Rp{{ number_format($pkt->harga_paket, 0, ',', '.') }}</td>
                            <td class="align-top">@include('partials.status-badge', ['status' => $pkt->status])</td>
                            <td class="align-top">
                                <div class="flex justify-end gap-2">
                                    <form method="POST" action="{{ route('organizer.konser.paket.toggle', [$konser, $pkt]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-secondary btn-sm">{{ $pkt->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    @include('partials.delete-form', ['action' => route('organizer.konser.paket.destroy', [$konser, $pkt]), 'confirm' => 'Hapus paket ini?'])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="tbl-empty">Belum ada paket tiket.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            var wrap = document.getElementById('paket-items');
            var addBtn = document.getElementById('paket-add');
            if (!wrap || !addBtn) return;
            var index = 1;
            addBtn.addEventListener('click', function () {
                var first = wrap.querySelector('.paket-row');
                var row = first.cloneNode(true);
                var sel = row.querySelector('select');
                sel.disabled = false;
                sel.name = 'items[' + index + '][id_kategori]';
                var qty = row.querySelector('input');
                qty.disabled = false;
                qty.name = 'items[' + index + '][jumlah]';
                qty.value = 1;
                var remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = 'Hapus';
                remove.className = 'btn btn-danger btn-sm';
                remove.addEventListener('click', function () { row.remove(); });
                row.lastElementChild.replaceWith(remove);
                wrap.appendChild(row);
                index++;
            });
        })();
    </script>
    @endpush

@else
    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <section class="panel self-start">
            <h2 class="panel-header">Tugaskan Petugas Gate</h2>
            <form method="POST" action="{{ route('organizer.konser.gate.store', $konser) }}" class="panel-body space-y-4">
                @csrf
                <div class="field">
                    <label class="field-label" for="gate_jadwal">Jadwal Konser</label>
                    <select id="gate_jadwal" name="id_jadwal" class="field-input" required @disabled($konser->jadwalKonser->isEmpty())>
                        @foreach ($konser->jadwalKonser as $j)
                            <option value="{{ $j->id_jadwal }}">{{ $j->tanggal->format('d M Y') }} · {{ $j->lokasi }} ({{ $j->kota }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="field-label" for="id_petugas">Akun Petugas Gate</label>
                    <select id="id_petugas" name="id_petugas" class="field-input" required @disabled($petugasUsers->isEmpty())>
                        @foreach ($petugasUsers as $pu)
                            <option value="{{ $pu->id_user }}">{{ $pu->nama }} ({{ $pu->email }})</option>
                        @endforeach
                    </select>
                    @if ($petugasUsers->isEmpty())
                        <p class="field-hint">Belum ada akun petugas gate aktif. Minta Admin membuatnya di Data Master &rarr; Pengguna.</p>
                    @endif
                </div>
                <div class="field">
                    <label class="field-label" for="nama_gate">Nama / Posisi Gate</label>
                    <input id="nama_gate" type="text" name="nama_gate" class="field-input" maxlength="50" required placeholder="Gate A - VIP" value="{{ old('nama_gate') }}">
                </div>
                <button class="btn btn-primary btn-block" @disabled($konser->jadwalKonser->isEmpty() || $petugasUsers->isEmpty())>Simpan Penugasan</button>
            </form>
        </section>

        <div class="tbl-wrap self-start">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Jadwal</th>
                        <th>Petugas</th>
                        <th>Posisi Gate</th>
                        <th class="w-[100px]"></th>
                    </tr>
                </thead>
                <tbody>
                    @php $adaGate = false; @endphp
                    @foreach ($konser->jadwalKonser as $j)
                        @foreach ($j->penugasanGate as $pg)
                            @php $adaGate = true; @endphp
                            <tr>
                                <td class="align-top whitespace-nowrap">
                                    <div class="font-semibold text-white">{{ $j->tanggal->format('d M Y') }}</div>
                                    <div class="muted">{{ $j->lokasi }}, {{ $j->kota }}</div>
                                </td>
                                <td class="align-top">
                                    <div class="font-semibold text-white">{{ $pg->petugas->nama ?? '-' }}</div>
                                    <div class="muted">{{ $pg->petugas->email ?? '' }}</div>
                                </td>
                                <td class="align-top">{{ $pg->nama_gate ?: '-' }}</td>
                                <td class="align-top text-right">
                                    @include('partials.delete-form', ['action' => route('organizer.konser.gate.destroy', [$konser, $pg]), 'confirm' => 'Hapus penugasan gate ini?'])
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                    @unless ($adaGate)
                        <tr><td colspan="4" class="tbl-empty">Belum ada petugas gate ditugaskan.</td></tr>
                    @endunless
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
