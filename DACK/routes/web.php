<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'process'])
        ->name('checkout.process');

});
// ROUTE CHO KHÁCH HÀNG (STT 5)
Route::get('/', [HomeController::class, 'index'])->name('home');

// ROUTE CHO ADMIN QUẢN LÝ (STT 2)
// (Thành viên 2 sẽ thêm Middleware kiểm tra Admin vào nhóm này sau)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
});
// // Route tạm thời để chặn lỗi "Route [login] not defined"
// Route::get('/login', function () {
//     return 'Đây là trang đăng nhập (Thành viên 2 chưa làm xong).';
// })->name('login');
