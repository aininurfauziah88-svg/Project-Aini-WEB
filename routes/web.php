<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/profile', [MahasiswaController::class, 'index'])
    ->name('profile');

Route::get('/project', [ProjectController::class, 'index'])
    ->name('project.index');

Route::get('/project/{id}', [ProjectController::class, 'show'])
    ->name('project.show');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.template');
    })->name('home');
});
