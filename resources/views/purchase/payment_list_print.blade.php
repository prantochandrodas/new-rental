@extends('layouts.print')
@section('content')
<h1 class="text-center"  style="text-align:center !important">Vendor Payment List</h1>

<table class="table table-bordered table-striped" style="width: 100% !important">
    <thead class="bg-info">
        <tr>
            <th>আইডি</th>
            <th>তারিখ</th>
            <th>সার্ভিস প্রোভাইডার</th>
            <th>ওয়ার্ক অর্ডার/পারচেজ</th>
            <th>ফান্ড</th>
            <th>পরিমাণ</th>
        </tr>
    </thead>
    <tbody>
        @php
            $total = 0;
        @endphp
        @foreach ($payments as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ date('d/m/Y',strtotime($item->payment_date)) }}</td>
            <td>{{ $item->supplier->name }}</td>
            <td>{{$item->bill ? $item->bill->invoice_no : ''}}</td>
            <td>{{ $item->fund->name }}</td>
            <td class="text-right">Tk. {{ $item->amount }}</td>
            
        </tr>
       
        @php
            $total += $item->amount;
        @endphp
        @endforeach
        <tr>
            <th colspan="5">Total</th>
            <th class="text-right">Tk. {{$total}}</th>
        </tr>
    </tbody>
</table>
@endsection