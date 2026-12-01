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
            'admin' => redirect()->route('admin.venue.index'),
            default => redirect()->route('home'),
        };
    }
}
