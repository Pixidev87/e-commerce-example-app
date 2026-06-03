@extends('layouts.guest')

@section('content')
<div class="row">
    <div id="sidebar-block" class="col-12 col-md-3">
        <x-product-category-list />
    </div>
    <div class="col-12 col-md-9">
        <section class="section-products">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="header">
                            <h2>{{ $currentCategory }}</h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @forelse($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="col-12">
                            <h3>No product found.</h3>
                        </div>
                    @endempty
                </div>
            </div>
        </section>
    </div>
</div>
@endSection

@push('styles')
    @vite(['resources/css/products.css'])
@endPush

@push('scripts')
    <script>
        function addToCart(productId, quantity)
        {
            window.axios.post("{{route('cart.add')}}", {
                product_id: productId,
                quantity: quantity
            }).then(response => {
                if(typeof response.data.message !== 'undefined') {
                    window.toastAlert(response.data.status, response.data.message);
                }
                window.refreshCartCount();
            }).catch(error => {
                if(typeof error.response.data.message !== 'undefined') {
                    window.toastAlert('error', error.response.data.message);
                }else{
                    window.toastAlert('error', 'Szerver hiba történt! Kérjük próbálja újra.');
                }
                window.refreshCartCount();
            });
        }

        document.addEventListener('DOMContentLoaded', function(){
            const addToCartButtons = document.querySelectorAll('.add-product-to-cart');
            addToCartButtons.forEach((button) => {
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    addToCart(event.target.dataset.productId, 1);
                });
            });
        });
    </script>
@endPush