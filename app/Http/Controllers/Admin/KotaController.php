<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonser;
use App\Models\Kota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KotaController extends Controller
{
    public function index()
    {
        $kotas = Kota::orderBy('nama_kota')->get();
        $pemakaian = JadwalKonser::selectRaw('kota, COUNT(*) as total')
            ->groupBy('kota')
            ->pluck('total', 'kota');

        return view('admin.kota.index', compact('kotas', 'pemakaian'));
    }

    public function create()
    {
        return view('admin.kota.form', ['kota' => new Kota(['status' => Kota::STATUS_AKTIF])]);
    }

    public function store(Request $request)
    {
        Kota::create($this->validated($request));

        return redirect()->route('admin.kota.index')->with('status', 'Kota ditambahkan.');
    }

    public function edit(Kota $kota)
    {
        return view('admin.kota.form', compact('kota'));
    }

    public function update(Request $request, Kota $kota)
    {
        $data = $this->validated($request, $kota);
        $namaLama = $kota->nama_kota;

        // Jadwal konser menyimpan kota sebagai teks, jadi ikut diperbarui saat nama kota berubah.
        DB::transaction(function () use ($kota, $data, $namaLama) {
            $kota->update($data);
            if ($namaLama !== $data['nama_kota']) {
                JadwalKonser::where('kota', $namaLama)->update(['kota' => $data['nama_kota']]);
            }
        });

        return redirect()->route('admin.kota.index')->with('status', 'Kota diperbarui.');
    }

    public function destroy(Kota $kota)
    {
        if ($kota->jumlahJadwal() > 0) {
            return back()->withErrors('Kota sudah dipakai jadwal konser. Nonaktifkan saja, jangan dihapus.');
        }

        $kota->delete();

        return back()->with('status', 'Kota dihapus.');
    }

    private function validated(Request $request, ?Kota $kota = null): array
    {
        return $request->validate([
            'nama_kota' => ['required', 'max:60', Rule::unique('kota', 'nama_kota')->ignore($kota?->id_kota, 'id_kota')],
            'provinsi' => 'nullable|max:60',
            'status' => ['required', Rule::in([Kota::STATUS_AKTIF, Kota::STATUS_NONAKTIF])],
        ]);
    }
}
