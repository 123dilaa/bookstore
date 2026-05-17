<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminContactController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);

Route::get('/about', function(){ return view('about'); });

Route::get('/contact', [ContactController::class, 'show']);
Route::post('/contact', [ContactController::class, 'store']);

// Auth
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Cart
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add/{book}', [CartController::class, 'add']);
Route::delete('/cart/remove/{book}', [CartController::class, 'remove']);
Route::post('/cart/checkout', [CartController::class, 'checkout']);

// Admin category CRUD (minimal)
Route::get('/admin/categories', [CategoryController::class, 'index']);
Route::get('/admin/categories/create', [CategoryController::class, 'create']);
Route::post('/admin/categories', [CategoryController::class, 'store']);
Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit']);
Route::put('/admin/categories/{category}', [CategoryController::class, 'update']);
Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy']);

// Admin lists
Route::get('/admin/users', [AdminUserController::class, 'index']);
Route::get('/admin/users/create', [AdminUserController::class, 'create']);
Route::post('/admin/users', [AdminUserController::class, 'store']);
Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit']);
Route::put('/admin/users/{user}', [AdminUserController::class, 'update']);
Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy']);
Route::get('/admin/orders', [OrderController::class, 'index']);
Route::post('/admin/orders/{order}/status', [OrderController::class, 'updateStatus']);
Route::get('/admin/contacts', [AdminContactController::class, 'index']);
Route::delete('/admin/contacts/{contact}', [AdminContactController::class, 'destroy']);

use App\Http\Controllers\AdminDashboardController;
Route::get('/admin', [AdminDashboardController::class, 'index']);

// Admin book management
use App\Http\Controllers\AdminBookController;
Route::get('/admin/books', [AdminBookController::class, 'index']);
Route::get('/admin/books/create', [AdminBookController::class, 'create']);
Route::post('/admin/books', [AdminBookController::class, 'store']);
Route::get('/admin/books/{book}/edit', [AdminBookController::class, 'edit']);
Route::put('/admin/books/{book}', [AdminBookController::class, 'update']);
Route::delete('/admin/books/{book}', [AdminBookController::class, 'destroy']);

// User orders
Route::get('/orders', [OrderController::class, 'userOrders'])->middleware('auth');

