<div class="col-12 col-md-6 col-lg-4 col-xl-3">
    <div id="product-wrapper-{{$product->id}}" class="single-product">
        <div class="part-1">
            <ul>
                <li>
                    <a href="javascript:;" class="add-product-to-cart" data-product-id="{{ $product->id }}">
                        <i class="fas fa-shopping-cart" data-product-id="{{ $product->id }}"></i>
                    </a>
                </li>
                <li>
                    <a href="javascript:;">
                        <i class="fas fa-heart"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="part-2">
            <h3 class="product-title">{{ $product->name }}</h3>
            <h4 class="product-price">{{ $product->price }}</h4>
        </div>
    </div>
</div>

<style>
    .section-products #product-wrapper-{{$product->id}} .part-1::before {
        background: url("{{ Vite::asset($product->getImagePath()) }}") no-repeat;
        background-size: cover;
        background-position: center;
    }
</style>