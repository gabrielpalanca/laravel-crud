<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('index');
// });

// Route::get('/profile', function () {
//     return view('profile');
// });

// Route::get('/contact', function () {
//     return view('contact');
// });

Route::get('/', [IndexController::class, 'index']);

Route::get('/profile', [ProfileController::class, 'index']);

Route::get('/contact', [ContactController::class, 'index']);

Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::get('/users/form', [UserController::class, 'form'])->name('users.form');

Route::post('/users/store', [UserController::class, 'store'])->name('users.store');

Route::delete('/users/{id}', [UserController::class, 'delete'])->name('users.delete');

Route::put('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');

Route::put('/users/update', [UserController::class, 'update'])->name('users.update');