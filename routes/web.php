<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampaignManagementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationTransactionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Front\CampaignController;
use App\Http\Controllers\Front\DonationController;
use App\Http\Controllers\Front\DonorProfileController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE AUTENTIKASI PINTAR (SINGLE LOGIN & REGISTER DONATUR)
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// RUTE DASHBOARD DONATUR (TERPROTEKSI AUTH)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/donatur/riwayat', [DonorProfileController::class, 'index'])->name('donor.dashboard');
});

// ==========================================
// RUTE FRONTEND PUBLIK DONASI
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/program/{slug}', [CampaignController::class, 'show'])->name('campaign.show');
Route::get('/program/{slug}/donasi', [CampaignController::class, 'donate'])->name('campaign.donate');

// Alur Donasi, Status & Kuitansi
Route::get('/donasi/status/{invoice}', [DonationController::class, 'status'])->name('donation.status');
Route::post('/donasi/status/{invoice}/bukti', [DonationController::class, 'uploadProof'])->name('donation.proof.upload');
Route::get('/donasi/kuitansi/{invoice}/unduh', [DonationController::class, 'receiptDownload'])->name('donation.receipt.download');

// Sandbox Testing Endpoint
Route::post('/donasi/simulasi/{invoice}/paid', [DonationController::class, 'simulatePaid'])->name('donation.simulate.paid');

// ==========================================
// RUTE PANEL PENGURUS / ADMIN
// ==========================================
// Autentikasi Pengurus (Alias ke sistem login pintar)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('/register', [AuthController::class, 'register'])->name('admin.register.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Area Terproteksi Pengurus (Wajib Login & Khusus Akun Pengurus/Admin)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Kelola Program Kampanye
        Route::get('/campaigns', [CampaignManagementController::class, 'index'])->name('admin.campaigns.index');
        Route::get('/campaigns/create', [CampaignManagementController::class, 'create'])->name('admin.campaigns.create');
        Route::post('/campaigns', [CampaignManagementController::class, 'store'])->name('admin.campaigns.store');
        Route::get('/campaigns/{id}/edit', [CampaignManagementController::class, 'edit'])->name('admin.campaigns.edit');
        Route::put('/campaigns/{id}', [CampaignManagementController::class, 'update'])->name('admin.campaigns.update');
        Route::delete('/campaigns/{id}', [CampaignManagementController::class, 'destroy'])->name('admin.campaigns.destroy');

        // Kelola Kategori Program
        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

        // Kelola Banner Slider Beranda
        Route::get('/sliders', [SliderController::class, 'index'])->name('admin.sliders.index');
        Route::post('/sliders', [SliderController::class, 'store'])->name('admin.sliders.store');
        Route::put('/sliders/{id}', [SliderController::class, 'update'])->name('admin.sliders.update');
        Route::delete('/sliders/{id}', [SliderController::class, 'destroy'])->name('admin.sliders.destroy');

        // Kelola Transaksi Donasi
        Route::get('/donations', [DonationTransactionController::class, 'index'])->name('admin.donations.index');
        Route::get('/donations/export', [DonationTransactionController::class, 'exportCsv'])->name('admin.donations.export');
        Route::get('/donations/{id}', [DonationTransactionController::class, 'show'])->name('admin.donations.show');
        Route::put('/donations/{id}', [DonationTransactionController::class, 'update'])->name('admin.donations.update');
        Route::post('/donations/{id}/mark-paid', [DonationTransactionController::class, 'markAsPaid'])->name('admin.donations.mark-paid');
        Route::post('/donations/{id}/resend-receipt', [DonationTransactionController::class, 'resendReceipt'])->name('admin.donations.resend-receipt');

        // Pengaturan Sistem & Gateway
        Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
        Route::post('/settings/test-email', [SettingController::class, 'testEmail'])->name('admin.settings.test-email');
    });
});
