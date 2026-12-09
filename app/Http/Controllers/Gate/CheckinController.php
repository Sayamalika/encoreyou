<?php

namespace App\Http\Controllers\Gate;

use App\Http\Controllers\Controller;
use App\Models\Checkin;
use App\Models\PenugasanGate;
use App\Models\Tiket;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckinController extends Controller
{
    public function index(Request $request): View
    {
        $petugasId = $request->user()->id_user;
        $nowJakarta = now('Asia/Jakarta');
        $today = $nowJakarta->toDateString();
        $currentTime = $nowJakarta->format('H:i:s');

        $penugasans = PenugasanGate::query()
            ->where('id_petugas', $petugasId)
            ->whereHas('jadwalKonser', function ($query) use ($today, $currentTime): void {
                $query->where(function ($dateQuery) use ($today, $currentTime): void {
                    $dateQuery->whereDate('tanggal', '>', $today)
                        ->orWhere(function ($sameDateQuery) use ($today, $currentTime): void {
                            $sameDateQuery->whereDate('tanggal', '=', $today)
                                ->whereTime('jam_mulai', '>=', $currentTime);
                        });
                });
            })
            ->with('jadwalKonser.konser')
            ->orderByDesc('id_penugasan')
            ->get();

        $riwayatCheckin = Checkin::query()
            ->where('id_petugas', $petugasId)
            ->with([
                'tiket.pemilik:id_user,nama,email',
                'tiket.kategoriTiket.jadwalKonser.konser',
            ])
            ->orderByDesc('waktu_checkin')
            ->limit(25)
            ->get();

        return view('gate.checkin.index', compact('penugasans', 'riwayatCheckin'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_qr' => ['required', 'string', 'max:100'],
            'nama_gate' => ['nullable', 'string', 'max:100'],
        ], [
            'kode_qr.required' => 'Kode QR tiket wajib diisi atau dipindai.',
        ]);

        $kodeQr = trim($validated['kode_qr']);
        $petugasId = $request->user()->id_user;

        $tiket = Tiket::query()
            ->where('kode_qr', $kodeQr)
            ->with([
                'pemilik:id_user,nama,email',
                'kategoriTiket.jadwalKonser.konser',
                'checkin',
            ])
            ->first();

        if (! $tiket) {
            return back()
                ->withInput()
                ->with('scan_result', [
                    'valid' => false,
                    'title' => 'Tiket Tidak Ditemukan',
                    'message' => "Kode QR \"{$kodeQr}\" tidak terdaftar di sistem.",
                ]);
        }

        if ($tiket->status === Tiket::STATUS_CHECKIN) {
            $waktuSebelumnya = $tiket->checkin?->waktu_checkin?->format('d/m/Y H:i:s') ?? '-';
            $gateSebelumnya = $tiket->checkin?->nama_gate ?? '-';

            return back()
                ->withInput()
                ->with('scan_result', [
                    'valid' => false,
                    'title' => 'Tiket Sudah Pernah Check-In!',
                    'message' => "Tiket milik {$tiket->pemilik?->nama} sudah digunakan pada {$waktuSebelumnya} di {$gateSebelumnya}.",
                    'tiket' => $this->formatTiketInfo($tiket),
                ]);
        }

        if ($tiket->status !== Tiket::STATUS_AKTIF) {
            return back()
                ->withInput()
                ->with('scan_result', [
                    'valid' => false,
                    'title' => 'Tiket Tidak Valid ('.strtoupper($tiket->status).')',
                    'message' => "Tiket ini berstatus \"{$tiket->status}\" dan tidak dapat digunakan untuk masuk.",
                    'tiket' => $this->formatTiketInfo($tiket),
                ]);
        }

        // kalo refund terjadi ubah valid jadi false
        if ($tiket->hasActiveOrCompletedRefund()) {
            return back()
                ->withInput()
                ->with('scan_result', [
                    'valid' => false,
                    'title' => 'Tiket Dalam Proses / Sudah Refund',
                    'message' => 'Tiket ini sedang diajukan atau sudah disetujui untuk refund sehingga tidak valid digunakan.',
                    'tiket' => $this->formatTiketInfo($tiket),
                ]);
        }

        $idJadwal = $tiket->kategoriTiket?->id_jadwal;

        $idJadwal = $tiket->kategoriTiket?->id_jadwal;
        $penugasan = PenugasanGate::query()
            ->where('id_petugas', $petugasId)
            ->where('id_jadwal', $idJadwal)
            ->first();

        if (! $penugasan) {
            return back()
                ->withInput()
                ->with('scan_result', [
                    'valid' => false,
                    'title' => 'Akses Jadwal Ditolak',
                    'message' => 'Anda tidak terdaftar sebagai petugas gate untuk jadwal konser pada tiket ini.',
                    'tiket' => $this->formatTiketInfo($tiket),
                ]);
        }

        $namaGate = trim((string) ($validated['nama_gate'] ?: $penugasan->nama_gate ?: 'Gate Utama'));

        DB::transaction(function () use ($tiket, $petugasId, $namaGate): void {
            $tiket->update(['status' => Tiket::STATUS_CHECKIN]);

            Checkin::create([
                'id_tiket' => $tiket->id_tiket,
                'id_petugas' => $petugasId,
                'nama_gate' => $namaGate,
                'waktu_checkin' => now(),
            ]);
        });

        return back()->with('scan_result', [
            'valid' => true,
            'title' => 'Check-In Berhasil — Silakan Masuk',
            'message' => "Tiket tervalidasi di {$namaGate}.",
            'tiket' => $this->formatTiketInfo($tiket),
        ]);
    }

    private function formatTiketInfo(Tiket $tiket): array
    {
        $jadwal = $tiket->kategoriTiket?->jadwalKonser;

        return [
            'kode_qr' => $tiket->kode_qr,
            'pemilik' => $tiket->pemilik?->nama ?? '-',
            'email' => $tiket->pemilik?->email ?? '-',
            'konser' => $jadwal?->konser?->nama_konser ?? '-',
            'kategori' => $tiket->kategoriTiket?->nama_kategori ?? '-',
            'tanggal' => $jadwal?->tanggal ? Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') : '-',
        ];
    }
}
