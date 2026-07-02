<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ComplaintController;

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

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/admin/complaints', [ComplaintController::class, 'index'])
    ->name('admin.complaints.index');

Route::get('/admin/complaints/{id}/edit', [ComplaintController::class, 'edit'])
->name('admin.complaints.edit');

Route::put('/admin/complaints/{id}', [ComplaintController::class, 'update'])
->name('admin.complaints.update');


require __DIR__.'/auth.php';