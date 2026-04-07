<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login user
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // cek email & password
        $request->authenticate();

        // regenerate session biar aman
        $request->session()->regenerate();

        // ambil data user yg login
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT BERDASARKAN ROLE
        |--------------------------------------------------------------------------
        */
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login berhasil sebagai Admin');
        }

        if ($user->role === 'anggota') {
            return redirect()->route('user.dashboard')
                ->with('success', 'Login berhasil sebagai Anggota');
        }

        // fallback kalau role aneh / belum ada
        Auth::logout();
        return redirect('/login')->withErrors([
            'email' => 'Role user tidak dikenali.'
        ]);
    }

    /**
     * Logout user
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // hapus session lama
        $request->session()->invalidate();

        // generate csrf token baru
        $request->session()->regenerateToken();

        return redirect('/')->with('success','Berhasil logout');
    }
}