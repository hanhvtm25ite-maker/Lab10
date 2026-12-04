<?php
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MyController;
use App\Http\Controllers\CategoryProduct;
use App\Http\Controllers\BrandProduct;
use App\Http\Controllers\PostController;

Route::get('/', [HomeController::class, 'index']);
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

// ===================== PHẦN QUẢN TRỊ ADMIN =====================

// Hiển thị trang đăng nhập
Route::get('/admin', [AdminController::class, 'index']);

// Xử lý đăng nhập
Route::post('/admin-dashboard', [AdminController::class, 'dashboard']);

// Hiển thị Dashboard
Route::get('/dashboard', [AdminController::class, 'show_dashboard']);

// Đăng xuất
Route::get('/logout', [AdminController::class, 'logout']);

// ===================== DANH MỤC SẢN PHẨM =====================

Route::get('/add-category-product', [CategoryProduct::class, 'add_category_product']);
Route::get('/all-category-product', [CategoryProduct::class, 'all_category_product']);
Route::post('/save-category-product', [CategoryProduct::class, 'save_category_product']);
Route::get('/unactive-category-product/{category_id}', [CategoryProduct::class, 'unactive_category_product']);
Route::get('/active-category-product/{category_id}', [CategoryProduct::class, 'active_category_product']);
Route::get('/delete-category-product/{category_id}', [CategoryProduct::class, 'delete_category_product']);
// Sửa và cập nhật danh mục sản phẩm
Route::get('/edit-category-product/{category_id}', [CategoryProduct::class, 'edit_category_product']);
Route::post('/update-category-product/{category_id}', [CategoryProduct::class, 'update_category_product']);

// ===================== THƯƠNG HIỆU SẢN PHẨM =====================

Route::get('/add-brand-product', [BrandProduct::class, 'add_brand_product']);
Route::get('/all-brand-product', [BrandProduct::class, 'all_brand_product']);
Route::post('/save-brand-product', [BrandProduct::class, 'save_brand_product']);
Route::get('/unactive-brand-product/{brand_product_id}', [BrandProduct::class, 'unactive_brand_product']);
Route::get('/active-brand-product/{brand_product_id}', [BrandProduct::class, 'active_brand_product']);

// Sửa và xóa thương hiệu (bài 7)
Route::get('/edit-brand-product/{brand_product_id}', [BrandProduct::class, 'edit_brand_product']);
Route::post('/update-brand-product/{brand_product_id}', [BrandProduct::class, 'update_brand_product']);
Route::get('/delete-brand-product/{brand_product_id}', [BrandProduct::class, 'delete_brand_product']);



// ===================== BÀI 5 - CONTROLLER =====================

Route::get('/test', [MyController::class, 'index']);

// ===================== BÀI 8 - VALIDATION FORM =====================

// Hiển thị form
Route::get('/posts/create', [PostController::class, 'create']);

// Xử lý và kiểm tra dữ liệu
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');