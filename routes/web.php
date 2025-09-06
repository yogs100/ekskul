<?php

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\PembinaController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\EkstrakurikulerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Auth
Route::get('/', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/register', [RegisterController::class, 'store']);
Route::post('/logout', [LoginController::class, 'logout']);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/profile', [DashboardController::class, 'profile']);
Route::get('/password', [DashboardController::class, 'password']);
Route::post('/updatePassword', [DashboardController::class, 'updatePassword']);

// Login as Admin
Route::middleware(['admin'])->group(function () {
    Route::resource('/pembina', PembinaController::class);
    Route::post('/pembina/resetPassword', [PembinaController::class, 'resetPassword']);
    Route::resource('/pelatih', PelatihController::class);
    Route::post('/pelatih/resetPassword', [PelatihController::class, 'resetPassword']);
    Route::resource('/siswa', SiswaController::class);
    Route::post('/siswa/resetPassword', [SiswaController::class, 'resetPassword']);
    Route::resource('/level', LevelController::class);
});

// Login as Pembina
Route::middleware(['pembina'])->group(function () {
    Route::resource('/ekstrakurikuler', EkstrakurikulerController::class);
    Route::get('/laporanEkstrakurikuler', [ExportController::class, 'ekstrakurikuler']);
    Route::get('/filterLaporanEkstrakurikuler', [ExportController::class, 'filterEkstrakurikuler']);
    Route::get('/exportEkstrakurikuler', [ExportController::class, 'exportEkstrakurikuler']);
    Route::get('/laporanPenilaian', [ExportController::class, 'penilaian']);
    Route::get('/exportPenilaian', [ExportController::class, 'exportPenilaian']);
});

// Login as Pelatih
Route::middleware(['pelatih'])->group(function () {
    Route::get('/pelatihEkstrakurikuler', [EkstrakurikulerController::class, 'pelatihEkstrakurikuler']);
    Route::resource('/penilaian', PenilaianController::class);
});

// Login as Siswa
Route::middleware(['siswa'])->group(function () {
    Route::get('/siswaEkstrakurikuler', [EkstrakurikulerController::class, 'siswaEkstrakurikuler']);
    Route::get('/siswaEkstrakurikuler/create', [EkstrakurikulerController::class, 'createEkstrakurikuler']);
    Route::post('/siswaEkstrakurikuler/store', [EkstrakurikulerController::class, 'storeEkstrakurikuler']);
    Route::get('/jadwalEkstrakurikuler', [EkstrakurikulerController::class, 'jadwalEkstrakurikuler']);
});

Route::get('/hash', function () {
    return Hash::make('password');
});
