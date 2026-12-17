<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return view('welcome');
})->name('welcome');

Route::group(['prefix' => '/users'], function() {

    Route::get('/', [UserController::class, 'getUser'])->name('user.list');
    Route::get('/create', [UserController::class, 'showUserPage'])->name('user.add');
    Route::post('/create', [UserController::class, 'addUser'])->name('user.create');
    //edit section
    Route::get('/{id}/edit', [UserController::class, 'showEditUserPage'])->name('user.edit');
    Route::put('/{id}/edit', [UserController::class, 'editUser'])->name('user.edit');
    //special functions
    Route::delete('/{status}/delete', [UserController::class, 'deleteUser'])->name('user.delete');
    Route::get('/filter', [UserController::class, 'searchUser'])->name('user.filter');

});

Route::group(['prefix' => '/blogs'], function() {

    Route::get('/', [BlogController::class, 'getBlogs'])->name('blog.list');

    Route::get('/{id}/read', [BlogController::class, 'readBlog'])->name('blog.read');

    Route::get('/create', [BlogController::class, 'getCreateBlog'])->name('blog.createPage');

    Route::post('/create', [BlogController::class, 'createBlog'])->name('blog.create');

    Route::get('/{id}/update', [BlogController::class, 'getUpdateBlog'])->name('blog.updatePage');

    Route::put('/{id}/update', [BlogController::class, 'updateBlog'])->name('blog.update');

});

Route::group(['prefix' => '/comments/blogs'], function() {

    Route::post('/{id}/post', [CommentController::class, 'createComment'])->name('comment.post');

    Route::delete('/{blog_id}/delete/{comment_id}', [CommentController::class, 'deleteComment'])->name('comment.delete');

});
