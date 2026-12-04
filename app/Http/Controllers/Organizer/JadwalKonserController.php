<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonser;
use App\Models\Konser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalKonserController extends Controller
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
            'lokasi' => 'required|max:150',
            'alamat' => 'required|string',
            'kota' => 'required|max:60',
            'tanggal' => 'required|date',
            'jam_buka' => 'required|date_format:H:i',
            'jam_mulai' => 'required|date_format:H:i|after_or_equal:jam_buka',
            'sesi' => 'nullable|max:40',
        ]);

        $data['id_konser'] = $konser->id_konser;
        JadwalKonser::create($data);

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'jadwal'])
            ->with('status', 'Jadwal & lokasi konser ditambahkan.');
    }

    public function destroy(Konser $konser, JadwalKonser $jadwal)
    {
        $this->authorizeKonser($konser);
        if ($jadwal->id_konser !== $konser->id_konser) {
            abort(404);
        }
        $jadwal->delete();

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'jadwal'])
            ->with('status', 'Jadwal dihapus.');
    }
}
