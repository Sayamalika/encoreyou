<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konser;
use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'konser');

        return view('admin.verifikasi.index', [
            'tab' => $tab,
            'organizers' => Organizer::with('user')
                ->orderByRaw("CASE status_verifikasi WHEN 'menunggu' THEN 1 WHEN 'terverifikasi' THEN 2 ELSE 3 END")
                ->orderByDesc('id_organizer')
                ->get(),
            'konsers' => Konser::with(['organizer.user', 'jadwalKonser', 'kategoriTiket'])
                ->where('status', '!=', Konser::STATUS_DRAFT)
                ->orderByRaw("CASE status WHEN 'diajukan' THEN 1 WHEN 'disetujui' THEN 2 WHEN 'ditolak' THEN 3 ELSE 4 END")
                ->orderByDesc('tgl_pengajuan')
                ->get(),
        ]);
    }

    public function verifikasiOrganizer(Request $request, Organizer $organizer)
    {
        $data = $request->validate([
            'status_verifikasi' => 'required|in:terverifikasi,ditolak',
        ]);

        $organizer->update($data);

        return redirect()->route('admin.verifikasi.index', ['tab' => 'organizer'])
            ->with('status', "Status organizer {$organizer->nama_organizer} diubah menjadi {$data['status_verifikasi']}.");
    }

    public function verifikasiKonser(Request $request, Konser $konser)
    {
        $data = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'nominal_sponsor' => 'nullable|numeric|min:0',
            'catatan_verifikasi' => 'required_if:status,ditolak|nullable|string',
        ]);

        $konser->update([
            'status' => $data['status'],
            'nominal_sponsor' => $data['nominal_sponsor'] ?? $konser->nominal_sponsor,
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
            'id_admin_verifikator' => Auth::id(),
            'tgl_verifikasi' => now(),
        ]);

        return redirect()->route('admin.verifikasi.index', ['tab' => 'konser'])
            ->with('status', "Konser {$konser->nama_konser} berhasil {$data['status']}.");
    }
}
