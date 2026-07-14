<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/history', function () {
    return view('history');
})->middleware('auth')->name('history');

Route::get('/profile', function () {
    return view('profile');
})->middleware('auth')->name('profile');

Route::get('/feedback', function () {
    return view('feedback');
})->middleware('auth')->name('feedback');

Route::get('/news', function () {
    return view('news');
})->name('news');

Route::get('/awareness', function () {
    return view('awareness');
})->name('awareness');


// ✅ THIS IS THE FIX (ADD THIS)
Route::get('/analyze-news', function () {
    return view('analyze-news');
})->middleware('auth')->name('analyze-news');


// AUTH ROUTES
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// USER ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/history', [UserController::class, 'history'])->name('user.history');
    Route::get('/user/feedback', [UserController::class, 'feedback'])->name('user.feedback');
    Route::post('/user/feedback', [UserController::class, 'submitFeedback'])->name('user.feedback.submit');
    Route::get('/user/news', [UserController::class, 'news'])->name('user.news');
    Route::get('/user/categories', [UserController::class, 'categories'])->name('user.categories');
    Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/user/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/user/settings', [UserController::class, 'settings'])->name('user.settings');
    Route::post('/user/settings/password', [UserController::class, 'changePassword'])->name('user.password');
    Route::post('/user/analyze', [UserController::class, 'analyze'])->name('user.analyze');
});


// ADMIN ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/admin/news', [AdminController::class, 'news'])->name('admin.news');
    Route::post('/admin/news', [AdminController::class, 'storeNews'])->name('admin.news.store');
    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::get('/admin/feedback', [AdminController::class, 'feedback'])->name('admin.feedback');
    Route::delete('/admin/feedback/{feedback}', [AdminController::class, 'deleteFeedback'])->name('admin.feedback.delete');
    Route::get('/admin/notifications', [AdminController::class, 'notifications'])->name('admin.notifications');
    Route::post('/admin/notifications', [AdminController::class, 'storeNotification'])->name('admin.notifications.store');
    Route::get('/admin/breaking', [AdminController::class, 'breakingNews'])->name('admin.breaking');
    Route::post('/admin/breaking', [AdminController::class, 'storeBreakingNews'])->name('admin.breaking.store');
    Route::get('/admin/history', [AdminController::class, 'history'])->name('admin.history');
    Route::delete('/admin/history/{history}', [AdminController::class, 'deleteHistory'])->name('admin.history.delete');
    Route::get('/admin/reports/users', [AdminController::class, 'exportUsers'])->name('admin.reports.users');
    Route::get('/admin/reports/analyses', [AdminController::class, 'exportAnalyses'])->name('admin.reports.analyses');
});