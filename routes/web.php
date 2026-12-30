<?php

use App\Http\Controllers\Admin\CollectionController as AdminCollectionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ReservationManagementController as AdminReservationController;
use App\Http\Controllers\Admin\UserManagementController as AdminUserController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CollectionController::class, 'home'])->name('beranda');

Route::get('/tentang', fn() => view('tentang.index'))->name('tentang.index');

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/koleksi', [CollectionController::class, 'index'])->name('koleksi.index');
Route::get('/koleksi/{collection}', [CollectionController::class, 'show'])->name('koleksi.show');

Route::get('/reservasi', fn() => view('reservasi.index'))->name('reservasi.index');
Route::get('/reservasi/kunjungan', [ReservationController::class, 'kunjungan'])->name('reservasi.kunjungan');
Route::post('/reservasi/kunjungan', [ReservationController::class, 'storeKunjungan'])->name('reservasi.kunjungan.store');

Route::get('/reservasi/ruang-rapat', [ReservationController::class, 'ruang'])->name('reservasi.ruang');
Route::post('/reservasi/ruang-rapat', [ReservationController::class, 'storeRuang'])->name('reservasi.ruang.store');
Route::get('/api/room-availability', [ReservationController::class, 'checkAvailability'])->name('reservasi.availability');

Route::get('/reservasi/konfirmasi/{token}', [ReservationController::class, 'confirm'])->name('reservasi.confirm');

Route::post('/telegram/webhook/{secret}', TelegramWebhookController::class)->name('telegram.webhook');

Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.store');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/pengaturan', [AdminPengaturanController::class, 'index'])->name('admin.pengaturan.index');
    Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

    Route::get('/admin/koleksi', [AdminCollectionController::class, 'index'])->name('admin.koleksi.index');
    Route::get('/admin/koleksi/create', [AdminCollectionController::class, 'create'])->name('admin.koleksi.create');
    Route::post('/admin/koleksi', [AdminCollectionController::class, 'store'])->name('admin.koleksi.store');
    Route::get('/admin/koleksi/{collection}/edit', [AdminCollectionController::class, 'edit'])->name('admin.koleksi.edit');
    Route::put('/admin/koleksi/{collection}', [AdminCollectionController::class, 'update'])->name('admin.koleksi.update');
    Route::delete('/admin/koleksi/{collection}', [AdminCollectionController::class, 'destroy'])->name('admin.koleksi.destroy');

    Route::get('/admin/reservasi', [AdminReservationController::class, 'index'])->name('admin.reservasi.index');
    Route::get('/admin/reservasi/{type}/{reservation}', [AdminReservationController::class, 'show'])->name('admin.reservasi.show');
    Route::post('/admin/reservasi/{type}/{reservation}/approve', [AdminReservationController::class, 'approve'])->name('admin.reservasi.approve');
    Route::post('/admin/reservasi/{type}/{reservation}/reject', [AdminReservationController::class, 'reject'])->name('admin.reservasi.reject');

    Route::get('/admin/notifikasi', [AdminNotificationController::class, 'index'])->name('admin.notifikasi.index');
    Route::get('/admin/notifikasi/latest', [AdminNotificationController::class, 'latest'])->name('admin.notifikasi.latest');
    Route::post('/admin/notifikasi/read-all', [AdminNotificationController::class, 'markAllRead'])->name('admin.notifikasi.read_all');
    Route::post('/admin/notifikasi/{notification}/read', [AdminNotificationController::class, 'markRead'])->name('admin.notifikasi.read');

    Route::middleware('super_admin')->group(function () {
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });
});
