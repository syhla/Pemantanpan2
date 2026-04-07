<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| REDIRECT ROLE SETELAH LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/redirect-role', function () {
    if(auth()->user()->role == 'admin'){
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware('auth');


Route::middleware(['auth'])->group(function(){

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/dashboard',[AdminDashboardController::class,'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/user/dashboard',[UserDashboardController::class,'index'])
        ->middleware('role:anggota')
        ->name('user.dashboard');


    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function(){

        // =========================
        // BUKU
        // =========================
        Route::resource('buku', BukuController::class);

        // =========================
        // ANGGOTA
        // =========================
        Route::resource('anggota', AnggotaController::class);

        // 🔥 RESET PASSWORD
        Route::get('anggota/{id}/reset-password', [AnggotaController::class, 'resetPassword'])
            ->name('anggota.resetPassword');

        // =========================
        // PEMINJAMAN (ADMIN VIEW)
        // =========================
        Route::get('peminjaman',[PeminjamanController::class,'indexAdmin'])
            ->name('admin.peminjaman');
    });


    /*
    |--------------------------------------------------------------------------
    | ANGGOTA AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:anggota')->group(function(){

        // =========================
        // PEMINJAMAN USER
        // =========================
        Route::resource('peminjaman', PeminjamanController::class);

        // =========================
        // KEMBALIKAN BUKU
        // =========================
        Route::post('kembali/{id}',[PeminjamanController::class,'kembali'])
            ->name('peminjaman.kembali');
    });

});
