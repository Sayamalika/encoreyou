<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | Menangani pendaftaran customer dan pendaftaran penyelenggara (organizer).
    | Organizer baru berstatus "menunggu" sampai Admin memverifikasinya.
    |
    */

    use RegistersUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showOrganizerRegistrationForm()
    {
        return view('auth.register', ['asOrganizer' => true]);
    }

    protected function isOrganizerRequest(array $data): bool
    {
        return ($data['tipe'] ?? null) === 'organizer';
    }

    protected function validator(array $data)
    {
        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        if ($this->isOrganizerRequest($data)) {
            $rules['nama_organizer'] = ['required', 'string', 'max:100'];
            $rules['kontak'] = ['required', 'string', 'max:100'];
        }

        return Validator::make($data, $rules);
    }

    protected function create(array $data)
    {
        $namaRole = $this->isOrganizerRequest($data) ? Role::ORGANIZER : Role::CUSTOMER;
        $role = Role::where('nama_role', $namaRole)->firstOrFail();

        return DB::transaction(function () use ($data, $role) {
            $user = User::create([
                'id_role' => $role->id_role,
                'nama' => $data['nama'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'] ?? null,
                'password_hash' => Hash::make($data['password']),
                'status' => User::STATUS_AKTIF,
            ]);

            if ($this->isOrganizerRequest($data)) {
                Organizer::create([
                    'id_user' => $user->id_user,
                    'nama_organizer' => $data['nama_organizer'],
                    'kontak' => $data['kontak'],
                    'status_verifikasi' => Organizer::STATUS_MENUNGGU,
                ]);
            }

            return $user;
        });
    }

    /**
     * Setelah registrasi, organizer menuju dashboard-nya. Customer kembali ke halaman
     * yang diminta sebelum login/register (contohnya halaman checkout).
     */
    protected function registered(Request $request, $user)
    {
        if ($user->role?->nama_role === Role::ORGANIZER) {
            return redirect()->route('organizer.dashboard')
                ->with('status', 'Akun penyelenggara dibuat. Admin akan memverifikasi profilmu sebelum kamu bisa membuat konser.');
        }

        return redirect()->intended(route('home'));
    }
}
