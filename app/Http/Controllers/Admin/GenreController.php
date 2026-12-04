<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Konser;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::orderBy('nama_genre')->get();
        $pemakaian = Konser::whereNotNull('genre')
            ->selectRaw('genre, COUNT(*) as total')
            ->groupBy('genre')
            ->pluck('total', 'genre');

        return view('admin.genre.index', compact('genres', 'pemakaian'));
    }

    public function create()
    {
        return view('admin.genre.form', ['genre' => new Genre(['status' => Genre::STATUS_AKTIF])]);
    }

    public function store(Request $request)
    {
        Genre::create($this->validated($request));

        return redirect()->route('admin.genre.index')->with('status', 'Genre ditambahkan.');
    }

    public function edit(Genre $genre)
    {
        return view('admin.genre.form', compact('genre'));
    }

    public function update(Request $request, Genre $genre)
    {
        $data = $this->validated($request, $genre);
        $namaLama = $genre->nama_genre;

        // Konser menyimpan genre sebagai teks, jadi ikut diperbarui saat nama genre berubah.
        \Illuminate\Support\Facades\DB::transaction(function () use ($genre, $data, $namaLama) {
            $genre->update($data);
            if ($namaLama !== $data['nama_genre']) {
                Konser::where('genre', $namaLama)->update(['genre' => $data['nama_genre']]);
            }
        });

        return redirect()->route('admin.genre.index')->with('status', 'Genre diperbarui.');
    }

    public function destroy(Genre $genre)
    {
        if ($genre->jumlahKonser() > 0) {
            return back()->withErrors('Genre sudah dipakai konser. Nonaktifkan saja, jangan dihapus.');
        }

        $genre->delete();

        return back()->with('status', 'Genre dihapus.');
    }

    private function validated(Request $request, ?Genre $genre = null): array
    {
        return $request->validate([
            'nama_genre' => ['required', 'max:60', Rule::unique('genre', 'nama_genre')->ignore($genre?->id_genre, 'id_genre')],
            'status' => ['required', Rule::in([Genre::STATUS_AKTIF, Genre::STATUS_NONAKTIF])],
        ]);
    }
}
