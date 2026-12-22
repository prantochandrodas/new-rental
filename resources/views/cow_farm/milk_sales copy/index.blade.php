@extends('layouts.app')

@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        Milk Sales
                        <a href="{{ route('milk_sales.create') }}" class="btn btn-sm btn-success pull-right"><i class="fa fa-plus" aria-hidden="true"></i> Add New Sale</a>
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="table-responsive">
                        <table id="milkSalesTable" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Party Tyep</th>
                                    <th>Customer Type</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Liter</th>
                                    <th>Total Price</th>
                                    <th>Payment Method</th>
                                    <th>Amount</th>
                                    <th>Deu</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- View Modal -->

<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewModalLabel">Milk Sale Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr><th>Invoice</th><td id="modal-invoice"></td></tr>
                            <tr><th>Distribution Party</th><td id="modal-distribution-party"></td></tr>
                            <tr><th>Customer Type</th><td id="modal-customer-type"></td></tr>
                            <tr><th>Product</th><td id="modal-product"></td></tr>
                            <tr><th>Price</th><td id="modal-price"></td></tr>
                            <tr><th>Liter</th><td id="modal-liter"></td></tr>
                            <tr><th>Total Price</th><td id="modal-total-price"></td></tr>
                            <tr><th>Payment Method</th><td id="modal-payment-method"></td></tr>
                            <tr><th>Amount</th><td id="modal-amount"></td></tr>
                            <tr><th>Deu</th><td id="modal-deu"></td></tr>
                            <tr><th>Date</th><td id="modal-date"></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // Initialize DataTable
        $('#milkSalesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('milk_sales.index') }}",
            columns: [
                { data: 'invoice_number', name: 'invoice_number' },
                { data: 'distribution_party', name: 'distributionParty.name' },
                { data: 'customer_type', name: 'customerType.name' },
                { data: 'product', name: 'productItem.name' },
                { data: 'price', name: 'price' },
                { data: 'liter', name: 'liter' },
                { data: 'total_price', name: 'total_price' },
                { data: 'payment_method', name: 'milkPayment.name' },
                { data: 'payment', name: 'payment' },
                { data: 'deu', name: 'deu' },
                { data: 'date', name: 'date' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ]
        });

        // Handle View Button Click
        $(document).on('click', '.btn-view', function () {
            const saleId = $(this).data('id');

            // Fetch sale details via AJAX
            $.ajax({
                url: `/milk_sales/${saleId}`,
                type: 'GET',
                success: function (data) {
                    // Populate modal fields with fetched data
                    $('#modal-invoice').text(data.invoice_number || 'N/A');
                    $('#modal-distribution-party').text(data.distribution_party?.name || 'N/A');
                    $('#modal-customer-type').text(data.customer_type?.name || 'N/A');
                    $('#modal-product').text(data.product_item?.name || 'N/A');
                    $('#modal-price').text(data.price || 'N/A');
                    $('#modal-liter').text(data.liter || 'N/A');
                    $('#modal-total-price').text(data.total_price || 'N/A');
                    $('#modal-payment-method').text(data.milk_payment?.name || 'N/A');
                    $('#modal-amount').text(data.payment || 'N/A');
                    $('#modal-deu').text(data.deu || 'N/A');
                    $('#modal-date').text(data.date || 'N/A');

                    // Show the modal
                    $('#viewModal').modal('show');
                },
                error: function () {
                    alert('Failed to fetch sale details.');
                }
            });
        });
    });
</script>

@endsection
