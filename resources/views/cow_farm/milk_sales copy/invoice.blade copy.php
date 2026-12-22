@extends('layouts.app')

@section('content')
<div class="container">
    <div class="invoice-wrapper">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="invoice-title">Milk Sale Invoice</h2>
                    <p><strong>Invoice ID:</strong> #{{ $sale->id }}</p>
                    <p><strong>Date:</strong> {{ $sale->date }}</p>
                </div>
                <div class="col-md-6 text-right">
                    <h4>Invoice To:</h4>
                    <p><strong>Customer:</strong> {{ optional($sale->customerType)->name ?? 'N/A' }}</p>
                    <p><strong>Distribution Party:</strong> {{ optional($sale->distributionParty)->name ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Sale Details -->
        <div class="invoice-details mt-4">
            <h4 class="section-title">Sale Details</h4>
            <table class="table table-bordered">
                <tr>
                    <th>Product</th>
                    <td>{{ optional($sale->productItem)->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Price</th>
                    <td>{{ $sale->price }}</td>
                </tr>
                <tr>
                    <th>Liter</th>
                    <td>{{ $sale->liter }}</td>
                </tr>
                <tr>
                    <th>Total Price</th>
                    <td>{{ $sale->total_price }}</td>
                </tr>
                <tr>
                    <th>Payment Method</th>
                    <td>{{ optional($sale->milkPayment)->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Amount Paid</th>
                    <td>{{ $sale->payment }}</td>
                </tr>
                <tr>
                    <th>Due</th>
                    <td>{{ $sale->deu }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer Section -->
        <div class="invoice-footer mt-4 text-center">
            <p>&copy; {{ date('Y') }} Your Company Name. All rights reserved.</p>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-primary">Print Invoice</button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .invoice-wrapper {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .invoice-title {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .section-title {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .invoice-header {
        border-bottom: 2px solid #ddd;
        padding-bottom: 15px;
    }

    .invoice-details table {
        width: 100%;
        border-collapse: collapse;
    }

    .invoice-details th, .invoice-details td {
        padding: 8px;
        text-align: left;
    }

    .invoice-details th {
        background-color: #f4f4f4;
    }

    .invoice-footer {
        margin-top: 30px;
        font-size: 14px;
        color: #555;
    }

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
        }
    }
</style>
@endpush
