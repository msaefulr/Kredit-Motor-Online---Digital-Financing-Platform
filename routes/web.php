<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\JenisMotorController;
use App\Http\Controllers\Admin\MotorController;
use App\Http\Controllers\Admin\JenisCicilanController;
use App\Http\Controllers\Admin\AsuransiController;
use App\Http\Controllers\Admin\MetodeBayarController;
use App\Http\Controllers\Admin\PengajuanKreditAdminController;
use App\Http\Controllers\Admin\AngsuranAdminController;
use App\Http\Controllers\Admin\KreditAdminController;

use App\Http\Controllers\Pelanggan\PengajuanKreditController;
use App\Http\Controllers\Pelanggan\KreditController;
use App\Http\Controllers\Pelanggan\AngsuranBayarController;
use App\Http\Controllers\Pelanggan\InvoiceController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Breeze profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===============================
// PELANGGAN
// ===============================
Route::middleware(['auth', 'role:pelanggan'])->group(function () {

    // Ajukan Kredit
    Route::get('/pengajuan-kredit', [PengajuanKreditController::class, 'create'])->name('pengajuan-kredit.create');
    Route::post('/pengajuan-kredit', [PengajuanKreditController::class, 'store'])->name('pengajuan-kredit.store');
    Route::get('/pengajuan-kredit/sukses/{pengajuanKredit}', [PengajuanKreditController::class, 'success'])->name('pengajuan-kredit.success');

    // Kredit & Angsuran (Pembayaran)
    Route::get('/kredit', [KreditController::class, 'index'])->name('pelanggan.kredit.index');
    Route::get('/kredit/{kredit}', [KreditController::class, 'show'])->name('pelanggan.kredit.show');

    // Upload bukti bayar angsuran
    Route::post('/angsuran/{angsuran}/bayar', [AngsuranBayarController::class, 'store'])->name('pelanggan.angsuran.bayar');

    // Invoice
    Route::get('/angsuran/{angsuran}/invoice', [InvoiceController::class, 'generate'])
        ->name('pelanggan.angsuran.invoice');
});

// ===============================
// MASTER ADMIN
// ===============================
Route::middleware(['auth', 'role:master_admin'])->prefix('admin')->name('admin.')->group(function () {

    // User management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');

    // Master data
    Route::resource('jenis-motor', JenisMotorController::class);
    Route::resource('motor', MotorController::class);
    Route::resource('jenis-cicilan', JenisCicilanController::class);
    Route::resource('asuransi', AsuransiController::class);
    Route::resource('metode-bayar', MetodeBayarController::class);

    // Metode bayar kredit
    Route::put('/kredit/{kredit}/metode-bayar', [KreditAdminController::class, 'updateMetodeBayar'])
        ->name('kredit.update-metode-bayar');

    // Admin Pengajuan Kredit
    Route::get('/pengajuan-kredit', [PengajuanKreditAdminController::class, 'index'])->name('pengajuan-kredit.index');
    Route::get('/pengajuan-kredit/{pengajuanKredit}', [PengajuanKreditAdminController::class, 'show'])->name('pengajuan-kredit.show');
    Route::put('/pengajuan-kredit/{pengajuanKredit}/status', [PengajuanKreditAdminController::class, 'updateStatus'])
        ->name('pengajuan-kredit.update-status');

    // Admin Angsuran (approve/tolak)
    Route::get('/angsuran', [AngsuranAdminController::class, 'index'])->name('angsuran.index');
    Route::get('/angsuran/{angsuran}', [AngsuranAdminController::class, 'show'])->name('angsuran.show');
    Route::put('/angsuran/{angsuran}/approve', [AngsuranAdminController::class, 'approve'])->name('angsuran.approve');
    Route::put('/angsuran/{angsuran}/reject', [AngsuranAdminController::class, 'reject'])->name('angsuran.reject');
});

// ===============================
// MARKETING
// ===============================
Route::middleware(['auth', 'role:marketing'])->prefix('marketing')->name('marketing.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Marketing\MarketingDashboardController::class, 'index'])->name('dashboard');

    // Pengajuan Kredit
    Route::get('/pengajuan', [\App\Http\Controllers\Marketing\MarketingPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuanKredit}', [\App\Http\Controllers\Marketing\MarketingPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::put('/pengajuan/{pengajuanKredit}/status', [\App\Http\Controllers\Marketing\MarketingPengajuanController::class, 'updateStatus'])->name('pengajuan.update-status');

    // Monitoring Angsuran
    Route::get('/angsuran', [\App\Http\Controllers\Marketing\MarketingAngsuranController::class, 'monitoring'])->name('angsuran.monitoring');
});

// ===============================
// CEO
// ===============================
Route::middleware(['auth', 'role:ceo'])->prefix('ceo')->name('ceo.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\CEO\CEODashboardController::class, 'index'])->name('dashboard');
    Route::get('/report', [\App\Http\Controllers\CEO\CEODashboardController::class, 'report'])->name('report');
});

require __DIR__ . '/auth.php';