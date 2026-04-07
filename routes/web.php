<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\SupportController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog');
Route::get('/nosotros', [AboutController::class, 'index'])->name('about');
Route::get('/soporte', [SupportController::class, 'index'])->name('support');
Route::post('/soporte', [SupportController::class, 'store'])->name('support.store');