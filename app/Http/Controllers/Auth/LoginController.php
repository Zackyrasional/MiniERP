<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // Fungsi ini mencegat pengguna setelah berhasil login, lalu mengarahkannya sesuai jabatan
    protected function authenticated(Request $request, $user): RedirectResponse
    {
        return redirect()->intended($user->redirectPath());
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}