<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $petugas = Petugas::where('username', $request->username)->first();

        // Cek password tanpa hash
        if ($petugas && $petugas->password === $request->password) {
            Auth::guard('petugas')->login($petugas);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function logout()
    {
        Auth::guard('petugas')->logout();
        return redirect()->route('admin.login');
    }
    public function showLoginPetugas()
    {
        return view('petugas.auth.login');
    }

    public function loginPetugas(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $petugas = Petugas::where('username', $request->username)->first();

        // Cek password tanpa hash
        if ($petugas && $petugas->password === $request->password) {
            Auth::guard('petugas')->login($petugas);
            return redirect()->route('petugas.dashboard');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function logoutPetugas()
    {
        Auth::guard('petugas')->logout();
        return redirect()->route('petugas.login');
    }
}
