
@extends('admin_layout')

@section('admin_content')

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

@endsection
