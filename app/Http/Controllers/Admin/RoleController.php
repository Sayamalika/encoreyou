<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    private const BAWAAN = [Role::ADMIN, Role::ORGANIZER, Role::PETUGAS_GATE, Role::CUSTOMER];

    public function index()
    {
        return view('admin.role.index', [
            'roles' => Role::withCount('users')->orderBy('id_role')->get(),
            'bawaan' => self::BAWAAN,
        ]);
    }

    public function create()
    {
        return view('admin.role.form', ['role' => new Role, 'bawaan' => self::BAWAAN]);
    }

    public function store(Request $request)
    {
        Role::create($this->validated($request));

        return redirect()->route('admin.role.index')->with('status', 'Role ditambahkan.');
    }

    public function edit(Role $role)
    {
        return view('admin.role.form', ['role' => $role, 'bawaan' => self::BAWAAN]);
    }

    public function update(Request $request, Role $role)
    {
        $data = $this->validated($request, $role);

        if (in_array($role->nama_role, self::BAWAAN, true)) {
            unset($data['nama_role']);
        }

        $role->update($data);

        return redirect()->route('admin.role.index')->with('status', 'Role diperbarui.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->nama_role, self::BAWAAN, true)) {
            return back()->withErrors('Role bawaan sistem tidak dapat dihapus.');
        }

        if ($role->users()->exists()) {
            return back()->withErrors('Role masih dipakai oleh pengguna dan tidak dapat dihapus.');
        }

        $role->delete();

        return back()->with('status', 'Role dihapus.');
    }

    private function validated(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'nama_role' => [
                'required',
                'max:30',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('role', 'nama_role')->ignore($role?->id_role, 'id_role'),
            ],
            'deskripsi' => 'nullable|string|max:150',
        ], [
            'nama_role.regex' => 'Nama role hanya boleh huruf kecil, angka, dan garis bawah.',
        ]);
    }
}
