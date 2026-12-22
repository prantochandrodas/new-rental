@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        Milk Sales Report
                    </h3>
                </div>
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="start_date">Start Date:</label>
                                <input type="date" id="start_date" name="start_date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="end_date">End Date:</label>
                                <input type="date" id="end_date" name="end_date" class="form-control">
                            </div>
                            <div class="col-md-4 align-self-end">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <button type="button" id="resetFilter" class="btn btn-secondary">Reset</button>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <div class="table-responsive">
                        <table id="reportTable" class="table table-bordered table-striped">
                            <thead class="bg-secondary text-white text-center">
                                <tr>
                                    <th>Invoice</th>
                                    <th>Party Type</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Liter</th>
                                    <th>Total Price</th>
                                    <th>Payment Method</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <!-- DataTable will populate this dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // Initialize DataTable
        let reportTable = $('#reportTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('milk_sales.report') }}",
                data: function (d) {
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                }
            },
            columns: [
                { data: 'invoice_number', name: 'invoice_number' },
                { data: 'distribution_party', name: 'distributionParty.name' },
                { data: 'customer_type', name: 'customerType.name' },
                { data: 'product', name: 'productItem.name' },
                { data: 'price', name: 'price' },
                { data: 'liter', name: 'liter' },
                { data: 'total_price', name: 'total_price' },
                { data: 'payment_method', name: 'milkPayment.name' },
                { data: 'date', name: 'date' }
            ]
        });

        // Filter form submission
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            reportTable.draw();
        });

        // Reset filters
        $('#resetFilter').on('click', function () {
            $('#start_date').val('');
            $('#end_date').val('');
            reportTable.draw();
        });
    });
</script>
@endsection
