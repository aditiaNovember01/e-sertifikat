<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Admin;

// ── Auth ──────────────────────────────────────────────────
Route::get('/login',                [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',               [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register',             [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',            [AuthController::class, 'register'])->name('register.attempt');
Route::get('/register/verify-otp',  [AuthController::class, 'showOtpForm'])->name('register.otp');
Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])->name('register.otp.verify');
Route::post('/register/resend-otp', [AuthController::class, 'resendOtp'])->name('register.otp.resend');
Route::post('/logout',              [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/google',          [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// ── Customer ──────────────────────────────────────────────
Route::middleware(['auth', 'role:customer'])->prefix('dashboard')->name('customer.')->group(function () {

    // Dashboard
    Route::get('/', [Customer\DashboardController::class, 'index'])->name('dashboard');

    // Generate
    Route::get('/generate',           [Customer\GenerateController::class, 'single'])->name('sertifikat');
    Route::get('/generate/preview',   [Customer\GenerateController::class, 'preview'])->name('sertifikat.preview');
    Route::get('/generate/download',  [Customer\GenerateController::class, 'download'])->name('sertifikat.download');
    Route::get('/generate/bulk',      [Customer\GenerateController::class, 'bulk'])->name('bulk');
    Route::post('/generate/bulk',     [Customer\GenerateController::class, 'bulkProcess'])->name('bulk.generate');
    Route::get('/generate/bulk/{job}/zip', [Customer\GenerateController::class, 'downloadZip'])->name('bulk.download');

    // Template
    Route::get('/templates',              [Customer\TemplateController::class, 'index'])->name('templates');
    Route::get('/templates/create',       [Customer\TemplateController::class, 'create'])->name('template.create');
    Route::post('/templates',             [Customer\TemplateController::class, 'store'])->name('template.store');
    Route::get('/templates/{template}/edit',   [Customer\TemplateController::class, 'edit'])->name('template.edit');
    Route::get('/templates/{template}/bg',     [Customer\TemplateController::class, 'serveBackground'])->name('template.preview-bg');
    Route::put('/templates/{template}',        [Customer\TemplateController::class, 'update'])->name('template.update');
    Route::post('/templates/{template}/bg',    [Customer\TemplateController::class, 'updateBackground'])->name('template.update-bg');
    Route::delete('/templates/{template}',     [Customer\TemplateController::class, 'destroy'])->name('template.destroy');
    Route::post('/templates/{template}/clone', [Customer\TemplateController::class, 'clone'])->name('template.clone');

    // Riwayat
    Route::get('/riwayat',                   [Customer\RiwayatController::class, 'index'])->name('riwayat');
    Route::get('/riwayat/{job}/download',    [Customer\RiwayatController::class, 'downloadZip'])->name('riwayat.download');

    // Langganan
    Route::get('/langganan',                        [Customer\LanggananController::class, 'index'])->name('langganan');
    Route::post('/langganan/order',                 [Customer\LanggananController::class, 'storeOrder'])->name('langganan.order');
    Route::post('/langganan/order/{order}/cancel',  [Customer\LanggananController::class, 'cancelOrder'])->name('langganan.cancel');
    Route::get('/langganan/order/{order}/proof',    [Customer\LanggananController::class, 'serveProof'])->name('langganan.proof');
});

// ── Admin ─────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Pelanggan
    Route::get('/pelanggan',                        [Admin\PelangganController::class, 'index'])->name('pelanggan');
    Route::get('/pelanggan/{user}',                 [Admin\PelangganController::class, 'show'])->name('pelanggan.show');
    Route::post('/pelanggan/{user}/toggle',         [Admin\PelangganController::class, 'toggle'])->name('pelanggan.toggle');
    Route::post('/pelanggan/{user}/subscription',   [Admin\PelangganController::class, 'activateSubscription'])->name('pelanggan.subscription');

    // Paket langganan
    Route::get('/paket',              [Admin\PaketController::class, 'index'])->name('paket');
    Route::post('/paket',             [Admin\PaketController::class, 'store'])->name('paket.store');
    Route::put('/paket/{plan}',       [Admin\PaketController::class, 'update'])->name('paket.update');
    Route::delete('/paket/{plan}',    [Admin\PaketController::class, 'destroy'])->name('paket.destroy');

    // Verifikasi pembayaran
    Route::get('/pembayaran',                  [Admin\PembayaranController::class, 'index'])->name('pembayaran');
    Route::post('/pembayaran/{order}/approve', [Admin\PembayaranController::class, 'approve'])->name('pembayaran.approve');
    Route::post('/pembayaran/{order}/reject',  [Admin\PembayaranController::class, 'reject'])->name('pembayaran.reject');
    Route::get('/pembayaran/{order}/proof',    [Admin\PembayaranController::class, 'serveProof'])->name('pembayaran.proof');

    // Template publik
    Route::get('/template-publik',                   [Admin\TemplatePubController::class, 'index'])->name('template-publik');
    Route::post('/template-publik',                  [Admin\TemplatePubController::class, 'store'])->name('template-publik.store');
    Route::get('/template-publik/{template}/preview',[Admin\TemplatePubController::class, 'serveBackground'])->name('template-publik.preview');
    Route::get('/template-publik/{template}/edit',   [Admin\TemplatePubController::class, 'edit'])->name('template-publik.edit');
    Route::put('/template-publik/{template}',        [Admin\TemplatePubController::class, 'update'])->name('template-publik.update');
    Route::post('/template-publik/{template}/bg',    [Admin\TemplatePubController::class, 'updateBackground'])->name('template-publik.update-bg');
    Route::delete('/template-publik/{template}',     [Admin\TemplatePubController::class, 'destroy'])->name('template-publik.destroy');

    // Statistik
    Route::get('/statistik', [Admin\StatistikController::class, 'index'])->name('statistik');
});

// ── Landing Page ──────────────────────────────────────────
Route::get('/', function () {
    $plans = \App\Models\SubscriptionPlan::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $publicTemplatesCount = \App\Models\Template::where('is_public', true)->count();

    return view('landing', compact('plans', 'publicTemplatesCount'));
})->name('landing');
