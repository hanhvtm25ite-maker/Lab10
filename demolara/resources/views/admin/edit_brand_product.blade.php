@extends('admin_layout')
@section('admin_content')

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Cập nhật thương hiệu sản phẩm
            </header>

            @if(Session::get('message'))
                <div class="alert alert-success" style="margin:10px;">
                    {{ Session::get('message') }}
                </div>
            @endif

            <div class="panel-body">
                <div class="position-center">
                    <form role="form" action="{{ URL::to('/update-brand-product/'.$edit_value->brand_id) }}" method="post">
                        {{ csrf_field() }}

                        <div class="form-group">
                            <label for="brand_name">Tên thương hiệu</label>
                            <input type="text" value="{{ $edit_value->brand_name }}" name="brand_product_name" class="form-control" id="brand_name" required>
                        </div>

                        <div class="form-group">
                            <label for="brand_slug">Slug</label>
                            <input type="text" value="{{ $edit_value->brand_slug }}" name="brand_product_slug" class="form-control" id="brand_slug" required>
                        </div>

                        <div class="form-group">
                            <label for="brand_desc">Mô tả thương hiệu</label>
                            <textarea style="resize: none" rows="8" class="form-control" name="brand_product_desc" id="brand_desc">{{ $edit_value->brand_desc }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="brand_status">Hiển thị</label>
                            <select name="brand_product_status" id="brand_status" class="form-control input-sm m-bot15">
                                @if($edit_value->brand_status == 1)
                                    <option selected value="1">Hiển thị</option>
                                    <option value="0">Ẩn</option>
                                @else
                                    <option value="1">Hiển thị</option>
                                    <option selected value="0">Ẩn</option>
                                @endif
                            </select>
                        </div>

                        <button type="submit" name="update_brand_product" class="btn btn-info">Cập nhật thương hiệu</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>

@endsection
