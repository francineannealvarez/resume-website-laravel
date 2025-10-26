<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResumeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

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
    Route::get('/resume', [ResumeController::class, 'index'])->name('resume');

    // Edit resume page
    Route::get('/resume/edit', [ResumeController::class, 'edit'])->name('resume.edit');

    // Update resume (form submission)
    // Option 1: Use POST in route + POST in form (simplest)
    Route::post('/resume/update', [ResumeController::class, 'update'])->name('resume.update');

    // Option 2: Use PUT in route + POST in form + @method('PUT')
    // Route::put('/resume/update', [ResumeController::class, 'update'])->name('resume.update');

    // Download resume as PDF
    Route::get('/resume/download', [ResumeController::class, 'download'])->name('resume.download');

});
