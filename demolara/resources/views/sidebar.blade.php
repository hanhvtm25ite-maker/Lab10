<div class="brands_products"><!--brands_products-->
    <h2>Thương hiệu sản phẩm</h2>
    <div class="brands-name">
        <ul class="nav nav-pills nav-stacked">
            @foreach($brand as $key => $brand_item)
            <li>
                <a href="{{ URL::to('/thuong-hieu-san-pham/'.$brand_item->brand_slug) }}">
                    <span class="pull-right">(50)</span>{{ $brand_item->brand_name }}
                </a>
            </li>
            @endforeach
        </ul>
    </div>
</div><!--/brands_products-->