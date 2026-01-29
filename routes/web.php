<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubtaakController;
use App\Http\Controllers\TaakController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route - now handled by TaakController
Route::get('/dashboard', [TaakController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Task routes
    Route::resource('taken', TaakController::class);
    Route::get('taken/{taak}/subtaken', [SubtaakController::class, 'index'])->name('taken.subtaken.index');
    Route::get('taken/{taak}/subtaken/create', [SubtaakController::class, 'create'])->name('taken.subtaken.create');
    
    // Task management routes
    Route::get('prullenbak', [TaakController::class, 'trash'])->name('taken.trash');
    Route::post('taken/{id}/restore', [TaakController::class, 'restore'])->name('taken.restore');
    Route::delete('taken/{id}/force-delete', [TaakController::class, 'forceDelete'])->name('taken.force-delete');
    Route::post('taken/{taak}/mark-completed', [TaakController::class, 'markCompleted'])->name('taken.mark-completed');

    // Category routes
    Route::resource('categorien', CategorieController::class);
    Route::get('api/categorien', [CategorieController::class, 'api'])->name('categorien.api');

    // Subtask routes
    Route::resource('subtaken', SubtaakController::class);
    Route::post('subtaken/{subtaak}/toggle-completed', [SubtaakController::class, 'toggleCompleted'])->name('subtaken.toggle-completed');
    Route::post('taken/{taak}/subtaken/update-order', [SubtaakController::class, 'updateOrder'])->name('subtaken.update-order');
});

require __DIR__.'/auth.php';
