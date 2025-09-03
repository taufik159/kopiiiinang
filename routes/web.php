<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Import semua Controller yang akan digunakan
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\KasirController;
use App\Http\Controllers\Admin\TransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda mendaftarkan semua rute untuk aplikasi Anda.
|
*/

// == RUTE UNTUK PENGGUNA (FRONTEND) ==
Route::get('/', [PageController::class, 'index'])->name('home');
Route::post('/order', [PageController::class, 'placeOrder'])->name('order.place');
Route::get('/struk/{order:order_number}', [PageController::class, 'showStruk'])->name('order.struk');

// == RUTE UNTUK AUTENTIKASI ADMIN ==
// Perintah ini secara otomatis membuat rute untuk login, logout, dll.
Auth::routes([
    'register' => false, // Menonaktifkan rute registrasi publik
    'reset' => false, // Menonaktifkan rute lupa password
    'verify' => false, // Menonaktifkan rute verifikasi email
]);


// == GRUP RUTE UNTUK PANEL ADMIN ==
// Semua rute di dalam grup ini akan memiliki awalan /admin,
// nama dengan awalan admin., dan dilindungi oleh middleware auth.
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // -- Dashboard --
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // -- Kasir --
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/order', [KasirController::class, 'placeOrder'])->name('kasir.order');

    // -- Pesanan Masuk --
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    
    // -- Manajemen Menu Kopi --
    // Route::resource secara otomatis membuat rute untuk index, create, store, edit, update, destroy
    Route::resource('menu', MenuItemController::class);

    // -- Laporan Transaksi Penjualan --
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    

});
