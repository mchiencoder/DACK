<?php
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Sửa lại nhóm Route Admin đã có trong file web.php

require __DIR__ . '/auth.php';
// Route gốc của Admin (Thay thế đoạn code redirect cũ bằng code này)
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware(['auth', \App\Http\Middleware\CheckAdminRole::class])->name('admin.dashboard');
Route::middleware(['auth', \App\Http\Middleware\CheckAdminRole::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    });
// Giỏ hàng (Không cần đăng nhập vẫn thêm được)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
// Bắt buộc đăng nhập mới được Thanh toán và xem Lịch sử
Route::middleware('auth')->group(function () {
    // Trang hiển thị thông tin (Profile)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Trang cài đặt, đổi mật khẩu (Settings)
    Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
