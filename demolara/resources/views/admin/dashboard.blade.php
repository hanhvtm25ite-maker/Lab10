
@extends('admin_layout')

@section('admin_content')

<!-- TIÊU ĐỀ CHÀO MỪNG -->
<div class="row">
    <div class="col-md-12">
        <div class="admin-welcome-card">
            <h3>
                <i class="fa fa-smile-o"></i>
                Xin chào, {{ Session::get('admin_name', 'Admin') }}!
            </h3>
            <p>
                Chào mừng bạn đến với trang quản trị hệ thống.
                Hôm nay là ngày {{ date('d/m/Y') }}.
            </p>
        </div>
    </div>
</div>

<!-- THỐNG KÊ -->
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

<!-- BÀI THỰC HÀNH LARAVEL -->
<div class="row">
    <div class="col-md-12">
        <h3 class="admin-section-title">
            <i class="fa fa-graduation-cap"></i>
            Bài thực hành Laravel
        </h3>
    </div>

    <!-- BÀI 6 -->
    <div class="col-md-4 col-sm-6">
        <div class="admin-exercise-card">
            <div class="exercise-icon">
                <i class="fa fa-database"></i>
            </div>
            <h4>Bài 6 - Migration</h4>
            <p>
                Thực hành tạo bảng, thêm cột,
                sửa đổi và xóa cột trong cơ sở dữ liệu.
            </p>
            <span class="exercise-status">Đã hoàn thành</span>
        </div>
    </div>

    <!-- BÀI 7 -->
    <div class="col-md-4 col-sm-6">
        <div class="admin-exercise-card">
            <div class="exercise-icon">
                <i class="fa fa-table"></i>
            </div>
            <h4>Bài 7 - Seeder</h4>
            <p>
                Sử dụng Faker và Seeder để tạo
                10 dữ liệu mẫu trong bảng news.
            </p>
            <span class="exercise-status">Đã hoàn thành</span>
        </div>
    </div>

    <!-- BÀI 8 -->
    <div class="col-md-4 col-sm-6">
        <div class="admin-exercise-card">
            <div class="exercise-icon">
                <i class="fa fa-check-square-o"></i>
            </div>
            <h4>Bài 8 - Validation</h4>
            <p>
                Kiểm tra dữ liệu nhập vào biểu mẫu
                và hiển thị thông báo lỗi.
            </p>
            <a href="{{ URL::to('/posts/create') }}"
               class="exercise-button">
                Thực hành ngay
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- HƯỚNG DẪN NHANH -->
<div class="row">
    <div class="col-md-12">
        <div class="admin-welcome-card admin-guide">
            <h3>
                <i class="fa fa-info-circle"></i>
                Hướng dẫn nhanh
            </h3>

            <p>
                <i class="fa fa-check-circle"></i>
                Sử dụng menu bên trái để quản lý danh mục và sản phẩm.
                <br>

                <i class="fa fa-check-circle"></i>
                Chọn Bài thực hành Laravel để xem các bài đã thực hiện.
                <br>

                <i class="fa fa-check-circle"></i>
                Bấm vào tên tài khoản góc trên bên phải để đăng xuất.
            </p>
        </div>
    </div>
</div>

@endsection
