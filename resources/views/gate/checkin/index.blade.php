@extends('layouts.app')

@section('title', 'Check-In Gate — EncoreYou')

@section('content')
@php
    $scanResult = session('scan_result');
    $defaultGate = $penugasans->first()?->nama_gate ?? 'Gate Utama';
@endphp

<div class="space-y-8">
    <div class="flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-end sm:p-6">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.25em] text-[#A996BC]">Petugas Gate Console</p>
            <h1 class="mt-1 font-display text-4xl font-extrabold uppercase text-white sm:text-5xl">Validasi &amp; Check-In Tiket</h1>
            <p class="mt-1 text-sm text-[#A7A2AE]">Pindai QR Code pengunjung menggunakan kamera atau masukkan UUID tiket secara manual.</p>
        </div>

        @if ($penugasans->isNotEmpty())
            <div class="rounded-xl border border-[#383242] bg-[#1F1D25] px-4 py-3 text-xs">
                <p class="font-bold uppercase tracking-wider text-[#A7A2AE]">Penugasan Aktif</p>
                <ul class="mt-1 space-y-0.5 font-semibold text-[#F2BE4A]">
                    @foreach ($penugasans as $tugas)
                        <li>{{ $tugas->nama_gate }} — {{ $tugas->jadwalKonser?->konser?->nama_konser ?? 'Jadwal #' . $tugas->id_jadwal }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Banner Hasil Validasi Scan --}}
    @if ($scanResult)
        <div class="rounded-2xl border p-6 {{ $scanResult['valid'] ? 'border-emerald-400/50 bg-emerald-500/10' : 'border-red-400/50 bg-red-500/10' }}">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <span class="inline-block rounded-full px-3 py-1 text-xs font-extrabold uppercase tracking-wider {{ $scanResult['valid'] ? 'bg-emerald-400/20 text-emerald-300' : 'bg-red-400/20 text-red-300' }}">
                        {{ $scanResult['valid'] ? 'VALID' : 'DITOLAK' }}
                    </span>
                    <h2 class="mt-2 font-display text-3xl font-extrabold uppercase text-white">
                        {{ $scanResult['title'] }}
                    </h2>
                    <p class="mt-1 text-sm {{ $scanResult['valid'] ? 'text-emerald-200' : 'text-red-200' }}">
                        {{ $scanResult['message'] }}
                    </p>
                </div>

                @if (! empty($scanResult['tiket']))
                    <div class="rounded-xl border border-white/10 bg-[#16151A]/80 p-4 text-xs">
                        <p class="font-bold text-white">{{ $scanResult['tiket']['pemilik'] }} <span class="text-[#A7A2AE]">({{ $scanResult['tiket']['email'] }})</span></p>
                        <p class="mt-1 text-[#F2BE4A] font-semibold">{{ $scanResult['tiket']['konser'] }} — {{ $scanResult['tiket']['kategori'] }}</p>
                        <p class="mt-1 font-mono text-[11px] text-[#A7A2AE]">{{ $scanResult['tiket']['kode_qr'] }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Kolom Kiri: Scanner Kamera --}}
        <section class="rounded-2xl border border-[#383242] bg-[#1F1D25] p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-extrabold text-white">Scan Kamera QR</h2>
                    <p class="text-xs text-[#A7A2AE]">Arahkan kamera ke e-ticket pengunjung.</p>
                </div>
                <button type="button" id="btn-toggle-camera"
                        class="cursor-pointer rounded-lg bg-[#6D5D7D] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#7C6B8E]">
                    Aktifkan Kamera
                </button>
            </div>

            <div id="qr-reader" class="mt-4 overflow-hidden rounded-xl border border-dashed border-[#383242] bg-[#16151A]"></div>
            <p id="camera-status" class="mt-2 text-xs text-[#A7A2AE]">Kamera belum aktif. Klik "Aktifkan Kamera" untuk mulai memindai.</p>
        </section>

        {{-- Kolom Kanan: Input Manual UUID --}}
        <section class="rounded-2xl border border-[#383242] bg-[#1F1D25] p-6">
            <h2 class="text-lg font-extrabold text-white">Input / Tempel Kode Tiket</h2>
            <p class="text-xs text-[#A7A2AE]">Gunakan form ini jika scanner kamera tidak tersedia atau untuk uji coba UUID.</p>

            <form id="checkin-form" method="POST" action="{{ route('gate.checkin.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="nama_gate" class="block text-xs font-bold uppercase tracking-wider text-[#C2BBCB]">Pos / Nama Gate</label>
                    <input id="nama_gate" type="text" name="nama_gate" value="{{ old('nama_gate', $defaultGate) }}"
                           class="mt-1.5 h-11 w-full rounded-lg border border-[#383242] bg-[#16151A] px-3.5 text-sm text-white focus:border-[#F2BE4A] focus:outline-none">
                </div>

                <div>
                    <label for="kode_qr" class="block text-xs font-bold uppercase tracking-wider text-[#C2BBCB]">Kode QR Tiket (UUID)</label>
                    <input id="kode_qr" type="text" name="kode_qr" value="{{ old('kode_qr') }}" autofocus required
                           placeholder="Contoh: 28c071e2-cae1-4f9e-a144-bc6e3bbf7415"
                           class="mt-1.5 h-11 w-full rounded-lg border border-[#383242] bg-[#16151A] px-3.5 font-mono text-sm text-[#F2BE4A] placeholder:text-[#A7A2AE]/60 focus:border-[#F2BE4A] focus:outline-none">
                </div>

                <button type="submit"
                        class="inline-flex h-11 w-full cursor-pointer items-center justify-center rounded-lg bg-[#F2BE4A] px-5 text-sm font-extrabold text-[#16151A] transition hover:bg-[#E2AD38]">
                    Verifikasi &amp; Check-In Sekarang
                </button>
            </form>
        </section>
    </div>

    {{-- Riwayat Check-In Petugas Ini --}}
    <section class="overflow-hidden rounded-2xl border border-[#383242] bg-[#1F1D25]">
        <div class="border-b border-[#2E2937] px-6 py-4">
            <h2 class="text-base font-extrabold text-white">Riwayat Check-In Terbaru</h2>
        </div>

        @if ($riwayatCheckin->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-[#A7A2AE]">Belum ada tiket yang dipindai oleh akun petugas ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#2E2937] bg-[#18161D] text-xs uppercase text-[#A7A2AE]">
                        <tr>
                            <th class="px-6 py-3">Waktu</th>
                            <th class="px-6 py-3">Pemilik Tiket</th>
                            <th class="px-6 py-3">Konser &amp; Kategori</th>
                            <th class="px-6 py-3">Gate</th>
                            <th class="px-6 py-3">Kode QR</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#2E2937]">
                        @foreach ($riwayatCheckin as $log)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs text-[#C2BBCB]">
                                    {{ $log->waktu_checkin?->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-6 py-3.5 font-semibold text-white">
                                    {{ $log->tiket?->pemilik?->nama ?? '-' }}
                                </td>
                                <td class="px-6 py-3.5 text-[#C2BBCB]">
                                    {{ $log->tiket?->kategoriTiket?->jadwalKonser?->konser?->nama_konser ?? '-' }}
                                    <span class="text-xs text-[#F2BE4A]">({{ $log->tiket?->kategoriTiket?->nama_kategori ?? '-' }})</span>
                                </td>
                                <td class="px-6 py-3.5 text-white">{{ $log->nama_gate }}</td>
                                <td class="px-6 py-3.5 font-mono text-xs text-[#A7A2AE]">{{ $log->tiket?->kode_qr ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" referrerpolicy="no-referrer"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('btn-toggle-camera');
        var statusEl = document.getElementById('camera-status');
        var inputQr = document.getElementById('kode_qr');
        var form = document.getElementById('checkin-form');
        var scanner = null;
        var isRunning = false;

        if (!btn || typeof Html5Qrcode === 'undefined') return;

        btn.addEventListener('click', async function () {
            if (isRunning && scanner) {
                await scanner.stop();
                isRunning = false;
                btn.textContent = 'Aktifkan Kamera';
                statusEl.textContent = 'Kamera dimatikan.';
                return;
            }

            try {
                scanner = new Html5Qrcode('qr-reader');
                await scanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    function (decodedText) {
                        inputQr.value = decodedText.trim();
                        scanner.stop().catch(function () {});
                        form.submit();
                    }
                );
                isRunning = true;
                btn.textContent = 'Matikan Kamera';
                statusEl.textContent = 'Kamera aktif — arahkan ke kode QR tiket.';
            } catch (err) {
                statusEl.textContent = 'Gagal mengakses kamera (' + err + '). Gunakan input manual di samping.';
            }
        });
    });
</script>
@endpush
