<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();

        $dipinjam = Peminjaman::whereNull('tanggal_kembali')->count();
        $kembali  = Peminjaman::whereNotNull('tanggal_kembali')->count();

        // 🔥 FIX RELASI
        $aktivitasTerkini = Peminjaman::with([
                'anggota.user',
                'details.buku'
            ])
            ->latest()
            ->take(5)
            ->get();

        // 🔥 STAT MINGGUAN
        $startOfWeek = Carbon::now()->startOfWeek();

        $statMingguan = collect(range(0, 6))->map(function ($i) use ($startOfWeek) {
            $tanggal = $startOfWeek->copy()->addDays($i);

            return Peminjaman::whereDate('created_at', $tanggal)->count();
        })->toArray();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'dipinjam',
            'kembali',
            'aktivitasTerkini',
            'statMingguan'
        ));
    }
}
