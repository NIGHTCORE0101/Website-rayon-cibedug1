<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\AlumniController as AdminAlumniController;

// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Kegiatan
Route::get('/activities', [ActivityController::class, 'index'])->name('activities');

// Halaman Peta Tempat Tinggal Siswa
Route::get('/map', [HomeController::class, 'map'])->name('map');

// Halaman Data Siswa
Route::get('/students', [StudentController::class, 'index'])->name('students');

// Halaman Alumni
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni');

// Halaman Kontak & Kolaborasi
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Route untuk autentikasi
require __DIR__.'/auth.php';

// Route untuk admin (hanya bisa diakses oleh admin)
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD untuk siswa
    Route::resource('students', AdminStudentController::class);

    // CRUD untuk alumni
    Route::resource('alumni', AdminAlumniController::class);
});
