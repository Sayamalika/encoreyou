<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonser;
use App\Models\KategoriTiket;
use App\Models\Konser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KategoriTiketController extends Controller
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
            'nama_kategori' => [
                'required',
                'max:50',
                Rule::unique('kategori_tiket', 'nama_kategori')->where('id_jadwal', $request->input('id_jadwal')),
            ],
            'harga' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $jadwal = JadwalKonser::where('id_konser', $konser->id_konser)->findOrFail($data['id_jadwal']);
        KategoriTiket::create(array_merge($data, ['id_jadwal' => $jadwal->id_jadwal]));

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'tiket'])
            ->with('status', 'Kategori tiket ditambahkan.');
    }

    public function destroy(Konser $konser, KategoriTiket $kategori)
    {
        $this->authorizeKonser($konser);
        if ($kategori->jadwalKonser->id_konser !== $konser->id_konser) {
            abort(404);
        }
        if ($kategori->tiket()->exists()) {
            return back()->withErrors('Kategori tiket sudah memiliki penjualan dan tidak dapat dihapus.');
        }

        $kategori->delete();

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'tiket'])
            ->with('status', 'Kategori tiket dihapus.');
    }
}
