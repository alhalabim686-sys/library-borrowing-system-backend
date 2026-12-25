<?php

use App\Http\Controllers\Api\Borrower\FavoriteController;
use App\Http\Controllers\Api\BorrowingRequestController;
use Illuminate\Support\Facades\Route;

// Borrower-only routes (already behind auth:sanctum + role:borrower). Owner: developer 1.

Route::get('/favorites', [FavoriteController::class, 'index']);
Route::post('/favorites', [FavoriteController::class, 'store']);
Route::delete('/favorites/{book}', [FavoriteController::class, 'destroy'])->whereNumber('book');

Route::post('/borrowing-requests', [BorrowingRequestController::class, 'store']);
