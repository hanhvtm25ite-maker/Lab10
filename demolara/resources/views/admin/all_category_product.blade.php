
@extends('admin_layout')
@section('admin_content')

<div class="table-agile-info">
    <div class="panel panel-default">

        <div class="panel-heading">
            Liệt kê danh mục sản phẩm
        </div>

        <!-- Thanh công cụ -->
        <div class="row w3-res-tb" style="margin: 10px 0;">
            <div class="col-sm-5 m-b-xs">
                <select class="input-sm form-control w-sm inline v-middle">
                    <option value="0">Bulk action</option>
                    <option value="1">Delete selected</option>
                    <option value="2">Bulk edit</option>
                    <option value="3">Export</option>
                </select>

                <button class="btn btn-sm btn-default">Apply</button>
            </div>

            <div class="col-sm-4"></div>

            <div class="col-sm-3">
                <div class="input-group">
                    <input type="text" class="input-sm form-control" placeholder="Search">

                    <span class="input-group-btn">
                        <button class="btn btn-sm btn-default" type="button">
                            Go!
                        </button>
                    </span>
                </div>
            </div>
        </div>

        <!-- Thông báo -->
        <div class="table-responsive">

            @if(Session::get('message'))
                <div class="alert alert-success" style="margin:10px;">
                    {{ Session::get('message') }}
                </div>
                {{ Session::forget('message') }}
            @endif

            <!-- Bảng danh mục -->
            <table class="table table-striped b-t b-light">

                <thead>
                    <tr>
                        <th style="width:20px;">
                            <label class="i-checks m-b-none">
                                <input type="checkbox">
                                <i></i>
                            </label>
                        </th>

                        <th>Tên danh mục</th>
                        <th>Slug</th>
                        <th>Hiển thị</th>
                        <th style="width:80px;">Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($all_category_product as $key => $cate_pro)

                    <tr>
                        <td>
                            <label class="i-checks m-b-none">
                                <input type="checkbox" name="post[]" value="{{ $cate_pro->category_id }}">
                                <i></i>
                            </label>
                        </td>

                        <td>
                            {{ $cate_pro->category_name }}
                        </td>

                        <td>
                            {{ $cate_pro->slug_category_product }}
                        </td>

                        <!-- Trạng thái danh mục -->
                        <td>
                            @if($cate_pro->category_status == 0)

                                <!-- Đang ẩn: bấm để kích hoạt -->
                                <a href="{{ URL::to('/active-category-product/'.$cate_pro->category_id) }}"
                                   title="Đang ẩn - Bấm để kích hoạt">
                                    <i class="fa fa-thumbs-down text-danger"
                                       style="font-size:18px;"></i>
                                </a>

                            @else

                                <!-- Đang hiển thị: bấm để ẩn -->
                                <a href="{{ URL::to('/unactive-category-product/'.$cate_pro->category_id) }}"
                                   title="Đang hiển thị - Bấm để ẩn">
                                    <i class="fa fa-thumbs-up text-success"
                                       style="font-size:18px;"></i>
                                </a>

                            @endif
                        </td>

                        <!-- Thao tác -->
                        <td>

                            <!-- Sửa -->
                            <a href="{{ URL::to('/edit-category-product/'.$cate_pro->category_id) }}"
                               title="Sửa danh mục">
                                <i class="fa fa-pencil-square-o text-success"
                                   style="font-size:16px;"></i>
                            </a>

                            &nbsp;

                            <!-- Xóa -->
                            <a onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này không?')"
                               href="{{ URL::to('/delete-category-product/'.$cate_pro->category_id) }}"
                               title="Xóa danh mục">
                                <i class="fa fa-times text-danger"
                                   style="font-size:16px;"></i>
                            </a>

                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

        <!-- Tổng số danh mục -->
        <footer class="panel-footer">
            <div class="row">

                <div class="col-sm-5 text-center">
                    <small class="text-muted inline m-t-sm m-b-sm">
                        Tổng cộng: {{ count($all_category_product) }} danh mục
                    </small>
                </div>

                <div class="col-sm-7 text-right text-center-xs">
                    <ul class="pagination pagination-sm m-t-none m-b-none">
                        <li>
                            <a href="#">
                                <i class="fa fa-chevron-left"></i>
                            </a>
                        </li>

                        <li><a href="#">1</a></li>
                        <li><a href="#">2</a></li>
                        <li><a href="#">3</a></li>

                        <li>
                            <a href="#">
                                <i class="fa fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </footer>

    </div>
</div>

@endsection
