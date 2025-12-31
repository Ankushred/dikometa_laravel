<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;

// ====================================================
// 1. GUEST ROUTES (Login/Register)
// ====================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ====================================================
// 2. SHARED ROUTES (Logout)
// Accessible by anyone (we handle the logic in controller)
// ====================================================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ====================================================
// 3. MEMBER ROUTES (Protected by 'member.auth')
// ====================================================
Route::middleware(['member.auth'])->group(function () {
    Route::get('/member_panel', [MemberController::class, 'panel'])->name('member.panel');
    Route::post('/member_panel/request', [MemberController::class, 'storeRequest'])->name('member.request.store');
});


// ====================================================
// 4. ADMIN ROUTES (Protected by 'auth' AND 'role:admin')
// ====================================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Approval
    Route::get('/admin/approval', [DashboardController::class, 'approval'])->name('admin.approval');
    Route::post('/admin/approval/{id}/{action}', [DashboardController::class, 'processApproval'])->name('admin.process');

    // Members
    Route::get('/anggota/create', [MemberController::class, 'create'])->name('anggota.create');
    Route::post('/anggota', [MemberController::class, 'store'])->name('anggota.store');
    Route::get('/anggota', [MemberController::class, 'index'])->name('anggota.index');
    Route::get('/anggota/{id}', [MemberController::class, 'show'])->name('anggota.show');
    Route::post('/anggota/{id}/toggle', [MemberController::class, 'toggleStatus'])->name('anggota.toggle');
    Route::post('/anggota/{id}/login', [MemberController::class, 'updateLogin'])->name('anggota.login.update');

    // Transactions (Laporan)
    Route::get('/laporan', [TransactionController::class, 'index'])->name('laporan.index');
    Route::get('/transaksi/create', [TransactionController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transaksi.store');
    
    // Edit & Delete Transactions
    Route::get('/transaksi/{id}/edit', [TransactionController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi/{id}', [TransactionController::class, 'update'])->name('transaksi.update');
    Route::delete('/transaksi/{id}', [TransactionController::class, 'destroy'])->name('transaksi.destroy');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Settings
    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('/setting', [SettingController::class, 'update'])->name('setting.update');

});