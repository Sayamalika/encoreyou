<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MetodePembayaranController extends Controller
{
    public function index()
    {
        return view('admin.metode.index', [
            'metodes' => MetodePembayaran::orderBy('nama_metode')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.metode.form', ['metode' => new MetodePembayaran]);
    }

    public function store(Request $request)
    {
        MetodePembayaran::create($this->validated($request));

        return redirect()->route('admin.metode.index')->with('status', 'Metode pembayaran ditambahkan.');
    }

    public function edit(MetodePembayaran $metode)
    {
        return view('admin.metode.form', compact('metode'));
    }

    public function update(Request $request, MetodePembayaran $metode)
    {
        $metode->update($this->validated($request));

        return redirect()->route('admin.metode.index')->with('status', 'Metode pembayaran diperbarui.');
    }

    public function destroy(MetodePembayaran $metode)
    {
        if ($metode->pembayaran()->exists()) {
            return back()->withErrors('Metode sudah pernah dipakai pembayaran. Nonaktifkan saja, jangan dihapus.');
        }

        $metode->delete();

        return back()->with('status', 'Metode pembayaran dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_metode' => 'required|max:50',
            'jenis'       => ['required', Rule::in([
                MetodePembayaran::JENIS_TRANSFER,
                MetodePembayaran::JENIS_E_WALLET,
                MetodePembayaran::JENIS_VA,
            ])],
            'status'      => ['required', Rule::in([
                MetodePembayaran::STATUS_AKTIF,
                MetodePembayaran::STATUS_NONAKTIF,
            ])],
        ]);
    }
}
