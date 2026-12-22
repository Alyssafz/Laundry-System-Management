<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TransaksiController as T;
use Illuminate\Support\Facades\Route;

// Route khusus tamu (belum login)
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'loginForm')->name('login');
    Route::post('/login', 'login');
    Route::get('/register', 'registerForm')->name('register');
    Route::post('/register', 'register');
});

// Route yang wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil/foto', [ProfilController::class, 'foto'])->name('profil.foto');
    // Menu khusus admin (dicek di AdminController)
    Route::get('/karyawan', [AdminController::class, 'karyawan'])->name('karyawan');
    Route::put('/karyawan/{user}', [AdminController::class, 'update']);
    Route::delete('/karyawan/{user}', [AdminController::class, 'destroy']);
    Route::get('/rekap', [AdminController::class, 'rekap'])->name('rekap');
    Route::get('/', [T::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/data', [T::class, 'data'])->name('dashboard.data');
    Route::get('/transaksi', [T::class, 'index'])->name('transaksi.index');
    Route::patch('/transaksi/{transaksi}/status', [T::class, 'status']);
    Route::put('/transaksi/{transaksi}', [T::class, 'update']);
    Route::delete('/transaksi/{transaksi}', [T::class, 'destroy']);
    Route::get('/transaksi/tambah', [T::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi/hitung', [T::class, 'hitung'])->name('transaksi.hitung');
    Route::post('/transaksi', [T::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}/nota/{format}', [T::class, 'nota'])
        ->whereIn('format', ['pdf', 'xlsx'])->name('transaksi.nota');
});
