
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MyController;

Route::get('/', function () {
    return view('layout');
});

Route::get('/homenhe', 'App\Http\Controllers\HomeController@index');
Route::get('/tintuc', 'App\Http\Controllers\HomeController@hamtin');

Route::get('/trangchu', function () {
    return view('welcome');
});

Route::get('/gioithieu', function () {
    return view('about');
});

Route::get('/about', 'App\Http\Controllers\NewsController@index');

Route::get('/trangsanpham', 'App\Http\Controllers\ProductController@hamsp');

Route::get('/news', [App\Http\Controllers\NewsController::class, 'index']);

Route::get('/kiemthu', 'App\Http\Controllers\AdminController@index1');


// PHẦN QUẢN TRỊ ADMIN

// Hiển thị trang đăng nhập
Route::get('/admin', [AdminController::class, 'index']);

// Xử lý đăng nhập
Route::post('/admin-dashboard', [AdminController::class, 'dashboard']);

// Hiển thị Dashboard
Route::get('/dashboard', [AdminController::class, 'show_dashboard']);

// Đăng xuất
Route::get('/logout', [AdminController::class, 'logout']);

// ===================== DANH MỤC SẢN PHẨM =====================
use App\Http\Controllers\CategoryProduct;

Route::get('/add-category-product', [CategoryProduct::class, 'add_category_product']);
Route::get('/all-category-product', [CategoryProduct::class, 'all_category_product']);
Route::post('/save-category-product', [CategoryProduct::class, 'save_category_product']);
Route::get('/unactive-category-product/{category_id}', [CategoryProduct::class, 'unactive_category_product']);
Route::get('/active-category-product/{category_id}', [CategoryProduct::class, 'active_category_product']);
Route::get('/delete-category-product/{category_id}', [CategoryProduct::class, 'delete_category_product']);
// ===================== BAI 5 - CONTROLLER =====================
Route::get('/test', [MyController::class, 'index']);