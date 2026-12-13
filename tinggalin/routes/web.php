<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantComplaintController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantDashboardController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TenantBillController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms/{room:room_number}', [HomeController::class, 'show'])->name('rooms.show');

Route::get('/lang/{locale}', function ($locale) {
    abort_unless(in_array($locale, ['id', 'en']), 404);

    session(['locale' => $locale]);

    return back();
})->name('lang.switch');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,15')->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Area terautentikasi ----------
Route::middleware(['auth', 'active', 'tenant.scope'])->group(function () {

    // Bukti bayar: owner/admin semua, tenant hanya miliknya (dicek di controller)
    Route::get('/payments/{payment}/proof', [PaymentController::class, 'proof'])
        ->middleware('role:OWNER,ADMIN,TENANT')->name('payments.proof');

    // Owner & Admin (approve/reject pembayaran tetap dibatasi ke OWNER di controller)
    Route::prefix('owner')->middleware('role:OWNER,ADMIN')->name('owner.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'owner'])->name('dashboard');

        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
        Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
        Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.status');

        Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
        Route::post('/tenants', [TenantController::class, 'store'])->name('tenants.store');
        Route::get('/tenants/{tenant}', [TenantController::class, 'show'])->name('tenants.show');
        Route::put('/tenants/{tenant}', [TenantController::class, 'update'])->name('tenants.update');

        Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
        Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
        Route::patch('/rentals/{rental}/checkout', [RentalController::class, 'checkout'])->name('rentals.checkout');

        Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
        Route::post('/bills/generate', [BillController::class, 'generateAll'])->name('bills.generate');

        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
        Route::patch('/payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');

        Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
        Route::patch('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.status');
    });

    // Khusus Owner
    Route::prefix('owner')->middleware('role:OWNER')->name('owner.')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');
    });

    Route::prefix('tenant')->middleware('role:TENANT')->name('tenant.')->group(function () {
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('dashboard');
        Route::get('/bills', [TenantBillController::class, 'index'])->name('bills.index');
        Route::post('/bills', [PaymentController::class, 'store'])->name('bills.store');
        Route::get('/complaints', [TenantComplaintController::class, 'index'])->name('complaints.index');
        Route::post('/complaints', [TenantComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    });
});
