@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Milk Sales</h1>
    <a href="{{ route('milk_sales.create') }}" class="btn btn-primary mb-3">Add New Sale</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Distribution Party</th>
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
        <tbody>
            @foreach ($milkSales as $sale)
                <tr>
                    <td>{{ $sale->invoice_number }}</td>
                    <td>{{ optional($sale->distributionParty)->name ?? 'N/A' }}</td>
                    <td>{{ optional($sale->customerType)->name ?? 'N/A' }}</td>
                    <td>{{ optional($sale->productItem)->name ?? 'N/A' }}</td>
                    <td>{{ $sale->price }}</td>
                    <td>{{ $sale->liter }}</td>
                    <td>{{ $sale->total_price }}</td>
                    <td>{{ optional($sale->milkPayment)->name ?? 'N/A' }}</td>
                    <td>{{ $sale->payment }}</td>
                    <td>{{ $sale->deu }}</td>
                    <td>{{ $sale->date }}</td>
                    <td>
                        <a href="{{ route('milk_sales.show', $sale->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('milk_sales.edit', $sale->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('milk_sales.invoice', $sale->id) }}" class="btn btn-primary btn-sm" target="_blank">Print Invoice</a>
                        <form action="{{ route('milk_sales.destroy', $sale->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
