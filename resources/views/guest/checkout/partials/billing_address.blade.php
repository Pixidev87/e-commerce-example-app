<div class="billing-address-wrapper">
    <form id="billing-address-form">
        <div class="row">
            <div class="col-12">
                <h5>Számlázási cím megadása</h5>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Név</label>
                            <input type="text" class="form-control" name="payment_name" value="{{ $test['payment_name']}}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cím</label>
                            <input type="text" class="form-control" name="payment_address" value="{{ $test['payment_address']}}">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Telefonszám</label>
                            <input type="text" class="form-control" name="payment_phone" value="{{ $test['payment_phone']}}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="payment_email" value="{{ $test['payment_email']}}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <button id="send-billing-address-btn" type="button"  class="btn btn-primary float-end">Tovább</button>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>
    function tooglePanelsForBillingEnd(){

        const panelAccount = document.getElementById('panel-billing-address');
        const panelAccountCollapse = new window.bootstrap.Collapse(panelAccount, {
            toggle: true
        });

        const panelBillingAddress = document.getElementById('panel-shipping-address');
        const panelBillingAddressCollapse = new window.bootstrap.Collapse(panelBillingAddress, {
            toggle: true
        });
    }

    function sendBillingAddress(){
        const formData = new FormData(document.getElementById('billing-address-form'));
        window.axios.post("{{route('checkout.billing.address.store')}}", formData)
        .then(function (response) {
            if(typeof response.data.status !== 'undefined'){
                if(response.data.status === 'success'){
                    tooglePanelsForBillingEnd();
                }
            }
        }).catch(function (error) {
            window.toastAlert('error', 'Számlázási adatok rögzítése sikeretelen!');
        })
    }

    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('send-billing-address-btn').addEventListener('click', function() {
            sendBillingAddress();
        });
    });
</script>
@endpush