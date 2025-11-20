<?php

use App\Http\Controllers\PenjualsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\adminController; // ✅ perbaikan kapitalisasi
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\userController; // ✅ tambahkan agar resource jalan
use App\Http\Controllers\PaymentController;


// ======================= PUBLIC ROUTES (Tidak perlu login) =======================

// Home route
Route::get('/', [OrderController::class, 'index'])->name('home');

// Halaman home statis
Route::view('/home', 'home');

// Product routes - PUBLIC ACCESS
Route::view('/produk', 'produk')->name('produk');
Route::get('/detail-produk/{id}', [PenjualsController::class, 'detailProduk'])->name('detailproduk');

// Detail produk dengan slug - PUBLIC ACCESS
Route::get('/detailproduk/{slug}', function ($slug) {
    return view('detailproduk', compact('slug'));
})->name('detailproduk.detail');

// Detail profil dengan slug - PUBLIC ACCESS
Route::get('/detailprofil/{slug}', function ($slug) {
    return view('detailprofil', compact('slug'));
})->name('detailprofil.detail');

// Halaman toko (detail) dengan slug - PUBLIC ACCESS
Route::get('/toko/{slug}', function ($slug) {
    return view('detailproduk', compact('slug'));
})->name('toko.detail');

// User profile - PUBLIC ACCESS
Route::view('/profil', 'profil')->name('profil');

// Halaman tambahan - PUBLIC ACCESS
Route::view('/welcome', 'welcome')->name('welcome');
Route::view('/header', 'header')->name('header');
Route::view('/app', 'app')->name('app');

// Static pages - PUBLIC ACCESS
Route::get('/syarat-ketentuan', function () {
    return view('syarat-ketentuan');
})->name('syarat-ketentuan');

Route::get('/kebijakan-privasi', function () {
    return view('kebijakan-privasi');
})->name('kebijakan-privasi');

Route::get('/pelajari-lebih-lanjut', function () {
    return view('pelajari-lebih-lanjut');
})->name('pelajari-lebih-lanjut');


// ======================= AUTHENTICATION ROUTES =======================

// User Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Authentication (Tanpa middleware)
Route::get('/loginadmin', [AuthController::class, 'showLoginAdmin'])->name('loginadmin');
Route::post('/loginadmin', [AuthController::class, 'loginAdmin'])->name('loginadmin.submit');
Route::post('/logoutadmin', [AuthController::class, 'logoutAdmin'])->name('logoutadmin');

// Login dengan Google dan Facebook
Route::get('login/{provider}', [AuthController::class, 'redirectToProvider']);
Route::get('login/{provider}/callback', [AuthController::class, 'handleProviderCallback']);

// Suspended page (tanpa auth, untuk menampilkan status suspended)
Route::get('/suspended', [AuthController::class, 'showSuspendedPage'])->name('user.suspended');

// ======================= ADMIN ROUTES =======================

// Admin routes dengan middleware auth.admin dan admin.session
Route::prefix('admin')->middleware(['auth.admin', 'admin.session'])->group(function() {
    // Dashboard utama admin
    Route::get('/', [adminController::class, 'dashboard'])->name('admin.dashboard');
    
    Route::get('/dashboard', [adminController::class, 'dashboard'])->name('admin.dashboard.main');
    Route::get('/daftar-penjuals', [adminController::class, 'daftarPenjuals'])->name('admin.daftarpenjuals');
    Route::get('/profil', [adminController::class, 'profil'])->name('admin.profil');
    Route::get('/laporankeuangan', [adminController::class, 'laporankeuangan'])->name('laporan.keuangan');
    Route::get('/withdraw', [adminController::class, 'withdraw'])->name('withdraw');
    Route::get('/withdrawal-management', [adminController::class, 'withdrawalManagement'])->name('admin.withdrawal-management');
    Route::post('/withdrawal/{id}/approve', [adminController::class, 'approveWithdrawal'])->name('admin.withdrawal.approve');
    Route::post('/withdrawal/{id}/reject', [adminController::class, 'rejectWithdrawal'])->name('admin.withdrawal.reject');
    Route::get('/allproduct', [adminController::class, 'allproduct'])->name('allproduct');

    


    // Melihat daftar pesanan
    Route::get('orders', [OrderController::class, 'index'])->name('admin.orders.index');

    // Melihat detail pesanan
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('admin.orders.show');
    
    // Riwayat aktivitas (semua penjual)
    Route::get('/riwayat-aktivitas', [adminController::class, 'riwayatAktivitas'])->name('admin.riwayat-aktivitas');

     // Seller detail route
    Route::get('/admin/penjual/{id}', [adminController::class, 'detailPenjual'])->name('admin.penjual.detail');
    
    // Suspend seller
    Route::post('/admin/penjual/{id}/suspend', [adminController::class, 'suspendPenjual'])->name('admin.suspend');
    
    // Unsuspend seller
    Route::post('/admin/penjual/{id}/unsuspend', [adminController::class, 'unsuspendPenjual'])->name('admin.unsuspend');
    
    // Delete seller
    Route::delete('/admin/penjual/{id}', [adminController::class, 'deletePenjual'])->name('admin.delete');
    
    Route::delete('/product/{id}/delete', [adminController::class, 'deleteProduct'])->name('admin.product.delete');

});

