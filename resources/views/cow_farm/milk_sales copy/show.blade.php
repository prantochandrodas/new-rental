@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Milk Sale Details</h1>
    <table class="table">
        <tr>
            <th>ID</th>
            <td>{{ $milkSale->id }}</td>
        </tr>
        <tr>
            <th>Distribution Party</th>
            <td>{{ $milkSale->distributionParty->name }}</td>
        </tr>
        <tr>
            <th>Customer Type</th>
            <td>{{ $milkSale->customerType->name }}</td>
        </tr>
       
        <tr>
            <th>Product</th>
            <td>{{ optional($milkSale->productItem)->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Price</th>
            <td>{{ $milkSale->price }}</td>
        </tr>
        <tr>
            <th>Liter</th>
            <td>{{ $milkSale->liter }}</td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ $milkSale->date }}</td>
        </tr>
        <tr>
            <th>Total Price</th>
            <td>{{ $milkSale->total_price }}</td>
        </tr>
        <tr>
            <th>Payment</th>
            <td>{{ $milkSale->payment }}</td>
        </tr>
        <tr>
            <th>Deu</th>
            <td>{{ $milkSale->deu }}</td>
        </tr>
        <tr>
            <th>Note</th>
            <td>{{ $milkSale->note }}</td>
        </tr>
    </table>



</div>
@endsection
