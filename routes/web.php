<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RiwayatMedisController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\JadwalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Jika sudah login sebagai admin atau pasien, arahkan ke dashboard masing-masing
    if (session()->has('admin_id')) {
        return redirect()->route('dashboard');
    }

    if (session()->has('pasien_id')) {
        return redirect()->route('user.dashboard');
    }

    // Default: tampilkan halaman welcome untuk pengunjung yang belum login
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Admin Routes
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/pengaturan', 'admin.settings')->name('admin.settings');
    
    Route::resource('pasien', PasienController::class);
    Route::post('pasien/{pasien}/duplicate', [PasienController::class, 'duplicate'])->name('pasien.duplicate');
    Route::resource('dokter', DokterController::class);
    Route::resource('poli', PoliController::class);
    Route::post('poli/{poli}/duplicate', [PoliController::class, 'duplicate'])->name('poli.duplicate');
    Route::resource('riwayat-medis', RiwayatMedisController::class);
    Route::post('riwayat-medis/{riwayatMedis}/duplicate', [RiwayatMedisController::class, 'duplicate'])->name('riwayat-medis.duplicate');
});

// User Routes
Route::prefix('user')->middleware('pasien')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/profil', [UserDashboardController::class, 'profile'])->name('user.profile');
    Route::put('/profil/{pasien}', [UserDashboardController::class, 'updateProfile'])->name('user.profile.update');
    
    // Jadwal Routes
    Route::get('/jadwal', [\App\Http\Controllers\JadwalController::class, 'index'])->name('user.jadwal.index');
    Route::get('/jadwal/buat', [\App\Http\Controllers\JadwalController::class, 'create'])->name('user.jadwal.create');
    Route::post('/jadwal', [\App\Http\Controllers\JadwalController::class, 'store'])->name('user.jadwal.store');
    Route::get('/jadwal/{jadwal}/antrian', [\App\Http\Controllers\JadwalController::class, 'showAntrian'])->name('user.jadwal.antrian');
    Route::get('/jadwal/{jadwal}/edit', [\App\Http\Controllers\JadwalController::class, 'edit'])->name('user.jadwal.edit');
    Route::put('/jadwal/{jadwal}', [\App\Http\Controllers\JadwalController::class, 'update'])->name('user.jadwal.update');
    Route::delete('/jadwal/{jadwal}', [\App\Http\Controllers\JadwalController::class, 'destroy'])->name('user.jadwal.destroy');
    Route::get('/jadwal/dokter-by-poli', [\App\Http\Controllers\JadwalController::class, 'getDoktersByPoli'])->name('user.jadwal.getDoktersByPoli');
    Route::get('/jadwal/jam-by-dokter', [\App\Http\Controllers\JadwalController::class, 'getJamByDokter'])->name('user.jadwal.getJamByDokter');
    Route::get('/jadwal/dokter-otomatis', [\App\Http\Controllers\JadwalController::class, 'getDokterOtomatis'])->name('user.jadwal.getDokterOtomatis');
});
