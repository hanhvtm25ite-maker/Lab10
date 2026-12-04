<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class CategoryProduct extends Controller
{
    // Kiểm tra đăng nhập admin
    public function AuthLogin()
    {
        $admin_id = Session::get('admin_id');

        if ($admin_id) {
            return true;
        } else {
            return false;
        }
    }

    // ================= BÀI 4 =================

    // Hiển thị form thêm danh mục
    public function add_category_product()
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        return view('admin.add_category_product');
    }

    // Liệt kê danh mục sản phẩm
    public function all_category_product()
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        $all_category_product = DB::table('tbl_category_product')->get();

        return view('admin.all_category_product')
            ->with('all_category_product', $all_category_product);
    }

    // Lưu danh mục sản phẩm
    public function save_category_product(Request $request)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        $data = array();

        $data['category_name'] = $request->category_product_name;
        $data['meta_keywords'] = $request->category_product_keywords;
        $data['slug_category_product'] = $request->slug_category_product;
        $data['category_desc'] = $request->category_product_desc;
        $data['category_status'] = $request->category_product_status;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('tbl_category_product')->insert($data);

        return redirect('/add-category-product')
            ->with('message', 'Thêm danh mục sản phẩm thành công!');
    }

    // ================= BÀI 5 =================

    // Kích hoạt danh mục
    public function active_category_product($category_id)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update(['category_status' => 1]);

        return redirect('/all-category-product')
            ->with('message', 'Kích hoạt danh mục sản phẩm thành công');
    }

    // Ẩn danh mục
    public function unactive_category_product($category_id)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update(['category_status' => 0]);

        return redirect('/all-category-product')
            ->with('message', 'Ẩn danh mục sản phẩm, update thành công');
    }

    // Xóa danh mục
    public function delete_category_product($category_id)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->delete();

        return redirect('/all-category-product');
    }

    // ================= BÀI 7 =================

    // Hiển thị form sửa danh mục
    public function edit_category_product($category_id)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        $edit_value = DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->first();

        if (!$edit_value) {
            return redirect('/all-category-product')
                ->with('message', 'Không tìm thấy danh mục!');
        }

        return view('admin.edit_category_product')
            ->with('edit_value', $edit_value);
    }

    // Cập nhật danh mục
    public function update_category_product(Request $request, $category_id)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        $data = array();

        $data['category_name'] = $request->category_product_name;
        $data['meta_keywords'] = $request->category_product_keywords;

        // Nhận Slug từ form
        $data['slug_category_product'] =
            $request->input('slug_category_product')
            ?? $request->input('category_product_slug');

        $data['category_desc'] = $request->category_product_desc;
        $data['category_status'] = $request->category_product_status;
        $data['updated_at'] = now();

        // Kiểm tra Slug
        if (empty($data['slug_category_product'])) {
            return back()->withInput()
                ->with('message', 'Vui lòng nhập Slug danh mục!');
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update($data);

        return redirect('/all-category-product')
            ->with('message', 'Cập nhật danh mục sản phẩm thành công!');
    }
}
