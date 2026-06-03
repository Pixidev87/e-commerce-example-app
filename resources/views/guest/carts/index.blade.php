@extends('layouts.guest')

@section('content')
<div class="row"> 
    <div class="col-12">
        <div class="content-wapper">
            
            <section class="section-products">
                <div class="row justify-content-center text-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="header">
                            <h2>Kosár</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <hr>
                    @forelse($cartProducts as $index => $cartProduct)
                        <x-cart-product :index="$index" :cartProduct="$cartProduct" />
                    @empty 
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    A kosár üres
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>

            @if($similarProducts)
            <section class="section-similar-products">
                <div class="row justify-content-center text-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="header">
                            <h4>Hasonló termékek</h4>
                        </div>
                    </div>
                </div>
                <div class="row">

                </div>
            </section>
            @endif

        </div>
    </div>
</div>
<div class="row my-4"> 
    <div class="col-12">
        <div class="checkout-btn-wrapper text-end">
            <a href="{{ route('products.index', 'osszes-termek') }}" class="btn btn-secondary">Vásárlás folytatása</a>
            @if($cartProducts->count())
            <a href="{{ route('checkout.index') }}" class="btn btn-primary">Fizetés</a>
            @endif
        </div>
    </div>
</div>
@endSection

@push('scripts')
    <script> 
        const changeQuantityBtns = document.querySelectorAll('.change-quantity-btn')
        const removeProductFromCartBtns = document.querySelectorAll('.remove-product-from-cart')
        const changeQuantityInputs = document.querySelectorAll('.change-quantity-input')

        function checkCartCount()
        {
            window.axios.get("{{route('cart.count')}}")
            .then(response => {
                let cartCount = 0;

                if(typeof response.data.count !== 'undefined') {
                    cartCount = response.data.count;
                }

                location.replace("{{route('cart.index')}}");

            }).catch(error => {
                console.log(error.response.data);
            });
        }

        function changeQuantity(cartProductId, change, quantity, index)
        {
            window.axios.patch("{{ route('cart.change-quantity') }}", {
                cart_product_id: cartProductId,
                change: change,
                quantity: quantity
            })
            .then(function (response) {
                if(response.data.status == 'success'){
                    changeQuantityInputs[index].value = response.data.new_quantity
                    checkCartCount();
                }
                window.toastAlert(response.data.status, response.data.message);
            }).catch(function (error) {
                window.toastAlert('error', error.response.data.message);
            })
        }

        function deleteProductFromCart(cartProductId, index)
        {
            window.axios.delete(`{{ route('cart.remove') }}/${cartProductId}`)
            .then(function (response) {
                document.getElementById(`cart-product-row-${index}`).remove()
                window.toastAlert(response.data.status, response.data.message);
                checkCartCount();
            }).catch(function (error) {
                window.toastAlert('error', error.response.data.message);
            })
        }

        changeQuantityBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const cartProductId = parseInt(e.target.dataset.cartProductId)
                const change = e.target.dataset.change
                const quantity = 1
                const index = parseInt(e.target.dataset.index)

                changeQuantity(cartProductId, change, quantity, index)
            })
        })

        removeProductFromCartBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const cartProductId = parseInt(e.target.dataset.cartProductId)
                const index = parseInt(e.target.dataset.index)

                deleteProductFromCart(cartProductId, index)
            })
        })

        changeQuantityInputs.forEach(input => {
            input.addEventListener('keyup', (e) => {
                const cartProductId = parseInt(e.target.dataset.cartProductId)
                const change = 'change'
                const quantity = parseInt(e.target.value)
                const index = parseInt(e.target.dataset.index)

                changeQuantity(cartProductId, change, quantity, index)
            })
        })

    </script>
@endpush