@extends('layouts.app')

@section('content')
<div class="container">
    <div class="invoice-wrapper">
        <!-- Invoice Header -->
        <div class="text-center mb-4">
            <h2 class="font-weight-bold text-primary">Milk Sale Invoice</h2>
            <p><strong class="text-dark">Invoice ID:</strong> #{{ $milkSale->invoice_number }}</p>
            <p><strong class="text-dark">Date:</strong> {{ $milkSale->date }}</p>
        </div>

        <!-- Invoice and Company Information -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h4><strong class="text-success">Invoice To:</strong></h4>
                <p><strong>Customer:</strong> {{ optional($milkSale->customerType)->name ?? 'N/A' }}</p>
                <p><strong>Party Type:</strong> {{ optional($milkSale->distributionParty)->name ?? 'N/A' }}</p>
                <p><strong>Number:</strong> {{ optional($milkSale->customerType)->number ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ optional($milkSale->customerType)->address ?? 'N/A' }}</p>
            </div>

            <!-- Company Information Section -->
            <div class="col-md-6" style="text-align: end;">
                <h4><strong class="text-info">Company Information:</strong></h4>
                <p><strong>Name:</strong> STITBD</p>
                <p><strong>Email:</strong> shaokat71@gmail.com</p>
                <p><strong>Phone:</strong> 01757-769498</p>
                <p><strong>Address:</strong> Circus Road, Kalabagan, Dhanmondi, Dhaka 1205</p>
            </div>
        </div>

        <!-- Sale Details & Payment Details Section -->
        <div class="mt-4">
            <div class="table-container">
                <!-- Sale Details Table -->
                <h4><strong class="text-warning">Sale Details:</strong></h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Liter</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>{{ optional($milkSale->productItem)->name ?? 'N/A' }}</td>
                            <td>{{ $milkSale->price }}</td>
                            <td>{{ $milkSale->liter }}</td>
                            <td>{{ $milkSale->total_price }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Payment Details Table -->
                <h4 class="mt-4"><strong class="text-danger">Payment Details:</strong></h4>
                <table class="table table-bordered">
                    <tr>
                        <th class="bg-primary text-white">Payment Method</th>
                        <td>{{ optional($milkSale->milkPayment)->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-primary text-white">Amount Paid</th>
                        <td>{{ $milkSale->payment }}</td>
                    </tr>
                    <tr>
                        <th class="bg-primary text-white">Due</th>
                        <td>{{ $milkSale->deu }}</td>
                    </tr>
                    <tr>
                        <th class="bg-primary text-white">Total Price</th>
                        <td>{{ $milkSale->total_price }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Print Invoice Button -->
        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-primary btn-lg">Print Invoice</button>
        </div>

        <!-- Powered By Footer -->
        <div class="text-center mt-5">
            <p class="font-weight-light" style="font-size: 14px; color: #555;">Powered By <a href="https://www.stitbd.com" target="_blank" style="text-decoration: none; color: #007bff;">www.stitbd.com</a></p>
        </div>
    </div>
</div>
@endsection

@push('style_css')
<style>
    .invoice-wrapper {
        max-width: 100%;
        margin: 0 auto;
        padding: 30px;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .invoice-wrapper h2 {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #007bff;
    }

    .invoice-wrapper p {
        font-size: 16px;
        color: #333;
    }

    .invoice-wrapper .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 16px;
    }

    .invoice-wrapper th, .invoice-wrapper td {
        padding: 14px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .invoice-wrapper th {
        background-color: #f4f4f4;
        font-weight: bold;
    }

    .invoice-wrapper .mt-4 {
        margin-top: 30px;
    }

    .table-container {
        margin-top: 30px;
    }

    .text-center button {
        padding: 12px 30px;
        font-size: 18px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .text-center button:hover {
        background-color: #0056b3;
    }

    .invoice-wrapper .row {
        display: flex !important;
        justify-content: space-between;
        flex-wrap: nowrap;
    }

    .invoice-wrapper .col-md-6 {
        width: 48%;
    }

    .invoice-wrapper .col-md-6 p {
        margin: 0;
    }

    /* Ensures Full Page Print Layout */
    @media print {
        body * {
            visibility: hidden;
        }

        .invoice-wrapper, .invoice-wrapper * {
            visibility: visible;
        }

        .invoice-wrapper {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .invoice-wrapper .row {
            display: flex;
            justify-content: space-between;
        }

        .invoice-wrapper .col-md-6 {
            width: 48%;
        }

        .invoice-wrapper .table {
            width: 100%;
            margin-bottom: 30px;
        }

        .invoice-wrapper h2, .invoice-wrapper h4 {
            margin-bottom: 15px;
        }

        .invoice-wrapper p {
            margin-bottom: 10px;
        }

        .invoice-wrapper .text-center.mt-5 {
            margin-top: 50px;
        }

        .invoice-wrapper {
            page-break-before: always;
            page-break-inside: avoid;
        }
    }
</style>
@endpush
