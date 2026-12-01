<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class AdminController extends Controller
{
    // Hiển thị trang đăng nhập
    public function index()
    {
        return view('admin_login');
    }

    // Xử lý đăng nhập
    public function dashboard(Request $request)
    {
        $admin_email = $request->admin_email;
        $admin_password = md5($request->admin_password);

        $result = DB::table('tbl_admin')
            ->where('admin_email', $admin_email)
            ->where('admin_password', $admin_password)
            ->first();

        if ($result) {
            Session::put('admin_name', $result->admin_name);
            Session::put('admin_id', $result->admin_id);

            return redirect('/dashboard');
        } else {
            return Redirect::to('/admin')
                ->with('message', 'Email hoặc mật khẩu không đúng, vui lòng nhập lại!');
        }
    }

    // Hàm xác thực đăng nhập Admin
    public function AuthLogin()
    {
        $admin_id = Session::get('admin_id');

        if ($admin_id) {
            return true;
        } else {
            return false;
        }
    }

    // Hiển thị trang Dashboard
    public function show_dashboard()
    {
        if (!$this->AuthLogin()) {
            return Redirect::to('/admin');
        }

        return view('admin.dashboard');
    }

    // Đăng xuất
    public function logout()
    {
        Session::forget('admin_name');
        Session::forget('admin_id');

        return Redirect::to('/admin');
    }
}
