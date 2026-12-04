<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role')->orderBy('id_user');

        if ($request->filled('role')) {
            $query->where('id_role', $request->role);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('nama', 'ilike', "%{$q}%")->orWhere('email', 'ilike', "%{$q}%"));
        }

        return view('admin.pengguna.index', [
            'users' => $query->get(),
            'roles' => Role::orderBy('id_role')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.pengguna.form', [
            'user' => new User(['status' => User::STATUS_AKTIF]),
            'roles' => Role::orderBy('id_role')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        User::create([
            'id_role' => $data['id_role'],
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'status' => $data['status'],
            'password_hash' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.pengguna.index')->with('status', 'Pengguna ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('admin.pengguna.form', [
            'user' => $pengguna,
            'roles' => Role::orderBy('id_role')->get(),
        ]);
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $this->validated($request, $pengguna);

        if ($pengguna->id_user === Auth::id()) {
            // Admin tidak boleh mencabut role atau menonaktifkan akunnya sendiri.
            $data['id_role'] = $pengguna->id_role;
            $data['status'] = User::STATUS_AKTIF;
        }

        $payload = [
            'id_role' => $data['id_role'],
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'status' => $data['status'],
        ];

        if (! empty($data['password'])) {
            $payload['password_hash'] = Hash::make($data['password']);
        }

        $pengguna->update($payload);

        return redirect()->route('admin.pengguna.index')->with('status', "Pengguna {$pengguna->nama} diperbarui.");
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->id_user === Auth::id()) {
            return back()->withErrors('Tidak dapat menghapus akun sendiri.');
        }

        $dipakai = $pengguna->organizer()->exists()
            || $pengguna->pesanan()->exists()
            || $pengguna->tiket()->exists()
            || $pengguna->penugasanGate()->exists()
            || $pengguna->checkinDiproses()->exists()
            || $pengguna->konserDiverifikasi()->exists()
            || $pengguna->refundDiproses()->exists()
            || $pengguna->transferAsal()->exists()
            || $pengguna->transferTujuan()->exists();

        if ($dipakai) {
            return back()->withErrors('Pengguna sudah memiliki riwayat data. Nonaktifkan saja, jangan dihapus.');
        }

        $pengguna->delete();

        return back()->with('status', 'Pengguna dihapus.');
    }

    public function toggleStatus(User $pengguna)
    {
        if ($pengguna->id_user === Auth::id()) {
            return back()->withErrors('Tidak dapat menonaktifkan akun sendiri.');
        }

        $pengguna->update([
            'status' => $pengguna->status === User::STATUS_AKTIF ? User::STATUS_NONAKTIF : User::STATUS_AKTIF,
        ]);

        return back()->with('status', "Status pengguna {$pengguna->nama} diperbarui.");
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'id_role' => 'required|exists:role,id_role',
            'nama' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user?->id_user, 'id_user')],
            'no_hp' => 'nullable|string|max:20',
            'status' => ['required', Rule::in([User::STATUS_AKTIF, User::STATUS_NONAKTIF])],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);
    }
}
