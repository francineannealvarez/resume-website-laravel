<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResumeController;

// ------------------ Authentication ------------------

// Show login form
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Login action
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout action
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ------------------ Resume Routes (Protected) ------------------
Route::middleware('auth')->group(function () {

    // View resume
    Route::get('/dashboard', [ResumeController::class, 'index'])->name('resume');

    // Edit resume page
    Route::get('/dashboard/edit', [ResumeController::class, 'edit'])->name('resume.edit');

    // Update resume (form submission)
    Route::post('/dashboard/update', [ResumeController::class, 'update'])->name('resume.update');

    // Download resume as PDF
    Route::get('/dashboard/download', [ResumeController::class, 'download'])->name('resume.download');

    // Public route
    Route::get('/resume/public/{id}', [ResumeController::class, 'publicView'])->name('resume.public');Route::get('/resume/{id}', [ResumeController::class, 'publicView'])->name('resume.public');
});
