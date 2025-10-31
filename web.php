<?php

use App\Http\Controllers\DegreeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
    // Route::get('/profile', [PostController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [PostController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [PostController::class, 'destroy'])->name('profile.destroy');
    Route::get('/create', [PostController::class, 'create'])->name('create');
    Route::post('/store', [PostController::class, 'store'])->name('store');
    Route::get('/index', [PostController::class, 'index'])->name('index');
    Route::get('/edit/{id}', [PostController::class, 'edit'])->name('edit');
    Route::post('/update/{id}', [PostController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PostController::class, 'destroy'])->name('destroy');


    // Route::get('/degree', [DegreeController::class, 'degree'])->name('degree.create');
    // Route::post('/degree/store', [DegreeController::class, 'store'])->name('degree.store');
    // Route::get('/degree/index', [DegreeController::class, 'index'])->name('degree.index');
    // Route::get('/degree/edit/{id}', [DegreeController::class, 'edit'])->name('degree.edit');
    // Route::post('/degree/update/{id}', [DegreeController::class, 'update'])->name('degree.update');
    // Route::delete('/degree/delete/{id}', [DegreeController::class, 'destroy'])->name('degree.destroy');

// require __DIR__ . '/auth.php';
