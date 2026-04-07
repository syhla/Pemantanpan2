<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Data statistik global untuk sidebar/dashboard admin
        View::composer('admin.*', function ($view) {
            $totalBuku       = Buku::count();
            $totalAnggota    = Anggota::count();
            $totalPeminjaman = Peminjaman::count();
            $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();

            $view->with(compact(
                'totalBuku',
                'totalAnggota',
                'totalPeminjaman',
                'peminjamanAktif'
            ));
        });
    }
}