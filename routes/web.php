<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
<<<<<<< HEAD
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/users', [UserController::class, 'getUser'])->name('user.list');
Route::post('/users/add', [UserController::class, 'addUser'])->name('user.add');

Route::get('/blogs', [BlogController::class, 'getBlog'])->name('blog.list');

Route::get('/blogs/add', [BlogController::class, 'showBlog'])->name('blog.add');
Route::post('/blogs/add', [BlogController::class, 'addBlog'])->name('blog.add');
=======
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return view('welcome');
})->name('welcome');

Route::group(['prefix' => '/users'], function() {

    Route::get('/', [UserController::class, 'getUser'])->name('user.list');

    Route::post('/create', [UserController::class, 'createUser'])->name('user.create');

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
>>>>>>> origin/Fedelis
