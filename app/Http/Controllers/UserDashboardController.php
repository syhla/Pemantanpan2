<?php

namespace App\Http\Controllers;

class UserDashboardController extends Controller
{
    public function index()
    {
        $riwayat = auth()->user()
            ->anggota
            ->peminjaman()
            ->with('details.buku')
            ->latest()
            ->get();

        return view('user.dashboard', compact('riwayat'));
    }
}