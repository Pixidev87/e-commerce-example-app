<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.tailwindcss.css">
    <style>
        #orders-table_wrapper, 
        #orders-table_wrapper label,
        #orders-table_wrapper span
        {
            color: #fff;
        }
    </style>
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Orders') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class=" dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="py-12">
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                        <div class=" dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                           <table id="orders-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Payment method</th>
                                        <th>Shipment method</th>
                                        <th>Billing</th>
                                        <th>Shipping</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Payment method</th>
                                        <th>Shipment method</th>
                                        <th>Billing</th>
                                        <th>Shipping</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                    </div>
                </div>
               
            </div>
        </div>
    </div>


@push('scripts')
<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous"></script>

<script src="https://cdn.tailwindcss.com/3.4.16"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.tailwindcss.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
        "use strict";

        $('#orders-table').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            ajax: '{{ route('customer.orders.datatable') }}',
            order: [[7, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'customer', name: 'customer' },
                { data: 'status', name: 'status' },
                { data: 'payment_method', name: 'payment_method' },
                { data: 'shipment_method', name: 'shipment_method' },
                { data: 'billing_address', name: 'billing_address' },
                { data: 'shipping_address', name: 'shipping_address' },
                { data: 'created_at', name: 'created_at' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false },
            ],
            keys: !0,
        });
    });
</script>
@endpush
</x-app-layout>