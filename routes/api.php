<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/book', [App\Http\Controllers\Author\BookController::class, 'index']);
Route::get('/book/{id}', [App\Http\Controllers\Author\BookController::class, 'show']);
Route::post('/book', [App\Http\Controllers\Author\BookController::class, 'store']);
Route::put('/book/{id}', [App\Http\Controllers\Author\BookController::class, 'update']);
Route::patch('/book/{id}', [App\Http\Controllers\Author\BookController::class, 'update']);
Route::delete('/book/{id}', [App\Http\Controllers\Author\BookController::class, 'destroy']);

Route::get('/category', [App\Http\Controllers\Admin\CategoryController::class, 'index']);
Route::get('/category/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'show']);
Route::post('/category', [App\Http\Controllers\Admin\CategoryController::class, 'store']);
Route::put('/category/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update']);
Route::patch('/category/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update']);
Route::delete('/category/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy']);

Route::get('/paymentMethod', [App\Http\Controllers\Admin\PaymentMethodController::class, 'index']);
Route::get('/paymentMethod/{id}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'show']);
Route::post('/paymentMethod', [App\Http\Controllers\Admin\PaymentMethodController::class, 'store']);
Route::put('/paymentMethod/{id}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'update']);
Route::patch('/paymentMethod/{id}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'update']);
Route::delete('/paymentMethod/{id}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'destroy']);
