<?php

use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/videos', [PageController::class, 'videos'])->name('videos');
Route::get('/books', [PageController::class, 'books'])->name('books');
Route::get('/vr', [PageController::class, 'vr'])->name('vr');