<?php

use App\Http\Controllers\FurnitureController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FurnitureController::class, 'home'])->name('home');
Route::get('/about', [FurnitureController::class, 'about'])->name('about');
Route::get('/menu', [FurnitureController::class, 'menu'])->name('menu');
Route::get('/contact', [FurnitureController::class, 'contact'])->name('contact');
