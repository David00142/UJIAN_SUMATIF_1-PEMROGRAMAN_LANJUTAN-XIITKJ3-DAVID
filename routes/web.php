<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Route untuk menampilkan daftar siswa
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// Route untuk menampilkan detail siswa berdasarkan ID
Route::get('/students/{studentId}', [StudentController::class, 'show'])->name('students.show');
