<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonser;
use App\Models\Konser;
use App\Models\PenugasanGate;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenugasanGateController extends Controller
{
    private function authorizeKonser(Konser $konser): void
    {
        if ($konser->id_organizer !== Auth::user()->organizer?->id_organizer) {
            abort(403);
        }
    }

    public function store(Request $request, Konser $konser)
    {
        $this->authorizeKonser($konser);

        $data = $request->validate([
            'id_jadwal' => 'required|exists:jadwal_konser,id_jadwal',
            'id_petugas' => 'required|exists:users,id_user',
            'nama_gate' => 'required|max:50',
        ]);

        $jadwal = JadwalKonser::where('id_konser', $konser->id_konser)->findOrFail($data['id_jadwal']);
        $petugas = User::with('role')->findOrFail($data['id_petugas']);

        if ($petugas->role?->nama_role !== Role::PETUGAS_GATE) {
            return back()->withErrors('Pengguna yang dipilih bukan Petugas Gate.');
        }

        PenugasanGate::firstOrCreate(
            [
                'id_jadwal' => $jadwal->id_jadwal,
                'id_petugas' => $petugas->id_user,
                'nama_gate' => $data['nama_gate'],
            ]
        );

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'gate'])
            ->with('status', 'Petugas gate ditugaskan.');
    }

    public function destroy(Konser $konser, PenugasanGate $penugasan)
    {
        $this->authorizeKonser($konser);
        if ($penugasan->jadwalKonser->id_konser !== $konser->id_konser) {
            abort(404);
        }
        $penugasan->delete();

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'gate'])
            ->with('status', 'Penugasan gate dihapus.');
    }
}
