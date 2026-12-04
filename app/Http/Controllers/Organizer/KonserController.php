<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Konser;
use App\Models\Kota;
use App\Models\Organizer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KonserController extends Controller
{
    private function currentOrganizer(): Organizer
    {
        return Auth::user()->organizer ?? abort(403, 'Profil organizer belum dilengkapi.');
    }

    private function authorizeKonser(Konser $konser): void
    {
        if ($konser->id_organizer !== $this->currentOrganizer()->id_organizer) {
            abort(403);
        }
    }

    public function index()
    {
        $organizer = Auth::user()->organizer;
        if (!$organizer) {
            return redirect()->route('organizer.profil-laporan.index', ['tab' => 'profil'])
                ->withErrors('Lengkapi profil organizer terlebih dahulu sebelum mengelola konser.');
        }

        return view('organizer.konser.index', [
            'organizer' => $organizer,
            'konsers' => $organizer->konser()->withCount(['jadwalKonser', 'paket'])->orderByDesc('id_konser')->get(),
        ]);
    }

    public function create()
    {
        $organizer = $this->currentOrganizer();
        if ($organizer->status_verifikasi !== Organizer::STATUS_TERVERIFIKASI) {
            return redirect()->route('organizer.konser.index')
                ->withErrors('Organizer harus berstatus terverifikasi oleh Admin sebelum membuat konser.');
        }

        return view('organizer.konser.form', [
            'konser' => new Konser(['batas_usia' => 'Semua Umur']),
            'genres' => Genre::aktif()->orderBy('nama_genre')->pluck('nama_genre'),
        ]);
    }

    public function store(Request $request)
    {
        $organizer = $this->currentOrganizer();
        if ($organizer->status_verifikasi !== Organizer::STATUS_TERVERIFIKASI) {
            return redirect()->route('organizer.konser.index')
                ->withErrors('Organizer belum terverifikasi.');
        }

        $data = $request->validate([
            'nama_konser' => 'required|max:150',
            'genre' => 'nullable|max:60',
            'lineup' => 'nullable|string',
            'batas_usia' => 'required|max:30',
            'deskripsi' => 'nullable|string',
            'syarat_ketentuan' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('poster-konser', 'public');
        }

        $data['id_organizer'] = $organizer->id_organizer;
        $data['status'] = Konser::STATUS_DRAFT;

        $konser = Konser::create($data);

        return redirect()->route('organizer.konser.show', $konser)
            ->with('status', 'Konser draft dibuat. Silakan lengkapi jadwal, lokasi, tiket, paket, dan petugas gate.');
    }

    public function show(Request $request, Konser $konser)
    {
        $this->authorizeKonser($konser);

        $konser->load([
            'jadwalKonser.kategoriTiket',
            'jadwalKonser.penugasanGate.petugas',
            'paket.detailPaket.kategoriTiket.jadwalKonser',
        ]);

        $petugasUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', Role::PETUGAS_GATE))
            ->where('status', User::STATUS_AKTIF)
            ->orderBy('nama')
            ->get();

        return view('organizer.konser.show', [
            'konser' => $konser,
            'tab' => $request->query('tab', 'jadwal'),
            'petugasUsers' => $petugasUsers,
            'daftarKota' => Kota::aktif()->orderBy('nama_kota')->pluck('nama_kota'),
        ]);
    }

    public function edit(Konser $konser)
    {
        $this->authorizeKonser($konser);
        return view('organizer.konser.form', [
            'konser' => $konser,
            'genres' => Genre::aktif()->orderBy('nama_genre')->pluck('nama_genre'),
        ]);
    }

    public function update(Request $request, Konser $konser)
    {
        $this->authorizeKonser($konser);

        $data = $request->validate([
            'nama_konser' => 'required|max:150',
            'genre' => 'nullable|max:60',
            'lineup' => 'nullable|string',
            'batas_usia' => 'required|max:30',
            'deskripsi' => 'nullable|string',
            'syarat_ketentuan' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            if ($konser->poster) {
                Storage::disk('public')->delete($konser->poster);
            }
            $data['poster'] = $request->file('poster')->store('poster-konser', 'public');
        }

        $konser->update($data);

        return redirect()->route('organizer.konser.show', $konser)
            ->with('status', 'Informasi konser diperbarui.');
    }

    public function destroy(Konser $konser)
    {
        $this->authorizeKonser($konser);

        if (!in_array($konser->status, [Konser::STATUS_DRAFT, Konser::STATUS_DITOLAK], true)) {
            return back()->withErrors('Hanya konser berstatus draft atau ditolak yang dapat dihapus.');
        }

        if ($konser->poster) {
            Storage::disk('public')->delete($konser->poster);
        }
        $konser->delete();

        return redirect()->route('organizer.konser.index')
            ->with('status', 'Konser dihapus.');
    }

    public function ajukan(Konser $konser)
    {
        $this->authorizeKonser($konser);

        if (!in_array($konser->status, [Konser::STATUS_DRAFT, Konser::STATUS_DITOLAK], true)) {
            return back()->withErrors('Konser tidak dalam status yang dapat diajukan.');
        }
        if ($konser->jadwalKonser()->count() === 0) {
            return back()->withErrors('Tambahkan minimal 1 jadwal & lokasi konser sebelum mengajukan.');
        }
        if ($konser->kategoriTiket()->count() === 0) {
            return back()->withErrors('Tambahkan minimal 1 kategori tiket sebelum mengajukan.');
        }

        $konser->update([
            'status' => Konser::STATUS_DIAJUKAN,
            'tgl_pengajuan' => now(),
            'catatan_verifikasi' => null,
        ]);

        return redirect()->route('organizer.konser.show', $konser)
            ->with('status', 'Konser berhasil diajukan ke Admin untuk verifikasi & penentuan sponsor.');
    }
}
