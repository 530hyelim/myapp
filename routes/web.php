<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\StringController;
use App\Http\Controllers\ArrayController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SessionController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [ProductController::class, 'index'])->name('product.index');

Route::get('/home/{name?}', [HomeController::class, 'index'])->name('home.index');

Route::get('/user/{name?}', function($name = null) {
    $age = 17;
    return view('user', compact('name', 'age')); // compact('name') == ['name' => $name]
});

Route::get('/test1', function() {
    return view('test1', [
        'name' => '<b>혜림</b>',
        'script' => '<script>alert("XSS 공격!!");</script>']);
});

Route::get('posts', [ClientController::class, 'getAllPost'])->name('posts.getallpost');
Route::get('posts/{id}', [ClientController::class, 'getPostById'])->name('posts.getpostbyid');
Route::get('add-post', [ClientController::class, 'addPost'])->name('posts.addpost');
Route::get('update-post', [ClientController::class, 'updatePost'])->name('posts.updatepost');
Route::get('delete-post/{id}', [ClientController::class, 'deletePost'])->name('posts.deletepost');

Route::get('string', [StringController::class, 'index'])->name('string.index');
Route::get('array', [ArrayController::class, 'index'])->name('array.index');

Route::get('users', [UserController::class, 'index'])->name('user.index');

Route::get('login', [LoginController::class, 'index'])->name('login.index');
Route::post('login', [LoginController::class, 'loginSubmit'])->name('login.submit');

Route::get('session/get', [SessionController::class, 'getSessionData'])->name('session.get');
Route::get('session/store', [SessionController::class, 'storeSessionData'])->name('session.store');
Route::get('session/delete', [SessionController::class, 'deleteSessionData'])->name('session.delete');

Route::get('post', [PostController::class, 'getAllPost'])->name('post.getallpost');
Route::get('add-post', [PostController::class, 'addPost'])->name('post.addpost');
Route::post('add-submit', [PostController::class, 'addPostSubmit'])->name('post.addsubmit');
Route::get('post/{id}', [PostController::class, 'getPostById'])->name('post.getpostbyid');
Route::get('edit-post/{id}', [PostController::class, 'editPost'])->name('post.edit'); // 수정 form
Route::post('update-post', [PostController::class, 'updatePost'])->name('post.update'); // 수정 처리
Route::get('delete-post/{id}', [PostController::class, 'deletePost'])->name('post.delete');
Route::get('inner-join', [PostController::class, 'innerJoinClause'])->name('post.innerjoin');
Route::get('all-posts', [PostController::class, 'getAllPostsUsingModel']);
