<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/users', [UserController::class, 'getUser'])->name('user.list');

Route::get('/users/create', [UserController::class, 'showUserPage'])->name('user.add');
Route::post('/users/create', [UserController::class, 'addUser'])->name('user.add');

Route::get('/users/{id}/edit', [UserController::class, 'showEditUserPage'])->name('user.edit');
Route::put('/users/{id}/edit', [UserController::class, 'editUser'])->name('user.edit');
Route::delete('/users/{status}/delete', [UserController::class, 'deleteUser'])->name('user.delete');
Route::get('users/filter', [UserController::class, 'searchUser'])->name('user.filter');

Route::get('/blogs', [BlogController::class, 'getBlog'])->name('blog.list');

Route::get('/blogs/add', [BlogController::class, 'showBlog'])->name('blog.add');
Route::post('/blogs/add', [BlogController::class, 'addBlog'])->name('blog.add');