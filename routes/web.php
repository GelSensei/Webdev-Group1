<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/users', [UserController::class, 'getUser'])->name('user.list');

Route::get('/users/add', [UserController::class, 'showUserPage'])->name('user.add');
Route::post('/users/add', [UserController::class, 'addUser'])->name('user.add');

Route::get('/blogs', [BlogController::class, 'getBlog'])->name('blog.list');

Route::get('/blogs/add', [BlogController::class, 'showBlog'])->name('blog.add');
Route::post('/blogs/add', [BlogController::class, 'addBlog'])->name('blog.add');