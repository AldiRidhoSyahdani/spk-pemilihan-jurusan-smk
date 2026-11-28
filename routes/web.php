<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\SekolahController;
use App\Http\Controllers\Admin\AHPController;
use App\Http\Controllers\Admin\PenilaianController as AdminPenilaianController;

use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\PenilaianController as GuruPenilaianController;

use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\KuesionerController;

/*
|--------------------------------------------------------------------------
| ROOT – redirect ke halaman login admin
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('admin.login');
});

/*
|--------------------------------------------------------------------------
| AUTH – Login & Logout terpisah per role
|--------------------------------------------------------------------------
*/

// Admin
Route::get('/login/admin',  [AuthController::class, 'loginAdmin'])->name('admin.login');
Route::post('/login/admin', [AuthController::class, 'prosesLoginAdmin'])->name('admin.proses.login');

// Guru
Route::get('/login/guru',  [AuthController::class, 'loginGuru'])->name('guru.login');
Route::post('/login/guru', [AuthController::class, 'prosesLoginGuru'])->name('guru.proses.login');

// Siswa
Route::get('/login/siswa',  [AuthController::class, 'loginSiswa'])->name('siswa.login');
Route::post('/login/siswa', [AuthController::class, 'prosesLoginSiswa'])->name('siswa.proses.login');

// Logout (universal)
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['login', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    Route::resource('guru', GuruController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('sekolah', SekolahController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('kriteria', KriteriaController::class);

    // AHP Perbandingan & Perhitungan
    Route::get('/ahp', [AHPController::class, 'index'])->name('admin.ahp.index');
    Route::post('/ahp/hitung', [AHPController::class, 'hitung'])->name('admin.ahp.hitung');
    Route::get('/ahp/hasil', [AHPController::class, 'hasilRedirect'])->name('admin.ahp.hasil');
    Route::get('/ahp/bobot', [AHPController::class, 'bobot'])->name('admin.ahp.bobot');

    // SAW & Nilai Siswa
    Route::get('/nilai', [AdminPenilaianController::class, 'index'])->name('admin.nilai.index');
    Route::get('/nilai/input/{id_siswa}', [AdminPenilaianController::class, 'input'])->name('admin.nilai.input');
    Route::post('/nilai/simpan/{id_siswa}', [AdminPenilaianController::class, 'simpan'])->name('admin.nilai.simpan');
    Route::post('/saw/hitung', [AdminPenilaianController::class, 'hitungSAW'])->name('admin.saw.hitung');
    Route::get('/saw/proses', [AdminPenilaianController::class, 'prosesSAW'])->name('admin.saw.proses');
    Route::post('/saw/simpan', [AdminPenilaianController::class, 'simpanSAW'])->name('admin.saw.simpan');
    Route::get('/saw/hasil', [AdminPenilaianController::class, 'hasilSAW'])->name('admin.saw.hasil');
    Route::get('/saw/sekolah/{id_siswa}', [AdminPenilaianController::class, 'detailSekolah'])->name('admin.saw.sekolah');
    Route::get('/saw/cetak', [AdminPenilaianController::class, 'cetak'])->name('admin.saw.cetak');

    // Profil Admin
    Route::get('/profil', [AdminDashboard::class, 'profil'])->name('admin.profil');
    Route::post('/profil', [AdminDashboard::class, 'updateProfil'])->name('admin.profil.update');
});

/*
|--------------------------------------------------------------------------
| GURU
|--------------------------------------------------------------------------
*/
Route::middleware(['login', 'role:guru'])->prefix('guru')->group(function () {
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('guru.dashboard');
    Route::get('/siswa', [GuruDashboard::class, 'siswa'])->name('guru.siswa');
    Route::get('/penilaian/{id_siswa}', [GuruPenilaianController::class, 'create'])->name('guru.penilaian.create');
    Route::post('/penilaian/{id_siswa}', [GuruPenilaianController::class, 'store'])->name('guru.penilaian.store');
    Route::get('/rekomendasi', [GuruDashboard::class, 'rekomendasi'])->name('guru.rekomendasi');
    Route::get('/rekomendasi/sekolah/{id_siswa}', [GuruDashboard::class, 'detailSekolah'])->name('guru.rekomendasi.sekolah');
    Route::get('/rekomendasi/cetak', [GuruDashboard::class, 'cetak'])->name('guru.rekomendasi.cetak');
    Route::get('/profil', [GuruDashboard::class, 'profil'])->name('guru.profil');
    Route::post('/profil', [GuruDashboard::class, 'updateProfil'])->name('guru.profil.update');
});

/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['login', 'role:siswa'])->prefix('siswa')->group(function () {
    Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('siswa.dashboard');
    Route::get('/kuesioner', [KuesionerController::class, 'index'])->name('siswa.kuesioner');
    Route::post('/kuesioner', [KuesionerController::class, 'store'])->name('siswa.kuesioner.store');
    Route::get('/rekomendasi', [SiswaDashboard::class, 'rekomendasi'])->name('siswa.rekomendasi');
    Route::get('/profil', [SiswaDashboard::class, 'profil'])->name('siswa.profil');
    Route::post('/profil', [SiswaDashboard::class, 'updateProfil'])->name('siswa.profil.update');
});