<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/history/status/{location}/{code}', [HistoryController::class, 'getStatus']);

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

// Route::get('/dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    Route::get('', [UserController::class, 'index'])->name('user.index');

    Route::controller(UserController::class)->prefix('user')->name('user.')->group(function(){
        // Route::get('/', 'index')->name('index');

        Route::get('/all', 'all')->name('all');
        Route::post('/create', 'create')->name('create');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::controller(TruckController::class)->prefix('truck')->name('truck.')->group(function(){
        Route::get('/', 'index')->name('index');

        Route::get('/all', 'all')->name('all');
        Route::post('/upload', 'upload')->name('upload');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::controller(HistoryController::class)->prefix('history')->name('history.')->group(function(){
        Route::get('/', 'index')->name('index');

        Route::get('/export', 'export')->name('export');
        
        Route::get('/all', 'all')->name('all');
        Route::post('/create', 'create');
        Route::put('/update/{id}', 'update');
        Route::delete('/delete/{id}', 'delete');
        Route::post('/test', 'test');
    });
});

require __DIR__.'/auth.php';
