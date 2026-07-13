<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKinerjaController;
use App\Http\Controllers\SkpTargetController;
use App\Http\Controllers\KatimkerController;
use App\Http\Controllers\SkpController; // PASTIKAN INI ADA

Route::get('/', function () { return view('welcome'); });

Route::middleware(['auth', 'verified'])->group(function () {

    // 1. GATEWAY & DASHBOARD (Hanya 1 rute untuk /dashboard)
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'super_admin'       => redirect()->route('superadmin.dashboard'),
            'admin_kepegawaian' => redirect()->route('admin.dashboard'),
            'katimker'          => redirect()->route('katimker.dashboard'),
            default             => app(DashboardController::class)->pegawai(), // Panggil method langsung
        };
    })->name('dashboard');

    Route::post('/switch-year', [DashboardController::class, 'switchYear'])->name('year.switch');
    // Tambahkan baris ini di dalam group middleware auth
Route::get('/dashboard', [DashboardController::class, 'pegawai'])->name('pegawai.dashboard');
    // 2. DASHBOARD SPESIFIK
    Route::get('/superadmin/dashboard', [DashboardController::class, 'superAdmin'])->name('superadmin.dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/katimker/dashboard', [DashboardController::class, 'katimker'])->name('katimker.dashboard');

    // 3. SKP ROUTES
    // Sesuaikan "SkpTargetController" jika Anda menggunakan nama controller yang berbeda
Route::get('/skp/{id}/detail', [\App\Http\Controllers\SkpTargetController::class, 'show'])->name('skp.show');
    Route::get('/skp/step1', [SkpTargetController::class, 'step1'])->name('skp.step1'); // RUTE YANG DICARI
    Route::get('/skp/target', [SkpTargetController::class, 'index'])->name('skp.target.index');
    Route::get('/skp/target/create', [SkpTargetController::class, 'create'])->name('skp.target.create');
    Route::post('/skp/target/store', [SkpTargetController::class, 'store'])->name('skp.target.store');

    Route::get('/skp/step2', [SkpTargetController::class, 'step2'])->name('skp.step2');
    Route::post('/skp/step2', [SkpTargetController::class, 'storeStep2'])->name('skp.step2.store');

    Route::get('/skp/step3', [SkpTargetController::class, 'step3'])->name('skp.step3');
    Route::post('/skp/submit', [SkpTargetController::class, 'submit'])->name('skp.submit');

    // 4. KATIMKER REVIEW ROUTES
    Route::get('/katimker/skp/{id}/review', [KatimkerController::class, 'review'])->name('katimker.skp.review');
    Route::patch('/katimker/skp/{id}/status', [KatimkerController::class, 'updateStatus'])->name('katimker.skp.status');
    Route::get('/katimker/laporan-bawahan', [KatimkerController::class, 'indexLaporanBawahan'])->name('katimker.laporan.index');
    Route::get('/katimker/laporan-bawahan/{id}/review', [KatimkerController::class, 'reviewLaporanBawahan'])->name('katimker.laporan.review');
    Route::patch('/katimker/laporan-bawahan/{id}/status', [KatimkerController::class, 'updateLaporanStatus'])->name('katimker.laporan.status');
    // 5. LAPORAN pegawai
    // Tambahkan route ini di dalam grup middleware auth
Route::get('/laporan/matriks', [LaporanKinerjaController::class, 'index'])->name('laporan.index');
Route::get('/laporan/create', [LaporanKinerjaController::class, 'create'])->name('laporan.create');
    Route::get('/laporan/create', [LaporanKinerjaController::class, 'create'])->name('laporan.create'); // Tambahkan rute ini
    Route::post('/laporan/upload', [LaporanKinerjaController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/view/{id}', [LaporanKinerjaController::class, 'show'])->name('laporan.view');
    Route::patch('/laporan/{id}/status', [LaporanKinerjaController::class, 'updateStatus'])->name('laporan.status');
// Pastikan ini ada di dalam group middleware auth dan role katimker
Route::patch('/katimker/laporan/{id}/penilaian', [App\Http\Controllers\KatimkerController::class, 'storePenilaian'])->name('katimker.laporan.penilaian');
Route::get('/katimker/penilaian-perilaku/{skp_id}/{periode}', [App\Http\Controllers\KatimkerController::class, 'formPerilaku'])->name('katimker.perilaku.form');
Route::post('/katimker/penilaian-perilaku/store', [App\Http\Controllers\KatimkerController::class, 'storePerilaku'])->name('katimker.perilaku.store');
Route::get('/perilaku/matriks', [LaporanKinerjaController::class, 'matriksPerilaku'])->name('perilaku.index');
Route::get('/admin/pegawai/{id}', [App\Http\Controllers\AdminController::class, 'pegawaiDetail'])->name('admin.pegawai.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
