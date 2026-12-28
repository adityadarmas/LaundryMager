<?php

use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\LaundrySettingController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Branch\OrderController as BranchOrderController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Courier\OrderController as CourierOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\OrderReceiptController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\Owner\EmployeeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('home');
Route::get('/lacak', OrderTrackingController::class)->name('orders.track');
Route::post('/kontak', [ContactMessageController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Nota thermal / WhatsApp (akses diperiksa di controller)
    Route::get('/orders/{order}/receipt', OrderReceiptController::class)->name('orders.receipt');
});

// Panel Owner: Manajemen Karyawan
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show']);
    });

// Pengaturan Tarif, Promo & Pesan Masuk (Owner & Admin Cabang)
Route::middleware(['auth', 'role:owner,admin_cabang'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('settings', [LaundrySettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [LaundrySettingController::class, 'update'])->name('settings.update');

        Route::resource('promotions', PromotionController::class)->except(['show']);

        Route::get('messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}/read', [AdminContactMessageController::class, 'markRead'])->name('messages.read');
        Route::delete('messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');
    });

// Pesanan Cabang (Admin Cabang & Owner)
Route::middleware(['auth', 'role:owner,admin_cabang'])
    ->prefix('branch')
    ->name('branch.')
    ->group(function () {
        Route::get('orders', [BranchOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/create', [BranchOrderController::class, 'create'])->name('orders.create');
        Route::post('orders', [BranchOrderController::class, 'store'])->name('orders.store');
        Route::get('orders/{order}', [BranchOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/assign-courier', [BranchOrderController::class, 'assignCourier'])->name('orders.assign');
        Route::patch('orders/{order}/mark-ready', [BranchOrderController::class, 'markReady'])->name('orders.ready');
        Route::patch('orders/{order}/dispatch', [BranchOrderController::class, 'dispatchDelivery'])->name('orders.dispatch');
        Route::patch('orders/{order}/cancel', [BranchOrderController::class, 'cancel'])->name('orders.cancel');
    });

// Panel Kurir: Notifikasi, Terima, Ukur Ulang & Selesaikan Pesanan
Route::middleware(['auth', 'role:kurir'])
    ->prefix('courier')
    ->name('courier.')
    ->group(function () {
        Route::get('orders', [CourierOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [CourierOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/accept', [CourierOrderController::class, 'accept'])->name('orders.accept');
        Route::post('orders/{order}/remeasure', [CourierOrderController::class, 'remeasure'])->name('orders.remeasure');
        Route::post('orders/{order}/complete', [CourierOrderController::class, 'complete'])->name('orders.complete');
        Route::patch('notifications/{notification}/read', [CourierOrderController::class, 'markNotificationRead'])->name('notifications.read');
        Route::post('notifications/read-all', [CourierOrderController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    });

require __DIR__.'/auth.php';
