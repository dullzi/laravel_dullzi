<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RumahSakitController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/rumah_sakit', [RumahSakitController::class, 'index'])->name('rumah_sakit');
Route::get('/rumah_sakit/create', [RumahSakitController::class, 'create'])->name('rumah_sakit.create');
Route::post('/rumah_sakit/store', [RumahSakitController::class, 'store'])->name('rumah_sakit.store');
Route::get('/rumah_sakit/{id}/edit', [RumahSakitController::class, 'edit'])->name('rumah_sakit.edit');
Route::put('/rumah_sakit/{id}', [RumahSakitController::class, 'update'])->name('rumah_sakit.update');
Route::delete('/rumah_sakit/{id}', [RumahSakitController::class, 'destroy'])->name('rumah_sakit.destroy');


Route::get('/rumah-sakit', [DataController::class, 'rumahSakit'])->name('rumah-sakit');

Route::get('/pasien', [PasienController::class, 'index'])->name('pasien'); // <-- nama route 'pasien'
Route::get('/pasien/filter/{id?}', [PasienController::class, 'filter'])->name('pasien.filter');
Route::get('/pasien/{id}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
Route::put('/pasien/{id}', [PasienController::class, 'update'])->name('pasien.update');
Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');

Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
Route::post('/pasien/store', [PasienController::class, 'store'])->name('pasien.store');