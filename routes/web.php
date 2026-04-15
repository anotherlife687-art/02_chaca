<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\PengampuController;
use App\Http\Controllers\Guru\NilaiController;
use App\Models\Pengampu;
use App\Models\Mapel;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('welcome');
});

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Users CRUD
    Route::resource('users', UserController::class);

    // Mapel CRUD
    Route::resource('mapel', MapelController::class);

    // Pengampu CRUD
    Route::resource('pengampu', PengampuController::class);

    // Delete guru from pengampu
    Route::delete('pengampu/hapus-guru/{guru}', [PengampuController::class, 'destroyByGuru'])
        ->name('pengampu.destroy.byGuru');

    // Mapel by guru (API)
    Route::get('pengampu/mapel-by-guru/{guru}', function ($guruId) {
        $mapelTerpakai = Pengampu::where('guru_id', $guruId)->pluck('mapel_id');
        return Mapel::whereNotIn('id', $mapelTerpakai)->get();
    });
});

/*
|--------------------------------------------------------------------------
| Guru Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:guru'])->prefix('guru')->name('guru.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [GuruController::class, 'index'])->name('dashboard');

    // Tugas CRUD
    Route::post('tugas/store', [GuruController::class, 'storeTugas'])->name('tugas.store');
    Route::get('tugas/{id}/edit', [GuruController::class, 'editTugas'])->name('tugas.edit');
    Route::put('tugas/{id}', [GuruController::class, 'updateTugas'])->name('tugas.update');
    Route::delete('tugas/{id}', [GuruController::class, 'deleteTugas'])->name('tugas.delete');

    // Mapel
    Route::get('mapel/{pengampu}', [GuruController::class, 'showMapel'])->name('mapel.show');

    // Nilai
Route::get('tugas/{id}/nilai', [NilaiController::class, 'inputNilaiTugas'])
    ->name('nilai.tugas');

Route::post('nilai', [NilaiController::class, 'store'])
    ->name('nilai.store');

Route::delete('nilai/{nilai}', [NilaiController::class, 'destroy'])
    ->name('nilai.destroy');

Route::get('nilai/{nilai}/edit', [NilaiController::class, 'edit'])
    ->name('nilai.edit');

Route::put('nilai/{nilai}', [NilaiController::class, 'update'])
    ->name('nilai.update');

Route::get('nilai/{nilai}', [NilaiController::class, 'show'])
    ->name('nilai.show');

});

/*
|--------------------------------------------------------------------------
| Siswa Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';