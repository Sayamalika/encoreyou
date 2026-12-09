<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        if (isset($user->status) && $user->status !== 'aktif') {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda sedang nonaktif. Silakan hubungi admin.']);
        }

        return match ($user->role?->nama_role) {
            'admin' => redirect()->route('admin.dashboard'),
            'organizer' => redirect()->route('organizer.dashboard'),
            'petugas_gate' => redirect()->route('gate.checkin.index'),
            // Untuk customer, lanjutkan ke halaman yang sebelumnya diminta
            // (misalnya checkout). Jika tidak ada tujuan sebelumnya, ke beranda.
            default => redirect()->intended(route('home')),
        };
    }
}
