<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TestingController;

Route::get('/', function () {
    return view('auth.register');
});
// login Route
Route::get('/login', [App\Http\Controllers\LoginController::class, 'ShowLoginForm'])->name('login');    
Route::post('/login', [App\Http\Controllers\LoginController::class, 'login'])->name('login.post');
Route::post('/register', [App\Http\Controllers\LoginController::class, 'register'])->name('register.post');
Route::get('/register', [App\Http\Controllers\LoginController::class, 'ShowRegisterForm'])->name('register');
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');  

// Artikel Route
Route::get('/artikel', [App\Http\Controllers\TestingController::class, 'index'])->name('artikel.index');
Route::get('/artikel/create', [App\Http\Controllers\TestingController::class, 'create'])->name('artikel.create');
Route::post('/artikel', [App\Http\Controllers\TestingController::class, 'store'])->name('artikel.store');
Route::get('/artikel/{testing}', [App\Http\Controllers\TestingController::class, 'show'])->name('artikel.show');
Route::get('/artikel/edit/{testing}', [App\Http\Controllers\TestingController::class, 'edit'])->name('artikel.edit');
Route::put('/artikel/{testing}', [App\Http\Controllers\TestingController::class, 'update'])->name('artikel.update');
Route::delete('/artikel/{testing}', [App\Http\Controllers\TestingController::class, 'destroy'])->name('artikel.destroy');
Route::resource('artikel', TestingController::class);

