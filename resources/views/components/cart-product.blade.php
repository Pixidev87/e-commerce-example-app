<div id="cart-product-row-{{$index}}" class="row">
    <div class="col-12">
        <div class="cart-product-wrapper">
            <div class="row mb-2">

                <div class="col-12 col-lg-3 mb-2">
                    <div class="cart-product-image">
                        <img src="{{Vite::asset($cartProduct->product->getImagePath())}}" alt="" class="w-100">
                    </div>
                </div>

                <div class="col-12 col-lg-6 d-flex flex-column justify-content-center align-items-center align-items-lg-start mb-2 mb-lg-0">
                    <div class="cart-product-details">
                        <h3 class="cart-product-name">{{ $cartProduct->product->name }}</h3>
                        <div class="cart-product-quantity">Mennyiség: {{ $cartProduct->quantity }} db</div>
                        <div class="cart-product-price">Egységár: {{ $cartProduct->unit_price }} Ft</div>
                        <div class="cart-product-total-price">Összesen: {{ $cartProduct->total_price }} Ft</div>
                    </div>
                </div>

                <div class="col-12 col-lg-2 d-flex flex-row justify-content-center align-items-center mb-2 mb-lg-0">
                    <div class="cart-product-actions">
                        <div class="input-group mb-3 mb-lg-0">
                            <button class="btn btn-outline-secondary change-quantity-btn" type="button" data-cart-product-id="{{ $cartProduct->id }}" data-change="decrease" data-index="{{$index}}">-</button>
                            <input type="text" class="form-control text-center change-quantity-input" value="{{ $cartProduct->quantity }}" min="1" step="1" data-cart-product-id="{{ $cartProduct->id }}" data-index="{{$index}}">
                            <button class="btn btn-outline-secondary change-quantity-btn" type="button" data-cart-product-id="{{ $cartProduct->id }}" data-change="increase" data-index="{{$index}}">+</button>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-1 d-flex flex-row justify-content-center align-items-center mb-2 mb-lg-0">
                    <div class="cart-product-actions">
                        <a href="javascript:;" class="btn btn-secondary remove-product-from-cart" data-cart-product-id="{{ $cartProduct->id }}" data-index="{{$index}}">
                            <i class="fas fa-trash-alt" data-cart-product-id="{{ $cartProduct->id }}" data-index="{{$index}}"></i>
                        </a>
                    </div>
                </div>      

            </div>
        </div>
    </div>
    <hr>
</div>
