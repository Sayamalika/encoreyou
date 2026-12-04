@extends('layouts.app')

@section('title', $konser->nama_konser . ' — EncoreYou')

@section('content')
<a href="{{ route('konser.index') }}" class="back-link">&larr; Kembali ke Daftar Konser</a>

<div class="mt-4 grid gap-8 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
    <div class="overflow-hidden rounded-2xl border border-[#383242] bg-[#1F1D25] self-start">
        @if ($konser->poster)
            <img src="{{ asset('storage/' . $konser->poster) }}" alt="Poster {{ $konser->nama_konser }}" class="w-full object-cover">
        @else
            <div class="flex aspect-[4/5] flex-col justify-between bg-gradient-to-br from-[#473A54] via-[#282330] to-[#17151C] p-8">
                <span class="text-xs font-extrabold tracking-[0.3em] text-[#F2BE4A]">ENCOREYOU LIVE</span>
                <h2 class="font-display text-6xl font-extrabold uppercase leading-[0.9] text-white">{{ $konser->nama_konser }}</h2>
                <span class="text-xs font-bold tracking-[0.2em] text-[#C9BAD9]">LIVE YOUR MOMENT</span>
            </div>
        @endif
    </div>

    <div class="space-y-5">
        <div>
            <div class="mb-3 flex flex-wrap gap-2">
                @if ($konser->genre)<span class="badge badge-warn">{{ $konser->genre }}</span>@endif
                <span class="badge badge-muted">{{ $konser->batas_usia ?: 'Semua Umur' }}</span>
                @if ($konser->nominal_sponsor > 0)<span class="badge badge-ok">Official Platform Partner</span>@endif
            </div>
            <h1 class="font-display text-5xl font-extrabold uppercase leading-none text-white">{{ $konser->nama_konser }}</h1>
            <p class="mt-3 text-sm text-[#A7A2AE]">
                Diselenggarakan oleh <strong class="text-white">{{ $konser->organizer->nama_organizer ?? '-' }}</strong>
                @if ($konser->organizer?->kontak) &middot; Kontak: {{ $konser->organizer->kontak }} @endif
            </p>
        </div>

        @if ($konser->lineup)
            <section class="panel">
                <h2 class="panel-header">Lineup &amp; Pengisi Acara</h2>
                <div class="panel-body whitespace-pre-line text-sm text-[#ECE9F1]">{{ $konser->lineup }}</div>
            </section>
        @endif

        <section class="panel">
            <h2 class="panel-header">Deskripsi Konser</h2>
            <div class="panel-body whitespace-pre-line text-sm leading-relaxed text-[#ECE9F1]">{{ $konser->deskripsi ?: 'Belum ada deskripsi konser.' }}</div>
        </section>

        @if ($konser->syarat_ketentuan)
            <section class="panel">
                <h2 class="panel-header">Syarat &amp; Ketentuan</h2>
                <div class="panel-body whitespace-pre-line text-sm text-[#A7A2AE]">{{ $konser->syarat_ketentuan }}</div>
            </section>
        @endif
    </div>
</div>

