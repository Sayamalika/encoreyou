<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\DetailPaket;
use App\Models\KategoriTiket;
use App\Models\Konser;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaketController extends Controller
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
            'nama_paket' => 'required|max:100',
            'jenis' => ['required', Rule::in([Paket::JENIS_COUPLE, Paket::JENIS_BUNDLING])],
            'harga_paket' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'status' => ['required', Rule::in([Paket::STATUS_AKTIF, Paket::STATUS_NONAKTIF])],
            'items' => 'required|array|min:1',
            'items.*.id_kategori' => 'required|exists:kategori_tiket,id_kategori',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        // Gabungkan baris dengan kategori yang sama agar tidak melanggar unique (id_paket, id_kategori).
        $items = [];
        foreach ($data['items'] as $item) {
            $id = (int) $item['id_kategori'];
            $items[$id] = ($items[$id] ?? 0) + (int) $item['jumlah'];
        }

        // Semua kategori harus milik konser ini.
        $kategoris = KategoriTiket::with('jadwalKonser')->whereIn('id_kategori', array_keys($items))->get();
        foreach ($kategoris as $kat) {
            if ($kat->jadwalKonser->id_konser !== $konser->id_konser) {
                return back()->withInput()->withErrors('Kategori tiket tidak valid untuk konser ini.');
            }
        }

        DB::transaction(function () use ($konser, $data, $items) {
            $paket = Paket::create([
                'id_konser' => $konser->id_konser,
                'nama_paket' => $data['nama_paket'],
                'jenis' => $data['jenis'],
                'harga_paket' => $data['harga_paket'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'status' => $data['status'],
            ]);

            foreach ($items as $idKategori => $qty) {
                DetailPaket::create([
                    'id_paket' => $paket->id_paket,
                    'id_kategori' => $idKategori,
                    'qty' => $qty,
                ]);
            }
        });

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'paket'])
            ->with('status', 'Paket tiket dibuat.');
    }

    public function toggleStatus(Konser $konser, Paket $paket)
    {
        $this->authorizeKonser($konser);
        if ($paket->id_konser !== $konser->id_konser) {
            abort(404);
        }

        $paket->update([
            'status' => $paket->status === Paket::STATUS_AKTIF ? Paket::STATUS_NONAKTIF : Paket::STATUS_AKTIF,
        ]);

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'paket'])
            ->with('status', 'Status paket diperbarui.');
    }

    public function destroy(Konser $konser, Paket $paket)
    {
        $this->authorizeKonser($konser);
        if ($paket->id_konser !== $konser->id_konser) {
            abort(404);
        }

        if ($paket->pesananPaket()->exists()) {
            return back()->withErrors('Paket sudah pernah dipesan. Nonaktifkan saja, jangan dihapus.');
        }

        $paket->delete();

        return redirect()->route('organizer.konser.show', ['konser' => $konser, 'tab' => 'paket'])
            ->with('status', 'Paket dihapus.');
    }
}
