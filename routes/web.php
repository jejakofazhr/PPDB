<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes (provided by Breeze)
require __DIR__.'/auth.php';

//Register routes
Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('student.dashboard');
    }
})->name('dashboard');

// Student routes
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/registration/create', [RegistrationController::class, 'create'])->name('registration.create');
    Route::post('/registration', [RegistrationController::class, 'store'])->name('registration.store');
    Route::get('/registration/edit', [RegistrationController::class, 'edit'])->name('registration.edit');
    Route::put('/registration', [RegistrationController::class, 'update'])->name('registration.update');
    Route::get('/registration/download-proof', [RegistrationController::class, 'downloadProof'])->name('registration.download-proof');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/registrations/{registration}', [AdminController::class, 'show'])->name('admin.registrations.show');
    Route::put('/registrations/{registration}/status', [AdminController::class, 'updateStatus'])->name('admin.registrations.update-status');
    Route::get('/export', [AdminController::class, 'export'])->name('admin.export');
});

// Profile routes (provided by Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
