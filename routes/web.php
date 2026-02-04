<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TestingController;

Route::get('/', function () {
    return redirect('/artikel');
});
// login Route
Route::get('/login', [App\Http\Controllers\LoginController::class, 'ShowLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [App\Http\Controllers\LoginController::class, 'login'])->name('login.post');
Route::post('/register', [App\Http\Controllers\LoginController::class, 'register'])->name('register.post');
Route::get('/register', [App\Http\Controllers\LoginController::class, 'ShowRegisterForm'])->name('register')->middleware('guest');
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Artikel Route
Route::get('/artikel', [App\Http\Controllers\TestingController::class, 'index'])->name('artikel.index')->middleware('auth');
Route::get('/artikel/create', [App\Http\Controllers\TestingController::class, 'create'])->name('artikel.create')->middleware('auth');
Route::post('/artikel', [App\Http\Controllers\TestingController::class, 'store'])->name('artikel.store')->middleware('auth');
Route::get('/artikel/{testing}', [App\Http\Controllers\TestingController::class, 'show'])->name('artikel.show')->middleware('auth');
Route::get('/artikel/edit/{testing}', [App\Http\Controllers\TestingController::class, 'edit'])->name('artikel.edit')->middleware('auth');
Route::put('/artikel/{testing}', [App\Http\Controllers\TestingController::class, 'update'])->name('artikel.update')->middleware('auth');
Route::delete('/artikel/{testing}', [App\Http\Controllers\TestingController::class, 'destroy'])->name('artikel.destroy')->middleware('auth');
Route::resource('artikel', TestingController::class)->middleware('auth');
