@extends('admin_layout')
@section('admin_content')

<div class="table-agile-info">
    <div class="panel panel-default">

        <div class="panel-heading">
            Liệt kê thương hiệu sản phẩm
        </div>

        <div class="table-responsive">

            @if(Session::get('message'))
                <div class="alert alert-success" style="margin:10px;">
                    {{ Session::get('message') }}
                </div>
            @endif

            <table class="table table-striped b-t b-light">
                <thead>
                    <tr>
                        <th style="width:20px;">
                            <label class="i-checks m-b-none">
                                <input type="checkbox"><i></i>
                            </label>
                        </th>
                        <th>Tên thương hiệu</th>
                        <th>Brand Slug</th>
                        <th>Hiển thị</th>
                        <th style="width:60px;"></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($all_brand_product as $key => $brand_pro)
                    <tr>
                        <td>
                            <label class="i-checks m-b-none">
                                <input type="checkbox" name="post[]"><i></i>
                            </label>
                        </td>

                        <td>{{ $brand_pro->brand_name }}</td>
                        <td>{{ $brand_pro->brand_slug }}</td>

                        <td>
                            @if($brand_pro->brand_status == 1)
                                <!-- Đang hiển thị: bấm để ẩn -->
                                <a href="{{ URL::to('/unactive-brand-product/'.$brand_pro->brand_id) }}" title="Đang hiển thị - Bấm để ẩn">
                                    <i class="fa fa-thumbs-up text-success" style="font-size:18px;"></i>
                                </a>
                            @else
                                <!-- Đang ẩn: bấm để kích hoạt -->
                                <a href="{{ URL::to('/active-brand-product/'.$brand_pro->brand_id) }}" title="Đang ẩn - Bấm để kích hoạt">
                                    <i class="fa fa-thumbs-down text-danger" style="font-size:18px;"></i>
                                </a>
                            @endif
                        </td>

                        <td>
                            <a href="{{ URL::to('/edit-brand-product/'.$brand_pro->brand_id) }}" class="active styling-edit" ui-toggle-class="" title="Sửa">
                                <i class="fa fa-pencil-square-o text-success text-active"></i>
                            </a>
                            <a onclick="return confirm('Bạn có chắc là muốn xóa thương hiệu này ko?')" href="{{ URL::to('/delete-brand-product/'.$brand_pro->brand_id) }}" class="active styling-edit" ui-toggle-class="" title="Xóa">
                                <i class="fa fa-times text-danger text"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <footer class="panel-footer">
            <div class="row">
                <div class="col-sm-12 text-center">
                    <small class="text-muted inline m-t-sm m-b-sm">
                        Tổng cộng: {{ count($all_brand_product) }} thương hiệu
                    </small>
                </div>
            </div>
        </footer>

    </div>
</div>

@endsection
