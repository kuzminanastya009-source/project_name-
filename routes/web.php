<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MainController;

//лаба 1 
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');

//лаба 2 (гл)
Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/galery/{image}', [MainController::class, 'gallery'])->name('gallery');
