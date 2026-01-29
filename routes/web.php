<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/deposit', [DashboardController::class, 'depositing'])->name('deposit');
    Route::get('/history', [DashboardController::class, 'history'])->name('history');
    Route::get('/withdraw', [DashboardController::class, 'withdraw'])->name('withdraw');
    Route::post('/withdraw', [DashboardController::class, 'withdrawPost'])->name('withdraw.fund');
    Route::post('/deposit', [DashboardController::class, 'depositPost'])->name('deposit.post');
    Route::post('/ajax-verify-bank', [DashboardController::class, 'ajaxVerify']);
    Route::post('/ verify-account', [DashboardController::class, 'verifyAccount']);
    Route::get('/invest', [DashboardController::class, 'invest'])->name('invest');
    Route::post('/activate-plan/{id}', [DashboardController::class, 'activatePlan'])->name('activate.plan');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');

    // API routes
    Route::get('/api/referrals', [ReferralController::class, 'getReferrals'])->name('referrals.list');
    Route::get('/api/recent-activity', [ActivityController::class, 'getRecentActivity'])->name('recent.activity');
    Route::get('/api/active-products', [DashboardController::class, 'getActiveProducts'])->name('api.active.products');
    Route::get('/api/investment-report', [DashboardController::class, 'getInvestmentReport'])->name('api.investment.report');
    Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('change.password');

    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/admin/create', [AdminController::class, 'create_admin']);
Route::get('/login/admin', [AdminController::class, 'loginadmin'])->name('admin.login.form');
// Route::get('/login/admin', function () {
//     return view('auth.admin');
// })->name('admin.login.form');
Route::post('/admin/login', [AdminController::class, 'adminLogin'])->name('admin.login');
Route::prefix('/admin')->middleware('auth:admin')->controller(AdminController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('admin.dashboard');
    Route::get('/users', 'users')->name('admin.users');
    Route::post('/users/update', 'updateUser')->name('admin.users.update');
    Route::get('/investments', 'investments')->name('admin.investments');
    Route::post('/products/store', 'storeProduct')->name('admin.products.store');
    Route::post('/products/update/{id}', 'updateProduct')->name('admin.products.update');
    Route::get('/products/delete/{id}', 'deleteProduct')->name('admin.products.delete');
    Route::get('/approve_deposits', 'approve_deposits')->name('admin.approve_deposits');
    Route::get('/approve_withdrawal', 'aprovewit');
    Route::get('/reject_withdrawal', 'rejectwit');
    Route::get('/approve_pending', 'aproveped');
    Route::get('/reject_pending', 'rejectped');
});

require __DIR__ . '/auth.php';
