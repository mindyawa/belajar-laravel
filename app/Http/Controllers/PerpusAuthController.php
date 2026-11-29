<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerpusAuthController extends Controller
{
    // Menampilkan form registrasi
    public function register()
    {
        return view('perpus_register');
    }

    // Menyimpan akun baru
    public function simpanRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:pustakawan,anggota'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // password dienkripsi
            'role'     => $request->role,
        ]);

        return redirect('/perpus/login')->with('sukses', 'Registrasi berhasil! Silakan login.');
    }

    // Menampilkan form login
    public function login()
    {
        return view('perpus_login');
    }

    // Memverifikasi email & password
    public function cekLogin(Request $request)
    {
        $kredensial = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            return redirect('/perpus/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah!',
        ])->onlyInput('email');
    }

    // Halaman dashboard (wajib login)
    public function dashboard()
    {
        return view('perpus_dashboard');
    }

    // Halaman khusus pustakawan
    public function kelolaBuku()
    {
        return view('perpus_kelola_buku');
    }

    // Halaman khusus anggota
    public function pinjamBuku()
    {
        return view('perpus_pinjam_buku');
    }

    // Menghapus sesi login
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/perpus/login')->with('sukses', 'Kamu berhasil logout.');
    }
}