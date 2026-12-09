@extends('layouts.app')

@section('title', 'Ajukan Refund — EncoreYou')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col justify-between gap-3 p-4 sm:flex-row sm:items-end sm:p-6">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.25em] text-[#A996BC]">Pengembalian Dana</p>
            <h1 class="mt-1 font-display text-4xl font-extrabold uppercase text-white sm:text-5xl">Refund Tiket</h1>
            <p class="mt-1 text-sm text-[#A7A2AE]">Pilih tiket aktif yang ingin di-refund. QR Code tiket yang diajukan akan dinonaktifkan sementara sampai Admin memverifikasi.</p>
        </div>
        <a href="{{ route('customer.tiket.index') }}"
           class="inline-flex h-10 items-center justify-center rounded-lg border border-[#383242] bg-[#1F1D25] px-4 text-sm font-bold text-[#ECE9F1] transition hover:border-[#7C6B8E]">
            Kembali ke Tiket Saya
        </a>
    </div>

    @if (session('status'))
        <div data-auto-dismiss class="rounded-xl border border-emerald-400/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200 transition duration-300 ease-out">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form pengajuan refund --}}
    <section class="space-y-4">
        <h2 class="text-xl font-extrabold text-white">Tiket yang Dapat Di-refund</h2>

        @if ($pesanans->isEmpty())
            <div class="rounded-2xl border border-dashed border-[#6D5D7D]/50 bg-[#1F1D25] px-6 py-12 text-center">
                <h3 class="text-lg font-extrabold text-white">Tidak Ada Tiket yang Dapat Di-refund</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-[#A7A2AE]">
                    Hanya tiket berstatus aktif dari pesanan yang sudah lunas dan belum memiliki pengajuan refund yang dapat diajukan.
                </p>
            </div>
        @else
            @foreach ($pesanans as $pesanan)
                @php
                    $isOldForm = (string) old('id_pesanan') === (string) $pesanan->id_pesanan;
                    $oldTiketIds = $isOldForm ? (array) old('tiket_ids', []) : [];
                @endphp

                <form method="POST" action="{{ route('customer.refund.store') }}"
                      class="overflow-hidden rounded-2xl border border-[#383242] bg-[#1F1D25]">
                    @csrf
                    <input type="hidden" name="id_pesanan" value="{{ $pesanan->id_pesanan }}">

                    <div class="flex items-center justify-between border-b border-dashed border-[#383242] px-6 py-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#A7A2AE]">Pesanan</p>
                            <p class="font-mono text-lg font-bold text-[#F2BE4A]">#{{ $pesanan->id_pesanan }}</p>
                        </div>
                        <div class="text-right text-sm text-[#C2BBCB]">
                            <p>{{ $pesanan->tgl_pesanan ? \Carbon\Carbon::parse($pesanan->tgl_pesanan)->translatedFormat('d M Y') : '-' }}</p>
                            <p class="font-semibold text-white">Rp {{ number_format((float) $pesanan->total_bayar, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="divide-y divide-[#383242]">
                        @foreach ($pesanan->tiket as $tiket)
                            @php
                                $kategori = $tiket->kategoriTiket;
                                $jadwal   = $kategori?->jadwalKonser;
                                $konser   = $jadwal?->konser;
                            @endphp
                            <label class="flex cursor-pointer items-start gap-4 px-6 py-4 transition hover:bg-[#26232D]">
                                <input type="checkbox" name="tiket_ids[]" value="{{ $tiket->id_tiket }}"
                                       @checked(in_array($tiket->id_tiket, $oldTiketIds))
                                       class="mt-1 h-4 w-4 rounded border-[#383242] accent-[#F2BE4A]">
                                <div class="flex-1">
                                    <p class="font-bold text-white">{{ $konser?->nama_konser ?? 'Konser' }}</p>
                                    <p class="text-sm text-[#A7A2AE]">
                                        {{ $kategori?->nama_kategori ?? 'Tiket' }}
                                        &middot; {{ $jadwal?->tanggal ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') : '-' }}
                                        &middot; {{ $jadwal?->lokasi ?? '-' }}
                                    </p>
                                    <p class="mt-1 font-mono text-[11px] text-[#7C6B8E]">Tiket #{{ $tiket->id_tiket }}</p>
                                </div>
                                <p class="text-sm font-semibold text-[#F2BE4A]">
                                    Rp {{ number_format((float) ($kategori?->harga ?? 0), 0, ',', '.') }}
                                </p>
                            </label>
                        @endforeach
                    </div>

                    <div class="space-y-4 border-t border-dashed border-[#383242] bg-[#18161D] px-6 py-5">
                        <div>
                            <label class="text-xs font-bold uppercase tracking-wider text-[#A7A2AE]">Rekening / E-wallet Tujuan</label>
                            <input type="text" name="rekening_tujuan" maxlength="150"
                                   value="{{ $isOldForm ? old('rekening_tujuan') : '' }}"
                                   placeholder="Contoh: BCA 1234567890 a.n. Nama Anda"
                                   class="mt-1 w-full rounded-lg border border-[#383242] bg-[#1F1D25] px-3 py-2 text-sm text-white placeholder-[#6B6574] focus:border-[#F2BE4A] focus:outline-none">
                        </div>
                        <div>
                            <label class="text-xs font-bold uppercase tracking-wider text-[#A7A2AE]">Alasan Refund</label>
                            <textarea name="alasan" rows="3" maxlength="400"
                                      placeholder="Jelaskan alasan pengajuan refund (minimal 10 karakter)"
                                      class="mt-1 w-full rounded-lg border border-[#383242] bg-[#1F1D25] px-3 py-2 text-sm text-white placeholder-[#6B6574] focus:border-[#F2BE4A] focus:outline-none">{{ $isOldForm ? old('alasan') : '' }}</textarea>
                        </div>
                        <button type="submit"
                                class="inline-flex h-10 items-center rounded-lg bg-[#F2BE4A] px-5 text-sm font-extrabold text-[#16151A] hover:bg-[#E2AD38]">
                            Ajukan Refund
                        </button>
                    </div>
                </form>
            @endforeach
        @endif
    </section>

    {{-- Riwayat refund --}}
    <section class="space-y-4">
        <h2 class="text-xl font-extrabold text-white">Riwayat Pengajuan Refund</h2>

        @if ($riwayatRefund->isEmpty())
            <div class="rounded-2xl border border-dashed border-[#383242] bg-[#1F1D25] px-6 py-8 text-center text-sm text-[#A7A2AE]">
                Belum ada pengajuan refund.
            </div>
        @else
            @foreach ($riwayatRefund as $refund)
                @php
                    $badge = match ($refund->status) {
                        \App\Models\Refund::STATUS_DIAJUKAN  => 'border-amber-400/40 bg-amber-500/10 text-amber-300',
                        \App\Models\Refund::STATUS_DISETUJUI => 'border-sky-400/40 bg-sky-500/10 text-sky-300',
                        \App\Models\Refund::STATUS_SELESAI   => 'border-emerald-400/40 bg-emerald-500/10 text-emerald-300',
                        default                              => 'border-red-400/40 bg-red-500/10 text-red-300',
                    };
                @endphp

                <article class="overflow-hidden rounded-2xl border border-[#383242] bg-[#1F1D25]">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-dashed border-[#383242] px-6 py-4">
                        <div>
                            <p class="font-mono text-sm font-bold text-[#F2BE4A]">
                                Refund #{{ $refund->id_refund }} &middot; Pesanan #{{ $refund->id_pesanan }}
                            </p>
                            <p class="text-xs text-[#A7A2AE]">
                                Diajukan {{ $refund->tgl_pengajuan ? \Carbon\Carbon::parse($refund->tgl_pengajuan)->translatedFormat('d M Y, H:i') : '-' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider {{ $badge }}">
                                {{ $refund->status }}
                            </span>
                            <p class="mt-1 text-sm font-semibold text-white">
                                Rp {{ number_format((float) $refund->nominal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2 px-6 py-4 text-sm text-[#C2BBCB]">
                        <p class="text-[#A7A2AE]">{{ $refund->alasan }}</p>
                        <ul class="space-y-1">
                            @foreach ($refund->detailRefund as $detail)
                                <li class="flex justify-between gap-2">
                                    <span>
                                        {{ $detail->tiket?->kategoriTiket?->jadwalKonser?->konser?->nama_konser ?? 'Konser' }}
                                        &middot; {{ $detail->tiket?->kategoriTiket?->nama_kategori ?? 'Tiket' }}
                                        <span class="font-mono text-[11px] text-[#7C6B8E]">(#{{ $detail->id_tiket }})</span>
                                    </span>
                                    <span class="font-semibold text-white">
                                        Rp {{ number_format((float) $detail->nominal_item, 0, ',', '.') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        @endif
    </section>
</div>
@endsection
