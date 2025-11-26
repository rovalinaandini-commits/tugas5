<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;


Route::get('/', function () {
    return view('welcome');
});

// READ
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
// CREATE (Form)
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
// CREATE (Simpan)
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
// SHOW
Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');
// UPDATE (Form)
Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
// UPDATE (Simpan)
Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
// DELETE (Hapus)
Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
