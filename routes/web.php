<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TahunAjarController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// ROUTES ADMIN
Route::middleware(['auth', 'isAdmin'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', function () {
        $siswa = \App\Models\Siswa::latest()->take(5)->get();
        return view('dashboard', compact('siswa'));
    })->middleware(['auth', 'isAdmin'])->name('dashboard');



    // CRUD Tahun Ajar
    Route::resource('tahun-ajar', TahunAjarController::class);

    // CRUD Jurusan
    Route::resource('jurusan', JurusanController::class);

    // CRUD Kelas
    Route::resource('kelas', KelasController::class)->parameters([
        'kelas' => 'kelas'
    ]);

    // CRUD Siswa
    Route::resource('siswa', SiswaController::class);

    Route::post('/siswa/{siswa}/changeclass', [SiswaController::class, 'changeClass'])
        ->name('siswa.changeClass');

    // CRUD User (Management user)
    Route::resource('user', UserController::class);
});

// ROUTE PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// AUTH ROUTES (login, register, logout)
require __DIR__ . '/auth.php';
