<div class="summary-wrapper">
    <div class="row">
        <div class="col-12">
            <h5>Összegzés</h5>
        </div>
        <div class="col-12">
            <div class="row">
                <table id="summary-table" class="table">
                    <tbody></tbody>
                </table>
            </div>
        </div>
        <div class="col-12">
            <button id="send-order-btn" type="button"  class="btn btn-primary float-end">Küldés</button>
        </div>
    </div>
</div>
@push('scripts')
<script>
    function renderSummery(){
        window.axios.get("{{route('checkout.summary')}}")
        .then(function (response) {
            if(response.data.order){
                var html = '';
                var billingAddress = Object.values(response.data.order.billing).join(' ');
                var shippingAddress = Object.values(response.data.order.shipping).join(' ');
                var shipmentMethod = Object.values(response.data.order.shipment_method).join(' ');
                var paymentMethod = Object.values(response.data.order.payment_method).join(' ');

                html += '<tr>';
                html += '<td>Számlázási adatok</td>';
                html += `<td>${billingAddress}</td>`;
                html += '</tr>';
                html += '<tr>';
                html += '<td>Szállítási adatok</td>';
                html += `<td>${shippingAddress}</td>`;
                html += '</tr>';
                html += '<tr>';
                html += '<td>Szállítási mód</td>';
                html += `<td>${shipmentMethod}</td>`;
                html += '</tr>';
                html += '<tr>';
                html += '<td>Fizetési mód</td>';
                html += `<td>${paymentMethod}</td>`;
                html += '</tr>';
                const tableBody = document.querySelector('#summary-table tbody');
                tableBody.innerHTML = html;
            }
        })
    }

    function sendOrder(){
        window.axios.post("{{route('checkout.store')}}")
        .then(function (response) {
            if(typeof response.data.status !== 'undefined'){
                if(response.data.status === 'success'){
                    window.location.href = "{{route('checkout.finish')}}/" + response.data.order_id;
                }
            }
        })
    }

    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('send-order-btn').addEventListener('click', function() {
            sendOrder();
        });
    });
</script>
@endpush