<?php

use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;

// 1. HALAMAN WELCOME
Route::get('/', function () {
    return view('welcome');
}); 

// 2. RUTE UNTUK USER (DASHBOARD, KERANJANG, PROFIL, PEMBAYARAN)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Utama User
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        $products = Product::all();
        return view('dashboard', compact('products'));
    })->name('dashboard');

    // Fitur Produk & Keranjang User
    Route::get('/produk/{id}', [AdminProductController::class, 'show'])->name('produk.show');
    Route::post('/produk/{productId}/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    // --- BAGIAN PEMBAYARAN USER ---
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    // Rute ini harus di sini agar USER bisa melihat QRIS
    Route::get('/payment/instruction/{method}', [CartController::class, 'paymentInstruction'])->name('payment.instruction');

    // Fitur Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur About
    Route::get('/about', function () { return view('about'); })->name('about');
});

// 3. RUTE KHUSUS ADMIN (KELOLA PRODUK, MEMBER, LAPORAN)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Kelola Produk (CRUD)
    Route::resource('produk', AdminProductController::class)->except(['show']);

    // Lihat Member (User Management)
    Route::get('/users', [AdminProductController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminProductController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users/store', [AdminProductController::class, 'storeUser'])->name('admin.users.store');
    Route::delete('/users/{id}', [AdminProductController::class, 'destroyUser'])->name('admin.users.destroy');

    // Laporan Penjualan
    Route::get('/laporan', [AdminProductController::class, 'report'])->name('admin.laporan');
});

// 4. RUTE AUTH (Login/Register)
require __DIR__.'/auth.php';