// Admin login routes (tanpa middleware karena belum login)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginAdmin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'loginAdmin'])->name('admin.login.submit');
    Route::get('/penjual', [UserController::class, 'index'])->name('daftarpenjual');
    Route::get('/penjual/{id}', [UserController::class, 'show'])->name('detailpenjual');
});

// ======================= USER/PENJUAL ROUTES (Perlu Login) =======================

Route::middleware(['auth', 'check.suspended'])->group(function() {
    // Dashboard dan halaman utama penjual (dengan data dinamis untuk penjual yang login)
    Route::get('/dashboard', 'App\Http\Controllers\DashboardController@index')->name('dashboard');
    Route::get('/my-lynk', [PenjualsController::class, 'mylynk'])->name('my-lynk');
    Route::get('/profil-penjual', [PenjualsController::class, 'profilPenjual'])->name('profil-penjual');
    Route::post('/profil-penjual/update', [PenjualsController::class, 'updateProfilPenjual'])->name('profil-penjual.update');
    Route::view('/block', 'block')->name('block');
    Route::view('/appearance', 'appearance')->name('appearance');
    Route::get('/statistic', [\App\Http\Controllers\StatisticController::class, 'index'])->name('statistic');
    Route::get('/pembayaran', [\App\Http\Controllers\PaymentController::class, 'index'])->name('pembayaran');
    Route::post('/pembayaran/withdraw', [\App\Http\Controllers\PaymentController::class, 'store'])->name('pembayaran.withdraw');
    Route::view('/create-penjual', 'create-penjual')->name('create-penjual');
    
    // AJAX endpoint untuk increment product views
    Route::post('/api/product/{id}/increment-views', [\App\Http\Controllers\StatisticController::class, 'incrementProductViews'])->name('product.increment-views');
    
    // Setting routes
    Route::get('/setting', [SettingController::class, 'index'])->name('setting');
    Route::post('/setting', [SettingController::class, 'update'])->name('setting.update');
    
    // Appearance customization routes
    Route::post('/setting/appearance', [SettingController::class, 'saveAppearance'])->name('setting.appearance.save');
    Route::get('/setting/appearance', [SettingController::class, 'getAppearance'])->name('setting.appearance.get');
    
    // CRUD Produk penjual
    Route::get('/penjuals/create', [PenjualsController::class, 'create'])->name('penjuals.create');
    Route::post('/penjuals/create', [PenjualsController::class, 'store'])->name('penjuals.store');
    Route::put('/penjuals/{id}', [PenjualsController::class, 'update'])->name('penjuals.update');
    Route::delete('/penjuals/{id}', [PenjualsController::class, 'destroy'])->name('penjuals.destroy');
    Route::post('/penjuals/update-url', [PenjualsController::class, 'updateUrl'])->name('penjuals.updateUrl');
    
    // Katalog untuk penjual yang sudah login
    Route::get('/katalog', [PenjualsController::class, 'katalog'])->name('katalog');
    Route::get('/history', [PenjualsController::class, 'history'])->name('history');
    Route::get('/riwayat-aktivitas', [PenjualsController::class, 'riwayatAktivitas'])->name('riwayat-aktivitas');
    
    // API endpoint untuk get detail aktivitas
    Route::get('/api/activity/{id}', [PenjualsController::class, 'getActivityDetail'])->name('api.activity.detail');
    
    // API endpoint untuk get order details
    Route::get('/api/orders/{id}', [OrderController::class, 'getOrderDetails'])->name('api.orders.detail');
});


// ======================= CHECKOUT ROUTES (Bisa diakses tanpa login) =======================

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

// Payment callbacks
Route::get('/payment/success', [CheckoutController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/failed', [CheckoutController::class, 'paymentFailed'])->name('payment.failed'); 
Route::get('/payment/pending', [CheckoutController::class, 'paymentPending'])->name('payment.pending');

// Midtrans webhook
Route::post('/midtrans/notification', [CheckoutController::class, 'handleNotification'])->name('midtrans.notification');

// ======================= TAMBAHAN ROUTE UNTUK MULTI-VENDOR =======================

// Katalog semua produk (untuk guest/admin) - PUBLIC ACCESS
Route::get('/katalog-semua', [PenjualsController::class, 'katalogSemua'])->name('katalog.semua');

// Route untuk katalog penjual tertentu - PUBLIC ACCESS
Route::get('/penjual/{userId}/katalog', [PenjualsController::class, 'katalogPenjual'])->name('katalog.penjual');
Route::get('/store/{username}', [PenjualsController::class, 'katalogByUsername'])->name('katalog.username');

// API Routes untuk AJAX - PUBLIC ACCESS
Route::get('/api/penjuals/{id}', [PenjualsController::class, 'show'])->name('penjuals.show');
Route::post('/api/cart/add', [PenjualsController::class, 'addToCart'])->name('cart.add');
Route::post('/api/wishlist/toggle', [PenjualsController::class, 'toggleWishlist'])->name('wishlist.toggle');


