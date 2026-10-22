<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DigitalArtController;

Route::get('/', [DigitalArtController::class, 'home'])
    ->name('home');

Route::get('/koleksi', [DigitalArtController::class, 'index'])
    ->name('gallery.index');

Route::get('/lukisan/{id}', [DigitalArtController::class, 'show'])
    ->name('gallery.show');

Route::get('/tentang', [DigitalArtController::class, 'about'])
    ->name('about');

Route::get('/kontak', [DigitalArtController::class, 'contact'])
    ->name('contact');
