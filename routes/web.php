<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\EngineerController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\AdminDashboardController;
Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // TEMS Complaint System
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints/store', [ComplaintController::class, 'store'])->name('complaints.store');

    // Admin Routes (Protected)

    

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');

        Route::get('/complaints', [ComplaintController::class, 'index'])
            ->name('admin.complaints.index');

        Route::get('/complaints/{id}/edit', [ComplaintController::class, 'edit'])
            ->name('admin.complaints.edit');

        Route::put('/complaints/{id}', [ComplaintController::class, 'update'])
            ->name('admin.complaints.update');
    });

    // Engineer Routes
Route::middleware('role:engineer')->prefix('engineer')->group(function () {

    Route::get('/dashboard', [EngineerController::class, 'dashboard'])
        ->name('engineer.dashboard');

        Route::get('/complaints', [EngineerController::class, 'complaints'])
    ->name('engineer.complaints');

    Route::get('/complaints/{id}', [EngineerController::class, 'show'])
    ->name('engineer.complaints.show');

    Route::put('/complaints/{id}/update-status', [EngineerController::class, 'updateStatus'])
    ->name('engineer.complaints.updateStatus');
});

// Technician Routes
Route::middleware('role:technician')->prefix('technician')->group(function () {

    Route::get('/dashboard', [TechnicianController::class, 'dashboard'])
        ->name('technician.dashboard');
     Route::get('/complaints/{id}', [TechnicianController::class, 'show'])
        ->name('technician.complaints.show');

    Route::put('/complaints/{id}/status', [TechnicianController::class, 'updateStatus'])
    ->name('technician.complaints.update-status');

});

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';