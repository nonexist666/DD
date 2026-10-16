<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ADMIN ROUTES
use App\Http\Controllers\Admin\AdminController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard & Users
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::post('/users/{user}/tambah-kuota', [AdminController::class, 'tambahKuotasi'])->name('users.topup');

    // Templates
    Route::get('/templates', [AdminController::class, 'templatesIndex'])->name('templates.index');
    Route::post('/templates', [AdminController::class, 'storeTemplate'])->name('templates.store');

    // Settings
    Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('settings.index');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // Logs Aktivitas
    Route::get('/logs', [AdminController::class, 'logsIndex'])->name('logs.index');
});

// CUSTOMER ROUTES
// CUSTOMER ROUTES
// use App\Http\Controllers\Customer\InvitationController; // Ubah namespace ke InvitationController
use App\Http\Controllers\Customer\GuestInteractionController;
use App\Http\Controllers\Customer\InvitationController;

// Halaman Publik Undangan dengan Nama Tamu / Token
Route::get('/invitation/{slug}', [InvitationController::class, 'showPublicInvitation'])->name('invitation.public');
Route::get('/invitation/{slug}/{token}', [InvitationController::class, 'accessByGuestToken'])->name('invitation.guest');

// Kirim RSVP & Ucapan Publik
Route::post('/invitation/{slug}/interaction', [GuestInteractionController::class, 'storeRsvpAndWish'])->name('invitation.interaction');

// ===============================================================================
// SEMENTARA

// use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\GuestController;
use App\Http\Controllers\Customer\PaymentController;

// Route Test FE (Gunakan Route::get)
Route::get('/test-backend', function () {
    return view('test.index');
})->name('test.backend');

// Route Auth
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Customer (Dilindungi middleware auth)
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [InvitationController::class, 'dashboard'])->name('dashboard');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
    Route::get('/request-quota', [InvitationController::class, 'requestQuota'])->name('request.quota');

    // Payment Gateway / Pembelian Kuota Otomatis
    Route::post('/payment/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::get('/payment/{transaction}/simulate', [PaymentController::class, 'simulateSuccess'])->name('payment.simulate');

    // Manajemen Tamu & Import/Export
    Route::post('/invitations/{invitation}/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::post('/invitations/{invitation}/guests/import', [GuestController::class, 'importCsv'])->name('guests.import');
    Route::get('/invitations/{invitation}/guests/export-rsvp', [GuestController::class, 'exportRsvp'])->name('guests.export.rsvp');
    Route::get('/invitations/{invitation}/guests/export-wishes', [GuestController::class, 'exportWishes'])->name('guests.export.wishes');
    Route::delete('/invitations/{invitation}/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
    Route::patch('/invitations/{invitation}/guests/{guest}/mark-sent', [GuestController::class, 'markAsSent'])->name('guests.mark.sent');
});

// Webhook / Notification dari Midtrans (Public endpoint)
Route::post('/payment/notification', [PaymentController::class, 'notification'])->name('payment.notification');

// use App\Http\Controllers\admin\AdminController;

// // Route Admin (Dilindungi middleware auth & role admin jika ada, atau cukup auth untuk testing)
// Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
//     Route::post('/user/{id}/tambah-kuota', [AdminController::class, 'tambahKuotasi'])->name('kuota.tambah');
// });
