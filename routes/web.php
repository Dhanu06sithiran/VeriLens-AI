<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/news', [\App\Http\Controllers\PublicController::class, 'news']);
Route::get('/about', [\App\Http\Controllers\PublicController::class, 'about']);
Route::get('language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ta', 'si'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
});
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/verify-email', [AuthController::class, 'showVerifyEmail'])->name('verify.email');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend');
    Route::get('/email-verified', function () {
        return view('auth.email-verified');
    })->name('email.verified');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/history', [\App\Http\Controllers\UserDashboardController::class, 'history']);
    Route::delete('/history/{id}', [\App\Http\Controllers\UserDashboardController::class, 'deleteHistory']);
    Route::get('/profile', [\App\Http\Controllers\UserDashboardController::class, 'profile']);
    Route::post('/profile', [\App\Http\Controllers\UserDashboardController::class, 'updateProfile']);
    Route::get('/feedback', [\App\Http\Controllers\UserDashboardController::class, 'showFeedback']);
    Route::post('/feedback', [\App\Http\Controllers\UserDashboardController::class, 'submitFeedback']);
    
    Route::get('/news', [\App\Http\Controllers\UserDashboardController::class, 'news']);
    Route::get('/api/news', [\App\Http\Controllers\UserDashboardController::class, 'fetchNews']);
    
    Route::get('/analyze', [\App\Http\Controllers\AnalysisController::class, 'showAnalyzeForm']);
    Route::post('/analyze/url', [\App\Http\Controllers\AnalysisController::class, 'analyzeUrl']);
    Route::post('/analyze/text', [\App\Http\Controllers\AnalysisController::class, 'analyzeText']);
    Route::post('/analyze/image', [\App\Http\Controllers\AnalysisController::class, 'analyzeImage']);
    Route::get('/result/{id}', [\App\Http\Controllers\AnalysisController::class, 'showResult']);
    
    Route::get('/awareness', [\App\Http\Controllers\UserDashboardController::class, 'awareness']);
    
    Route::get('/chat', [\App\Http\Controllers\UserDashboardController::class, 'chat']);
    Route::post('/chat/send', [\App\Http\Controllers\UserDashboardController::class, 'chatSend']);
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [\App\Http\Controllers\AdminDashboardController::class, 'users']);
    Route::get('/feedback', [\App\Http\Controllers\AdminDashboardController::class, 'feedback']);

    Route::get('/analyses', [\App\Http\Controllers\AdminDashboardController::class, 'analyses'])->name('admin.analyses');

    Route::get('/analyses/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'showAnalysis'])->name('admin.analysis.show');
    Route::delete('/analyses/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'deleteAnalysis'])->name('admin.analysis.delete');

    // Placeholder routes for remaining sidebar items
    Route::get('/news', function() { return view('admin.dashboard'); });
    Route::get('/settings', function() { return view('admin.dashboard'); });
});