<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Models\Brand;

class BrandProduct extends Controller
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

    // Hiển thị form thêm thương hiệu
    public function add_brand_product()
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        return view('admin.add_brand_product');
    }

    // Liệt kê thương hiệu
    public function all_brand_product()
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        $all_brand_product = Brand::orderBy('brand_id', 'DESC')->get();

        return view('admin.all_brand_product')
            ->with('all_brand_product', $all_brand_product);
    }

    // Lưu thương hiệu
    public function save_brand_product(Request $request)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        $data = $request->all();

        $brand = new Brand();
        $brand->brand_name = $data['brand_product_name'];
        $brand->brand_slug = $data['brand_slug'];
        $brand->brand_desc = $data['brand_product_desc'];
        $brand->brand_status = $data['brand_product_status'];
        $brand->save();

        return redirect('/add-brand-product')
            ->with('message', 'Thêm thương hiệu sản phẩm thành công');
    }

    // Ẩn thương hiệu (status = 0)
    public function unactive_brand_product($brand_product_id)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        DB::table('tbl_brand')
            ->where('brand_id', $brand_product_id)
            ->update(['brand_status' => 0]);

        return redirect('/all-brand-product')
            ->with('message', 'Ẩn thương hiệu sản phẩm thành công');
    }

    // Hiện thương hiệu (status = 1)
    public function active_brand_product($brand_product_id)
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        DB::table('tbl_brand')
            ->where('brand_id', $brand_product_id)
            ->update(['brand_status' => 1]);

        return redirect('/all-brand-product')
            ->with('message', 'Kích hoạt thương hiệu sản phẩm thành công');
    }
}
