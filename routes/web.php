<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\DebugController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LabController;

// Public pages
Route::get('/', [PageController::class, 'home']);
Route::get('/guide', [PageController::class, 'guide']);
Route::get('/greet', [PageController::class, 'greet']);
Route::get('/pages', [PageController::class, 'loadPage']);

// Products
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/search', [ProductController::class, 'search']);

// Blog
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{id}', [PostController::class, 'show']);
Route::post('/posts/{id}/comment', [PostController::class, 'comment']);

// Auth - NO rate limiting
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/forgot-password', [AuthController::class, 'forgotForm']);
Route::post('/forgot-password', [AuthController::class, 'forgot']);

// Profile & Orders - IDOR (no ownership check)
Route::get('/profile/{id}', [ProfileController::class, 'show']);
Route::post('/profile/{id}', [ProfileController::class, 'update']);
Route::get('/orders/{id}', [OrderController::class, 'show']);
Route::post('/orders', [OrderController::class, 'store']);

// Admin panel - NO auth middleware
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/users', [AdminController::class, 'users']);
Route::post('/admin/users/{id}/delete', [AdminController::class, 'deleteUser']);

// Tools
Route::get('/tools/ping', [ToolController::class, 'pingForm']);
Route::post('/tools/ping', [ToolController::class, 'ping']);
Route::get('/tools/fetch', [ToolController::class, 'fetchForm']);
Route::post('/tools/fetch', [ToolController::class, 'fetch']);
Route::post('/webhook', [ToolController::class, 'webhook']);

// Upload - unrestricted
Route::get('/upload', [UploadController::class, 'form']);
Route::post('/upload', [UploadController::class, 'upload']);
Route::post('/upload/delete', [UploadController::class, 'deleteSelected']);

// Transfer - CSRF disabled
Route::get('/transfer', [TransferController::class, 'form']);
Route::post('/transfer', [TransferController::class, 'transfer']);

// Open redirect
Route::get('/redirect', [RedirectController::class, 'go']);

// Debug endpoints
Route::get('/debug', [DebugController::class, 'env']);
Route::get('/phpinfo', [DebugController::class, 'phpinfo']);
Route::get('/logs', [DebugController::class, 'logs']);
Route::get('/about', [DebugController::class, 'about']);

// Lab index
Route::get('/lab', [LabController::class, 'index']);
