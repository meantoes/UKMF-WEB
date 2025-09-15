<?php

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BphController;
use App\Http\Controllers\GalleryController;

// // Define a route for the home page
Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/bph', [BphController::class, 'dataPengurus'])->name('bph');
Route::get('/gallery', [GalleryController::class, 'showPictures'])->name('gallery.index');
Route::get('/gallery/{title}', [GalleryController::class, 'gallery'])->name('gallery.show');