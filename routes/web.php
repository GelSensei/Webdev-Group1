<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() { return view('welcome'); }) -> name('welcome');

Route::group(['prefix' => '/users'], function() {

    Route::get('/', [UserController::class, 'index']) -> name('user.index');

    Route::get('/create', [UserController::class, 'create_get']) -> name('user.create_get');

    Route::post('/create', [UserController::class, 'create_post']) -> name('user.create_post');

    Route::get('/filter', [UserController::class, 'filter'])-> name('user.filter');

    Route::get('/{id}/edit', [UserController::class, 'edit_get']) -> name('user.edit_get');

    Route::put('/{id}/edit', [UserController::class, 'edit_put']) -> name('user.edit_put');

    Route::delete('/{id}/delete', [UserController::class, 'delete']) -> name('user.delete');

});

Route::group(['prefix' => '/blogs'], function() {

    Route::get('/', [BlogController::class, 'index']) -> name('blog.index');

    Route::get('/create', [BlogController::class, 'create_get']) -> name('blog.create_get');

    Route::post('/create', [BlogController::class, 'create_post']) -> name('blog.create_post');

    Route::get('/filter', [BlogController::class, 'filter']) -> name('blog.filter');

    Route::get('/{id}', [BlogController::class, 'read']) -> name('blog.read');

    Route::get('/{id}/edit', [BlogController::class, 'edit_get']) -> name('blog.edit_get');

    Route::put('/{id}/edit', [BlogController::class, 'edit_put']) -> name('blog.edit_put');

    Route::delete('/{id}/delete', [BlogController::class, 'delete']) -> name('blog.delete');

});

Route::group(['prefix' => '/trash'], function() {

    Route::get('/', [TrashController::class, 'trash_get']) -> name('trash.get');

    Route::patch('/u/{id}/restore', [TrashController::class, 'trash_user_restore']) -> name('trash.user_restore');

    Route::delete('/u/{id}/delete', [TrashController::class, 'trash_user_delete']) -> name('trash.user_delete');

    Route::patch('/b/{id}/restore', [TrashController::class, 'trash_blog_restore']) -> name('trash.blog_restore');

    Route::delete('/b/{id}/delete', [TrashController::class, 'trash_blog_delete']) -> name('trash.blog_delete');

});

Route::group(['prefix' => '/comments/blogs'], function() {

    Route::post('/{id}/post', [CommentController::class, 'createComment']) -> name('comment.post');

    Route::delete('/{blog_id}/delete/{comment_id}', [CommentController::class, 'deleteComment']) -> name('comment.delete');

});
