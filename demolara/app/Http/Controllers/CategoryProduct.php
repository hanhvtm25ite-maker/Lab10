<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryProduct extends Controller
{
    // Hiển thị form thêm danh mục
    public function add_category_product()
    {
        return view('admin.add_category_product');
    }

    // Liệt kê danh mục sản phẩm
    public function all_category_product()
    {
        $all_category_product = DB::table('tbl_category_product')->get();

        return view('admin.all_category_product')
            ->with('all_category_product', $all_category_product);
    }

    // Lưu danh mục sản phẩm
    public function save_category_product(Request $request)
    {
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

    // Kích hoạt danh mục
    public function active_category_product($category_id)
    {
        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update(['category_status' => 1]);

        return redirect('/all-category-product');
    }

    // Ẩn danh mục
    public function unactive_category_product($category_id)
    {
        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update(['category_status' => 0]);

        return redirect('/all-category-product');
    }

    // Xóa danh mục
    public function delete_category_product($category_id)
    {
        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->delete();

        return redirect('/all-category-product');
    }
}