<h2 class="mt-12 font-display text-3xl font-extrabold uppercase text-white">Jadwal, Lokasi &amp; Tiket</h2>
<div class="mt-5 space-y-5">
    @forelse ($konser->jadwalKonser as $j)
        @php
            $penjualanTerbuka = $j->tanggal
                ->copy()
                ->setTimeFromTimeString((string) $j->jam_mulai)
                ->isFuture();
        @endphp
        <section class="panel">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#383242] px-5 py-4">
                <div>
                    <p class="font-bold text-white">
                        {{ $j->tanggal->locale('id')->translatedFormat('d F Y') }}
                        @if ($j->sesi)<span class="badge badge-muted ml-2">{{ $j->sesi }}</span>@endif
                    </p>
                    <p class="mt-1 text-sm"><strong class="text-white">{{ $j->lokasi }}</strong> <span class="text-[#A996BC]">&middot; {{ $j->kota }}</span></p>
                    @if ($j->alamat)<p class="muted mt-0.5">{{ $j->alamat }}</p>@endif
                </div>
                <div class="text-sm text-[#A7A2AE] sm:text-right">
                    <p>Open gate <strong class="font-mono text-[#F2BE4A]">{{ substr($j->jam_buka, 0, 5) }}</strong></p>
                    <p>Mulai <strong class="font-mono text-[#F2BE4A]">{{ substr($j->jam_mulai, 0, 5) }}</strong></p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="tbl !min-w-0">
                    <thead><tr><th>Kategori Tiket</th><th>Benefit</th><th>Harga</th><th>Sisa Kuota</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($j->kategoriTiket as $kat)
                            <tr>
                                <td class="font-bold text-white">{{ $kat->nama_kategori }}</td>
                                <td class="text-[#A7A2AE]">{{ $kat->deskripsi ?: '-' }}</td>
                                <td class="whitespace-nowrap font-mono font-bold text-[#F2BE4A]">Rp{{ number_format($kat->harga, 0, ',', '.') }}</td>
                                <td class="font-mono">{{ $kat->sisa_kuota }} tiket</td>
                                <td>
                                    @if ($penjualanTerbuka)
                                        @if ($kat->sisa_kuota > 0)
                                            <form method="POST" action="{{ route('cart.kategori.store', $kat) }}" class="flex items-center gap-2">
                                                @csrf
                                                <input type="number" name="quantity" min="1" max="{{ min(5, $kat->sisa_kuota) }}" value="1" required aria-label="Jumlah {{ $kat->nama_kategori }}" class="w-16 rounded-lg border border-[#383242] bg-[#16151A] px-2 py-1.5 text-sm text-white">
                                                <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
                                            </form>
                                        @else
                                            <span class="muted">Tiket habis</span>
                                        @endif
                                    @else
                                        <span class="muted">Penjualan ditutup</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="tbl-empty">Belum ada kategori tiket untuk jadwal ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <div class="rounded-xl border border-dashed border-[#6D5D7D]/50 bg-[#1F1D25] px-6 py-10 text-center text-sm text-[#A7A2AE]">Belum ada jadwal tersedia.</div>
    @endforelse
</div>

@if ($konser->paket->isNotEmpty())
    <h2 class="mt-12 font-display text-3xl font-extrabold uppercase text-white">Paket Bundling Tiket</h2>
    <div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($konser->paket as $pkt)
            <article class="panel panel-body flex flex-col">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="font-bold text-white">{{ $pkt->nama_paket }}</h3>
                    <span class="badge badge-muted">{{ $pkt->jenis }}</span>
                </div>
                <p class="mt-2 text-sm text-[#A7A2AE]">{{ $pkt->deskripsi ?: '-' }}</p>
                <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-[#ECE9F1]">
                    @foreach ($pkt->detailPaket as $dp)
                        <li>{{ $dp->qty }}x {{ $dp->kategoriTiket->nama_kategori ?? '-' }}</li>
                    @endforeach
                </ul>
                <p class="mt-auto pt-4 font-mono text-lg font-bold text-[#F2BE4A]">Rp{{ number_format($pkt->harga_paket, 0, ',', '.') }}</p>
                @if ($pkt->isAvailableForSale())
                    <form method="POST" action="{{ route('cart.paket.store', $pkt) }}" class="mt-4 flex items-center gap-2">
                        @csrf
                        <label for="quantity-paket-{{ $pkt->id_paket }}" class="text-sm text-[#A7A2AE]">Jumlah</label>
                        <input id="quantity-paket-{{ $pkt->id_paket }}" type="number" name="quantity" min="1" max="{{ max(1, intdiv(5, max(1, $pkt->detailPaket->sum('qty')))) }}" value="1" required class="w-16 rounded-lg border border-[#383242] bg-[#16151A] px-2 py-1.5 text-sm text-white">
                        <button type="submit" class="btn btn-primary btn-sm">Tambah ke Keranjang</button>
                    </form>
                @else
                    <p class="mt-4 text-sm text-[#A7A2AE]">Penjualan paket ditutup.</p>
                @endif
            </article>
        @endforeach
    </div>
@endif
@endsection
