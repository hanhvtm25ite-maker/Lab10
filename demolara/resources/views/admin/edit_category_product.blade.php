
@extends('admin_layout')
@section('admin_content')

<div class="row">
    <div class="col-lg-12">
        <section class="panel">

            <header class="panel-heading">
                Cập nhật danh mục sản phẩm
            </header>

            <div class="panel-body">
                <div class="position-center">

                    <form action="{{ URL::to('/update-category-product/'.$edit_value->category_id) }}" method="post">
                        {{ csrf_field() }}

                        <div class="form-group">
                            <label>Tên danh mục</label>
                            <input type="text"
                                value="{{ $edit_value->category_name }}"
                                name="category_product_name"
                                class="form-control"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text"
                                value="{{ $edit_value->slug_category_product }}"
                                name="category_product_slug"
                                class="form-control"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Mô tả danh mục</label>
                            <textarea rows="5"
                                class="form-control"
                                name="category_product_desc"
                                style="resize:none">{{ $edit_value->category_desc }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Từ khóa danh mục</label>
                            <textarea rows="3"
                                class="form-control"
                                name="category_product_keywords"
                                style="resize:none">{{ $edit_value->meta_keywords }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Hiển thị</label>
                            <select name="category_product_status" class="form-control">

                                @if($edit_value->category_status == 1)
                                    <option value="1" selected>Hiển thị</option>
                                    <option value="0">Ẩn</option>
                                @else
                                    <option value="1">Hiển thị</option>
                                    <option value="0" selected>Ẩn</option>
                                @endif

                            </select>
                        </div>

                        <button type="submit" class="btn btn-info">
                            Cập nhật danh mục
                        </button>

                        <a href="{{ URL::to('/all-category-product') }}"
                            class="btn btn-default">
                            Quay lại
                        </a>

                    </form>

                </div>
            </div>

        </section>
    </div>
</div>

@endsection
