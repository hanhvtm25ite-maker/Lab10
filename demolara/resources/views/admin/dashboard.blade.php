@extends('admin_layout')

@section('admin_content')
<div class="row">
    <div class="col-md-12">
        <div class="admin-welcome-card">
            <h3>
                <i class="fa fa-smile-o"></i>
                Xin chào, {{ Session::get('admin_name', 'Admin') }}!
            </h3>
            <p>Chào mừng bạn đến với trang quản trị hệ thống. Hôm nay là ngày {{ date('d/m/Y') }}.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="admin-stat-box">
            <div class="icon"><i class="fa fa-users"></i></div>
            <h4>0</h4>
            <p>Thành viên</p>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="admin-stat-box">
            <div class="icon"><i class="fa fa-shopping-cart"></i></div>
            <h4>0</h4>
            <p>Đơn hàng</p>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="admin-stat-box">
            <div class="icon"><i class="fa fa-cube"></i></div>
            <h4>0</h4>
            <p>Sản phẩm</p>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="admin-stat-box">
            <div class="icon"><i class="fa fa-tags"></i></div>
            <h4>0</h4>
            <p>Danh mục</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="admin-welcome-card" style="border-left-color: #f0bcb4;">
            <h3 style="font-size: 18px;"><i class="fa fa-info-circle"></i> Hướng dẫn nhanh</h3>
            <p style="margin-top: 10px; line-height: 1.7;">
                • Sử dụng menu bên trái để quản lý danh mục, sản phẩm...<br>
                • Bấm vào tên tài khoản góc trên bên phải để <strong>Đăng xuất</strong>.<br>
                • Trang này chỉ dành cho quản trị viên đã đăng nhập.
            </p>
        </div>
    </div>
</div>
@endsection
