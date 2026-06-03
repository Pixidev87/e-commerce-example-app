<div class="shipping-address-wrapper">
    <form id="shipping-address-form">
        <div class="row">
            <div class="col-12">
                <h5>Számlázási cím megadása</h5>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Név</label>
                            <input type="text" class="form-control" name="shipping_name" value="{{ $test['shipping_name']}}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cím</label>
                            <input type="text" class="form-control" name="shipping_address" value="{{ $test['shipping_address']}}">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Telefonszám</label>
                            <input type="text" class="form-control" name="shipping_phone" value="{{ $test['shipping_phone']}}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="shipping_email" value="{{ $test['shipping_email']}}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <button id="send-shipping-address-btn" type="button"  class="btn btn-primary float-end">Tovább</button>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>

    function tooglePanelsForShippingEnd(){

        const panelShippingAddress = document.getElementById('panel-shipping-address');
        const panelShippingAddressCollapse = new window.bootstrap.Collapse(panelShippingAddress, {
            toggle: true
        });

        const panelShipmentMethod = document.getElementById('panel-shipment-method');
        const panelShipmentMethodCollapse = new window.bootstrap.Collapse(panelShipmentMethod, {
            toggle: true
        });
    }

    function sendShippingAddress(){
        const formData = new FormData(document.getElementById('shipping-address-form'));
        window.axios.post("{{route('checkout.shipping.address.store')}}", formData)
        .then(function (response) {
            if(typeof response.data.status !== 'undefined'){
                if(response.data.status === 'success'){
                    tooglePanelsForShippingEnd();
                }
            }
        }).catch(function (error) {
            window.toastAlert('error', 'Szállítási adatok rögzítése sikeretelen!');
        })
    }

    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('send-shipping-address-btn').addEventListener('click', function() {
            sendShippingAddress();
        });
    });
</script>
@endpush