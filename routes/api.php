<?php
// php artisan install:api

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users/{name?}', function($name = null) {
    return '안녕, '.$name;
})->where('name', '[a-zA-Z]+');

Route::get('/products/{id?}', function($id = null) {
    return '제품 ID: '.$id;
})->where('id', '[0-9]+');