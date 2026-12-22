@extends('layouts.print')
@section('content')
    <h1 class="text-center" style="text-align:center !important">সার্ভিস প্রোভাইডার বিল লিস্ট</h1>

    <table class="table table-bordered table-striped" style="width: 100% !important">
        <thead class="bg-info">
            <tr>
                <th>সিরিয়াল নং</th>
                <th>ইনভয়েস নং</th>
                <th>বিলের তারিখ</th>
                <th>সম্পত্তি</th>
                <th>ইউনিট</th>
                <th>সার্ভিস প্রোভাইডার</th>
                <th>সার্ভিসের নাম</th>
                <th>সার্ভিসের মূল্য</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                
            @endphp
           @foreach ($payments as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->invoice_no ? $item->invoice_no : '' }}</td>
                <td>{{ date('d/m/Y',strtotime($item->bill_date)) }}</td>
                <td>{{ $item->property ? $item->property->name : '' }}</td>
                <td>{{ $item->unit ? $item->unit->unit_name : '' }}</td>
                <td>{{ $item->provider ? $item->provider->name : '' }}</td>
                <td>{{ $item->service_name ? $item->service_name : '' }}</td>
                <td>{{ $item->service_price ? $item->service_price : '' }}</td>
              
            </tr>
           @endforeach
        </tbody>
    </table>
@endsection
