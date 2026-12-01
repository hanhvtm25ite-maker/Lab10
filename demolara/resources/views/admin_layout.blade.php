
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Website - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/bootstrap.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/style-responsive.css') }}">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('backend/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/font-awesome.css') }}">

<style>
    /* Sua tieu de logo trong admin */
    #container .header .brand a.logo {
        float: left !important;
        display: block !important;
        white-space: nowrap !important;
        font-size: 24px !important;
        line-height: 1.2 !important;
        width: auto !important;
        margin: 25px 0 0 25px !important;
        padding: 0 !important;
    }

    @media (max-width: 480px) {
        #container .header .brand a.logo {
            font-size: 20px !important;
            margin-left: 15px !important;
        }
    }
</style>


    <!-- JavaScript -->
    <script src="{{ asset('backend/js/jquery2.0.3.min.js') }}"></script>
</head>

<body>

<section id="container">

    <!-- HEADER -->
    <header class="header fixed-top clearfix">

        <div class="brand">
            <a href="{{ url('/dashboard') }}" class="logo">
                QUẢN LÝ WEBSITE
            </a>

            <div class="sidebar-toggle-box">
                <div class="fa fa-bars"></div>
            </div>
        </div>

        <div class="top-nav clearfix">
            <ul class="nav pull-right top-menu">

                <!-- Tài khoản Admin -->
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <img
                            alt="Admin"
                            src="{{ asset('backend/images/2.png') }}"
                        >

                        <span class="username">
                            {{ Session::get('admin_name', 'Admin') }}
                        </span>

                        <b class="caret"></b>
                    </a>

                    <ul class="dropdown-menu extended logout">
                        <li>
                            <a href="#">
                                <i class="fa fa-user"></i>
                                Cá nhân
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <i class="fa fa-cog"></i>
                                Cài đặt
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/logout') }}">
                                <i class="fa fa-key"></i>
                                Đăng xuất
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </header>

    <!-- SIDEBAR -->
    <aside>
        <div id="sidebar" class="nav-collapse">

            <div class="leftside-navigation">
                <ul class="sidebar-menu" id="nav-accordion">

                    <!-- Tổng quan -->
                    <li>
                        <a class="active" href="{{ url('/dashboard') }}">
                            <i class="fa fa-dashboard"></i>
                            <span>Tổng quan</span>
                        </a>
                    </li>

                    <!-- Danh mục sản phẩm -->
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-book"></i>
                            <span>Danh mục sản phẩm</span>
                        </a>

                        <ul class="sub">
                            <li>
                                <a href="{{ URL::to('/add-category-product') }}">
                                    Thêm danh mục sản phẩm
                                </a>
                            </li>

                            <li>
                                <a href="{{ URL::to('/all-category-product') }}">
                                    Liệt kê danh mục sản phẩm
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </div>

        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <section id="main-content">
        <section class="wrapper">

            @yield('admin_content')

        </section>

        <!-- FOOTER -->
        <div class="footer">
            <div class="wthree-copyright">
                <p>
                    Website quản trị |
                    Giao diện sử dụng mẫu
                    <a href="https://w3layouts.com/" target="_blank">
                        W3layouts
                    </a>
                </p>
            </div>
        </div>

    </section>

</section>

<!-- JAVASCRIPT -->
<script src="{{ asset('backend/js/bootstrap.js') }}"></script>
<script src="{{ asset('backend/js/jquery.dcjqaccordion.2.7.js') }}"></script>
<script src="{{ asset('backend/js/scripts.js') }}"></script>
<script src="{{ asset('backend/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('backend/js/jquery.nicescroll.js') }}"></script>
<script src="{{ asset('backend/js/jquery.scrollTo.js') }}"></script>

</body>
</html>
