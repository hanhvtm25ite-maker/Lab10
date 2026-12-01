<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Đăng nhập quản trị</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/bootstrap.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/style-responsive.css') }}">

    <!-- Font CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/font-awesome.css') }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700" rel="stylesheet">

    <!-- jQuery -->
    <script src="{{ asset('backend/js/jquery2.0.3.min.js') }}"></script>

    <style>
        /* Bổ sung nhẹ cho trang login */
        .log-w3 {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .w3layouts-main {
            max-width: 420px;
            width: 100%;
        }
        .w3layouts-main h2 i {
            margin-right: 8px;
        }
        .form-check-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 12px 0 5px;
            color: #fff;
            font-size: 14px;
        }
        .form-check-row label {
            margin: 0;
            font-weight: normal;
            cursor: pointer;
        }
        .form-check-row a {
            color: #fff;
            text-decoration: underline;
        }
        .form-check-row a:hover {
            color: #f0bcb4;
        }
    </style>
</head>

<body>

<div class="log-w3">
    <div class="w3layouts-main">

        <h2><i class="fa fa-lock"></i> Đăng Nhập</h2>

        <!-- Hiển thị thông báo đăng nhập sai -->
        @if(session('message'))
            <span class="text-alert">
                {{ session('message') }}
            </span>
        @endif

        <!-- Form đăng nhập -->
        <form action="{{ url('/admin-dashboard') }}" method="POST">
            @csrf

            <input
                type="email"
                class="ggg"
                name="admin_email"
                placeholder="Nhập EMAIL"
                required
                autocomplete="username"
            >

            <input
                type="password"
                class="ggg"
                name="admin_password"
                placeholder="Nhập PASSWORD"
                required
                autocomplete="current-password"
            >

            <div class="form-check-row">
                <label>
                    <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
                </label>
                <a href="#">Quên mật khẩu?</a>
            </div>

            <input type="submit" value="Đăng nhập" name="login">
        </form>

        <p>Hệ thống quản trị website</p>

    </div>
</div>

<!-- JavaScript -->
<script src="{{ asset('backend/js/bootstrap.js') }}"></script>
<script src="{{ asset('backend/js/jquery.dcjqaccordion.2.7.js') }}"></script>
<script src="{{ asset('backend/js/scripts.js') }}"></script>
<script src="{{ asset('backend/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('backend/js/jquery.nicescroll.js') }}"></script>
<script src="{{ asset('backend/js/jquery.scrollTo.js') }}"></script>

</body>
</html>
