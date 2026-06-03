@extends('layouts.guest')

@section('content')

<div class="row">
    <div class="col-12">
        <h1>Rendelés</h1>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8">
        <div class="accordion" id="order-accordion"> 

            <div class="accordion-item"> 
                <h2 class="accordion-header"> 
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panel-account">
                        Fiók
                    </button> 
                </h2>
                <div id="panel-account" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                    @include('guest.checkout.partials.account')
                    </div>
                </div>
            </div>

            <div class="accordion-item"> 
                <h2 class="accordion-header"> 
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panel-billing-address">
                        Számlázási cím
                    </button> 
                </h2>
                <div id="panel-billing-address" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        @include('guest.checkout.partials.billing_address')
                    </div>
                </div>
            </div>

            <div class="accordion-item"> 
                <h2 class="accordion-header"> 
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panel-shipping-address">
                        Szállítási cím
                    </button> 
                </h2>
                <div id="panel-shipping-address" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        @include('guest.checkout.partials.shipping_address')
                    </div>
                </div>
            </div>

            <div class="accordion-item"> 
                <h2 class="accordion-header"> 
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panel-shipment-method">
                        Szállítási mód
                    </button> 
                </h2>
                <div id="panel-shipment-method" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        @include('guest.checkout.partials.shipment_method')
                    </div>
                </div>
            </div>

            <div class="accordion-item"> 
                <h2 class="accordion-header"> 
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panel-payment-method">
                        Fizetési mód
                    </button> 
                </h2>
                <div id="panel-payment-method" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        @include('guest.checkout.partials.payment_method')
                    </div>
                </div>
            </div>

            <div class="accordion-item"> 
                <h2 class="accordion-header"> 
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panel-summary">
                        Összegzés
                    </button> 
                </h2>
                <div id="panel-summary" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        @include('guest.checkout.partials.summary')
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="col-12 col-lg-4">
        <h2 class="accordion-header text-center">Termékek</h2>
        @include('guest.checkout.partials.products')
    </div>
</div>

@endsection
@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const panelAccount = document.getElementById('panel-account');
        const panelBillingAddress = document.getElementById('panel-billing-address');
        const panelBillingAddress = document.getElementById('panel-shipping-address');
        const panelShipmentMethod = document.getElementById('panel-shipment-method');
        const panelPaymentMethod = document.getElementById('panel-payment-method');
        const panelSummary = document.getElementById('panel-summary');

        @if($order['billing'] === null)

        @elseif($order['shipping'] === null)

        @elseif($order['shipment_method'] === null)

        @elseif($order['payment_method'] === null)
        
        @endif
    });
</script>
@endpush