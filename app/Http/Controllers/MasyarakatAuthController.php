<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasyarakatAuthController extends Controller
{
    // Form Register
    public function showRegister()
    {
        return view('auth.masyarakat-register');
    }

    // Form Login
    public function showLogin()
    {
        return view('auth.masyarakat-login');
    }

    // Logout
    public function register(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16|unique:masyarakat,nik',
            'nama' => 'required|string|max:35',
            'username' => 'required|string|max:25|unique:masyarakat,username',
            'password' => 'required|min:6|confirmed',
            'telp' => 'required|max:13',
        ]);

        Masyarakat::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => $request->password,
            'telp' => $request->telp,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nik' => 'required|digits:16',
            'password' => 'required',
        ]);

        $masyarakat = Masyarakat::where('nik', $credentials['nik'])
            ->where('password', $credentials['password']) // cek langsung plaintext
            ->first();

        if ($masyarakat) {
            Auth::guard('masyarakat')->login($masyarakat); // login manual
            $request->session()->regenerate();
            return redirect()->route('masyarakat');
        }

        return back()->withErrors([
            'nik' => 'NIK atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('masyarakat')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

}
