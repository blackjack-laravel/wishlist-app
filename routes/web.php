<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

Route::get('/user', [AuthController::class, 'user']);


Route::middleware('auth')->group(function () {
    Route::get('/api/wishlists', [WishlistController::class, 'index']);
    Route::post('/api/wishlists', [WishlistController::class, 'store']);
    Route::get('/api/wishlists/{wishlist}', [WishlistController::class, 'show']);
    Route::patch('/api/wishlists/{wishlist}', [WishlistController::class, 'update']);
    Route::delete('/api/wishlists/{wishlist}', [WishlistController::class, 'destroy']);

    Route::post('/api/wishlists/{wishlist}/items', [ItemController::class, 'store']);
    Route::patch('/api/wishlists/{wishlist}/items/{item}', [ItemController::class, 'update']);
    Route::delete('/api/wishlists/{wishlist}/items/{item}', [ItemController::class, 'destroy']);
});

Route::get('/api/shared/{shareToken}', [WishlistController::class, 'publicByToken']);

Route::view('/{any}', 'app')
    ->where('any', '^(?!api(?:/|$)).*$');
