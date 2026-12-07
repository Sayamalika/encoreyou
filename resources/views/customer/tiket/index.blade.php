@extends('layouts.app')

@section('title', 'Tiket Saya — EncoreYou')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-3 p-4 sm:flex-row sm:items-end sm:p-6">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.25em] text-[#A996BC]">E-Ticket &amp; Check-In</p>
            <h1 class="mt-1 font-display text-4xl font-extrabold uppercase text-white sm:text-5xl">Tiket Saya</h1>
            <p class="mt-1 text-sm text-[#A7A2AE]">Tunjukkan kode QR di bawah kepada petugas gate saat memasuki lokasi konser.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('customer.refund.index') }}"
               class="inline-flex h-10 items-center justify-center rounded-lg border border-red-400/40 bg-red-500/10 px-4 text-sm font-bold text-red-200 transition hover:bg-red-500/20">
                Ajukan Refund Tiket
            </a>
            <a href="{{ route('customer.pesanan.index') }}"
               class="inline-flex h-10 items-center justify-center rounded-lg border border-[#383242] bg-[#1F1D25] px-4 text-sm font-bold text-[#ECE9F1] transition hover:border-[#7C6B8E]">
                Lihat Riwayat Pesanan
            </a>
        </div>
    </div>

    @if ($tikets->isEmpty())
        <div class="rounded-2xl border border-dashed border-[#6D5D7D]/50 bg-[#1F1D25] px-6 py-16 text-center">
            <h2 class="text-lg font-extrabold text-white">Belum Ada E-Ticket</h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-[#A7A2AE]">
                Tiketmu akan otomatis muncul di halaman ini setelah pembayaran pesanan dikonfirmasi oleh admin.
            </p>
            <a href="{{ route('konser.index') }}"
               class="mt-6 inline-flex h-11 items-center rounded-lg bg-[#F2BE4A] px-5 text-sm font-extrabold text-[#16151A] hover:bg-[#E2AD38]">
                Jelajahi Konser
            </a>
        </div>
    @else
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($tikets as $tiket)
                @php
                    $kategori = $tiket->kategoriTiket;
                    $jadwal   = $kategori?->jadwalKonser;
                    $konser   = $jadwal?->konser;

                    $sedangRefund = $tiket->hasActiveOrCompletedRefund();
                    $isAktif = $tiket->status === \App\Models\Tiket::STATUS_AKTIF && ! $sedangRefund;

                    $badgeClass = match (true) {
                        $isAktif                                     => 'border-emerald-400/40 bg-emerald-500/10 text-emerald-300',
                        $tiket->status === 'checkin'                 => 'border-sky-400/40 bg-sky-500/10 text-sky-300',
                        $tiket->status === 'refund' || $sedangRefund => 'border-amber-400/40 bg-amber-500/10 text-amber-300',
                        default                                      => 'border-red-400/40 bg-red-500/10 text-red-300',
                    };

                    $statusLabel = match (true) {
                        $tiket->status === 'refund'  => 'SUDAH DI-REFUND',
                        $sedangRefund                => 'MENUNGGU VERIFIKASI REFUND',
                        $tiket->status === 'checkin' => 'SUDAH CHECK-IN',
                        $isAktif                     => 'SIAP DIGUNAKAN',
                        default                      => 'BATAL',
                    };
                @endphp

                <article class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#383242] bg-[#1F1D25]">
                    {{-- Header Konser --}}
                    <div class="border-b border-dashed border-[#383242] p-6">
                        <div class="flex items-start justify-between gap-3">
                            <span class="rounded-md bg-[#6D5D7D]/25 px-2.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#F2BE4A]">
                                {{ $kategori?->nama_kategori ?? 'Tiket' }}
                            </span>
                            <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold tracking-wider {{ $badgeClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <h2 class="mt-4 font-display text-2xl font-extrabold uppercase leading-tight text-white">
                            {{ $konser?->nama_konser ?? 'Konser' }}
                        </h2>

                        <dl class="mt-4 space-y-1.5 text-sm text-[#C2BBCB]">
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#A7A2AE]">Tanggal</dt>
                                <dd class="font-semibold text-white">
                                    {{ $jadwal?->tanggal ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') : '-' }}
                                </dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#A7A2AE]">Waktu</dt>
                                <dd class="font-mono text-white">
                                    {{ $jadwal?->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '-' }} WIB
                                </dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#A7A2AE]">Lokasi</dt>
                                <dd class="truncate font-semibold text-white">{{ $jadwal?->lokasi ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt class="text-[#A7A2AE]">Pesanan</dt>
                                <dd>
                                    <a href="{{ route('customer.pesanan.show', $tiket->id_pesanan) }}"
                                       class="font-mono text-[#F2BE4A] hover:underline">
                                        #{{ $tiket->id_pesanan }}
                                    </a>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Bagian QR Code --}}
                    <div class="flex flex-col items-center bg-[#18161D] px-6 py-6 text-center">
                        @if ($isAktif)
                            <div class="rounded-xl bg-white p-3 shadow-md">
                                <div id="qr-{{ $tiket->id_tiket }}"
                                     data-qr="{{ $tiket->kode_qr }}"
                                     class="flex h-[168px] w-[168px] items-center justify-center">
                                </div>
                            </div>

                            <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.2em] text-[#A7A2AE]">Kode Tiket (UUID)</p>
                            <div class="mt-1 flex items-center gap-2">
                                <code class="select-all rounded bg-[#26232D] px-2.5 py-1 font-mono text-xs text-[#F2BE4A]">
                                    {{ $tiket->kode_qr }}
                                </code>
                                <button type="button"
                                        onclick="navigator.clipboard.writeText('{{ $tiket->kode_qr }}'); this.textContent='Tersalin'; setTimeout(() => this.textContent='Salin', 1500);"
                                        class="cursor-pointer rounded border border-[#383242] bg-[#1F1D25] px-2 py-1 text-[11px] font-bold text-[#ECE9F1] hover:border-[#F2BE4A]">
                                    Salin
                                </button>
                            </div>
                        @else
                            <div class="flex h-[192px] w-[192px] flex-col items-center justify-center rounded-xl border border-dashed border-[#383242] bg-[#16151A] p-4 text-center">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#A7A2AE]">QR Tidak Tersedia</span>
                                <span class="mt-1.5 text-[11px] text-[#A7A2AE]">
                                    Tiket ini tidak dapat digunakan untuk check-in.
                                </span>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.querySelectorAll('[data-qr]').forEach(function (el) {
        new QRCode(el, { text: el.dataset.qr, width: 168, height: 168 });
    });
</script>
@endsection
