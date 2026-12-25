<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BorrowingRequestController;
use App\Http\Controllers\Api\Catalog\BookController;
use App\Http\Controllers\Api\Catalog\CategoryController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

// Routes of BOTH roles (already behind auth:sanctum). Owner: developer 1.

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/profile', [ProfileController::class, 'show']);
Route::put('/profile', [ProfileController::class, 'update']);
Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

// Catalog (read-only; creating / editing books and categories is in owner.php).
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show'])->whereNumber('book');

// Borrowing requests: a borrower sees his own, the owner sees all (the workflow actions are in owner.php).
Route::get('/borrowing-requests', [BorrowingRequestController::class, 'index']);
Route::get('/borrowing-requests/{id}', [BorrowingRequestController::class, 'show'])->whereNumber('id');
