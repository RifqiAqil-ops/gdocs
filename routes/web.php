<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// =========================================================
// Routes yang memerlukan autentikasi
// =========================================================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DocumentController::class, 'index'])
        ->name('dashboard');

    // POST /documents        → store (buat dokumen baru & redirect ke editor)
    // GET  /documents/{uuid}/edit → edit (halaman editor)
    // PATCH /documents/{uuid}     → update (AJAX save)
    // DELETE /documents/{uuid}    → destroy (AJAX trash)
    Route::post('/documents',               [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit',[DocumentController::class, 'edit'])->name('documents.edit');
    Route::patch('/documents/{document}',   [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}',  [DocumentController::class, 'destroy'])->name('documents.destroy');

});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
