<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyReportsController;
use App\Http\Controllers\ResolutionClaimController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WorkAdministratorController;
use App\Http\Controllers\AdminDatabaseController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/map', [DashboardController::class, 'index'])->name('map');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified', 'admin'])->name('dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.submit');
    Route::get('/password/forgot', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/password/email', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/password/reset/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/password/reset', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update-reset');
});
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.send');
    Route::post('/account/login-location', [AccountController::class, 'recordLoginLocation'])->middleware('throttle:5,1')->name('account.login-location');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
Route::get('/two-factor/challenge', [TwoFactorController::class, 'show'])->name('two-factor.challenge');
Route::post('/two-factor/challenge', [TwoFactorController::class, 'verify'])->middleware('throttle:8,1')->name('two-factor.verify');
Route::post('/two-factor/resend', [TwoFactorController::class, 'resend'])->middleware('throttle:3,1')->name('two-factor.resend');
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::get('/database', [AdminDatabaseController::class, 'index'])->name('database');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
    Route::patch('/users/{user}/support-role', [AdminController::class, 'updateSupportAgentRole'])->name('users.support-role');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');
    Route::patch('/reports/{report}/approve', [AdminController::class, 'approveReport'])->name('reports.approve');
    Route::post('/reports/cleanup-resolved', [AdminController::class, 'cleanupResolvedReports'])->name('reports.cleanup-resolved');
    Route::patch('/reports/{report}/reject', [AdminController::class, 'rejectReport'])->name('reports.reject');
    Route::patch('/resolution-claims/{claim}/approve', [AdminController::class, 'approveResolution'])->name('resolution.approve');
    Route::patch('/resolution-claims/{claim}/reject', [AdminController::class, 'rejectResolution'])->name('resolution.reject');
    Route::patch('/shop-orders/{order}/fulfill', [AdminController::class, 'fulfillOrder'])->name('orders.fulfill');
    Route::patch('/shop-orders/{order}/reject', [AdminController::class, 'rejectOrder'])->name('orders.reject');
    Route::get('/support-requests', [AdminController::class, 'supportRequests'])->name('support-requests');
    Route::patch('/support-requests/{supportRequest}/approve', [AdminController::class, 'approveSupportRequest'])->name('support-requests.approve');
    Route::patch('/support-requests/{supportRequest}/reject', [AdminController::class, 'rejectSupportRequest'])->name('support-requests.reject');
});
Route::middleware(['auth', 'verified', 'support'])->prefix('support')->name('support.')->group(function () {
    Route::get('/', [SupportController::class, 'index'])->name('index');
    Route::post('/users/{user}/change-requests', [SupportController::class, 'createChangeRequest'])->name('change-requests.store');
    Route::get('/tickets/{ticket}/review', [SupportController::class, 'reviewTicket'])->name('tickets.review');
    Route::post('/tickets/{ticket}/messages', [SupportController::class, 'replyTicket'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/password-change-recommendation', [SupportController::class, 'recommendPasswordChange'])->name('tickets.password-change-recommendation');
    Route::post('/tickets/{ticket}/change-requests', [SupportController::class, 'createTicketChangeRequest'])->name('tickets.change-requests.store');
    Route::post('/tickets/{ticket}/pins/{activityLog}', [SupportController::class, 'togglePin'])->name('tickets.pin');
});
Route::middleware(['auth', 'verified', 'work-admin'])->prefix('work-admin')->name('work-admin.')->group(function () {
    Route::get('/', [WorkAdministratorController::class, 'index'])->name('index');
    Route::post('/updates', [WorkAdministratorController::class, 'store'])->middleware('throttle:10,1')->name('updates.store');
});
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::patch('/users/{user}/work-role', [AdminController::class, 'updateWorkAdministratorRole'])->name('users.work-role');
    Route::patch('/work-updates/{workUpdate}/approve', [AdminController::class, 'approveWorkUpdate'])->name('work-updates.approve');
    Route::patch('/work-updates/{workUpdate}/reject', [AdminController::class, 'rejectWorkUpdate'])->name('work-updates.reject');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account.settings');
    Route::patch('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::patch('/account/two-factor', [AccountController::class, 'updateEmailTwoFactor'])->name('account.two-factor');
    Route::post('/account/support-requests/{supportRequest}/respond', [AccountController::class, 'respondSupportChange'])->name('account.support-requests.respond');
    Route::post('/account/password-change-requests/{passwordRequest}/respond', [AccountController::class, 'respondSupportPasswordChange'])->name('account.password-change-requests.respond');
    Route::post('/account/contact-support', [AccountController::class, 'contactSupport'])->middleware('throttle:5,1')->name('account.contact-support');
    Route::post('/account/support-tickets/{ticket}/messages', [SupportController::class, 'replyAsAccountHolder'])->name('account.support-tickets.reply');
    Route::patch('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::delete('/account', [AccountController::class, 'destroy'])->name('account.destroy');
    Route::get('/my-reports', [MyReportsController::class, 'index'])->name('my-reports');
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::post('/shop/{item}/redeem', [ShopController::class, 'redeem'])->middleware('throttle:10,1')->name('shop.redeem');
    Route::get('/reports/{report}/resolution-claims/create', [ResolutionClaimController::class, 'create'])->name('resolution.create');
    Route::post('/reports/{report}/resolution-claims', [ResolutionClaimController::class, 'store'])->middleware('throttle:10,1')->name('resolution.store');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->middleware('throttle:10,1')->name('reports.store');
});
