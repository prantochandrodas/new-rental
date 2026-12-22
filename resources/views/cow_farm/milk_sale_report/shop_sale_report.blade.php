@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                শপ ক্যাশ সেল রিপোর্ট
                            </h3>
                            <button class="btn btn-success" onclick="window.history.back();">
                                <svg style="width: 20px;" fill="#ffffff" viewBox="0 0 24 24" id="left-arrow"
                                    xmlns="http://www.w3.org/2000/svg" class="icon line">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path id="primary" d="M21,12H3M6,9,3,12l3,3"
                                            style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.5;">
                                        </path>
                                    </g>
                                </svg>
                                পিছনে
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filter Form -->
                        <form method="GET" action="{{ route('shop-cash-sale.report') }}"
                            class="row g-3 align-items-end mb-4">
                            <div class="col-md-5">
                                <label for="start_date" class="form-label">শুরুর তারিখ</label>
                                <input type="date" id="start_date" name="start_date" class="form-control"
                                    value="{{ request('start_date', date('Y-m-d')) }}" placeholder="Start Date">
                            </div>
                            <div class="col-md-5">
                                <label for="end_date" class="form-label">শেষ তারিখ</label>
                                <input type="date" id="end_date" name="end_date" class="form-control"
                                    value="{{ request('end_date', date('Y-m-d')) }}" placeholder="End Date">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> ফিল্টার
                                </button>
                                <button class="btn btn-success" onclick="printCardBody()">
                                    <i class="fas fa-print"></i> প্রিন্ট
                                </button>
                            </div>
                        </form>

                        <!-- Alert Messages -->
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div id="printSection">
                            @if ($dates && $dates->isNotEmpty())
                                <div class="row text-center">
                                    <div class="col-sm-12">
                                        <h2>{{ $company_name }}</h2>
                                        <h5><strong> শপ ক্যাশ সেল রিপোর্ট</strong></h5>
                                        <h6>{{ date('d/m/Y', strtotime($start_date ?? '')) }} -
                                            {{ date('d/m/Y', strtotime($end_date ?? '')) }}
                                        </h6>
                                    </div>
                                </div>

                                <div class="table-responsive" id="printSection">
                                    <div class="table-responsive" id="printSection">
                                        <table class="table table-striped table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>ক্র/নং</th>
                                                    <th>তারিখ</th>
                                                    <th>দুধের কেজি</th>
                                                    <th>মোট টাকা</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $grandTotal = 0;
                                                    $grandMorningTotal = 0;
                                                    $grandTotalLiters = 0;
                                                    $grandAfternoonPriceTotal = 0;
                                                    $grandSalePriceTotal = 0;
                                                    $grandMorningPriceTotal = 0;
                                                    $grandSaleTotal = 0;
                                                @endphp

                                                @foreach ($dates as $date)
                                                    @php
                                                        // Filter sales for the current date
                                                        $morningSales = $saleEntries->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );

                                                        // Calculate total sales and amount for each period
                                                        $saleTotal = $morningSales->sum('liter'); // Total liters for morning sale

                                                        // Calculate total price for each period
                                                        $saleTotalPrice = $morningSales->sum('total_price');

                                                        // Update cumulative totals
                                                        $grandSaleTotal += $saleTotal;
                                                        $grandSalePriceTotal += $saleTotalPrice;

                                                    @endphp
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $date->format('Y-m-d') }}</td>
                                                        <td>{{ $saleTotal }} Liters</td>
                                                        <td>{{ $saleTotalPrice }} ৳</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2" class="text-center"><strong>মোট</strong></td>
                                                    <td><strong>{{ $grandSaleTotal }} Liters</strong></td>
                                                    <td><strong>{{ $grandSalePriceTotal }} ৳</strong></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                        </div>
                        @endif



                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function printCardBody() {
            const printContent = document.getElementById('printSection').innerHTML;
            const originalContent = document.body.innerHTML;
            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
        }
    </script>
@endsection
