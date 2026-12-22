@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                পণ্য উৎপাদন ও বিতরণ রিপোর্ট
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
                        <form method="GET" action="{{ route('production-sale.report') }}"
                            class="row g-3 align-items-end mb-4" id="filterForm">

                            <div class="col-md-3">
                                <label for="start_date" class="form-label">শুরুর তারিখ</label>
                                <input type="date" id="start_date" name="start_date" class="form-control"
                                    value="{{ request('start_date', date('Y-m-d')) }}" placeholder="Start Date">
                            </div>
                            <div class="col-md-3">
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
                                        <h5><strong>পণ্য উৎপাদন ও বিতরণ তথ্য বিবরণী</strong></h5>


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
                                                    <th>উৎপাদন</th>
                                                    <th>খামার নগদ বিক্রয় খুচরা</th>
                                                    <th>খামার নগদ বিক্রয় পাইকারি</th>
                                                    <th>নগদ বিক্রয় দোকান</th>
                                                    <th>নগদ পাইকারি বিক্রয়</th>
                                                    <th>বাকী বিক্রয় দোকান</th>
                                                    <th>পাইকারি</th>
                                                    <th>রোজ ভিত্তিক বিক্রয়</th>
                                                    <th>স্টক</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $grandProductionTotal = 0;
                                                    $grandfirmCashSaleTotal = 0;
                                                    $grandfarmCashSaleBulkTotal = 0;
                                                    $grandshopCashSaleTotal = 0;
                                                    $grandCreditSaleshopTotal = 0;
                                                    $grandwholeSalesTotal = 0;
                                                    $granddailyhomeDeliveryTotal = 0;
                                                    $grandwholeSaleCashTotal = 0;
                                                    $grandtotalStock = 0;
                                                    $totalStock = 0;
                                                @endphp
                                                {{-- @dd($firmCashSale) --}}
                                                @foreach ($dates as $date)
                                                    @php
                                                        // Filter sales for the current date
                                                        $productionEntry = $milkEntries->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $firmCashSaleEntry = $firmCashSale->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $farmCashSaleBulkEntry = $farmCashSaleBulk->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $shopCashSaleEntry = $shopCashSale->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $wholeSaleCashEntry = $wholeSaleCash->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $CreditSaleshopEntry = $CreditSaleshop->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $wholeSalesEntry = $wholeSales->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $dailyhomeDeliveryEntry = $dailyhomeDelivery->where(
                                                            'date',
                                                            $date->format('Y-m-d'),
                                                        );
                                                        $productionTotal = $productionEntry->sum('liter');
                                                        $firmCashSaleTotal = $firmCashSaleEntry->sum('quantity');
                                                        $farmCashSaleBulkTotal = $farmCashSaleBulkEntry->sum(
                                                            'quantity',
                                                        );
                                                        $shopCashSaleTotal = $shopCashSaleEntry->sum('quantity');
                                                        $wholeSaleCashTotal = $wholeSaleCashEntry->sum('quantity');
                                                        $CreditSaleshopTotal = $CreditSaleshopEntry->sum('quantity');
                                                        $wholeSalesTotal = $wholeSalesEntry->sum('quantity');
                                                        $dailyhomeDeliveryTotal = $dailyhomeDeliveryEntry->sum(
                                                            'quantity',
                                                        );
                                                        $totalStock =
                                                            $productionTotal -
                                                            $firmCashSaleTotal -
                                                            $farmCashSaleBulkTotal -
                                                            $shopCashSaleTotal -
                                                            $wholeSaleCashTotal -
                                                            $CreditSaleshopTotal -
                                                            $wholeSalesTotal -
                                                            $dailyhomeDeliveryTotal;

                                                        $grandProductionTotal += $productionTotal;
                                                        $grandfirmCashSaleTotal += $firmCashSaleTotal;
                                                        $grandfarmCashSaleBulkTotal += $farmCashSaleBulkTotal;
                                                        $grandshopCashSaleTotal += $shopCashSaleTotal;
                                                        $grandwholeSaleCashTotal += $wholeSaleCashTotal;
                                                        $grandCreditSaleshopTotal += $CreditSaleshopTotal;
                                                        $grandwholeSalesTotal += $wholeSalesTotal;
                                                        $granddailyhomeDeliveryTotal += $dailyhomeDeliveryTotal;
                                                        $grandtotalStock += $totalStock;
                                                    @endphp


                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $date->format('Y-m-d') }}</td>
                                                        <td>{{ $productionTotal }} </td>
                                                        <td>{{ $firmCashSaleTotal }} </td>
                                                        <td>{{ $farmCashSaleBulkTotal }} </td>
                                                        <td>{{ $shopCashSaleTotal }} </td>
                                                        <td>{{ $wholeSaleCashTotal }} </td>
                                                        <td>{{ $CreditSaleshopTotal }} </td>
                                                        <td>{{ $wholeSalesTotal }} </td>
                                                        <td>{{ $dailyhomeDeliveryTotal }} </td>

                                                        <td>{{ $totalStock }}</td>


                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td colspan="2" style="text-align: right"><strong>মোট</strong></td>
                                                    <td><strong>{{ $grandProductionTotal }} </strong></td>
                                                    <td><strong>{{ $grandfirmCashSaleTotal }} </strong></td>
                                                    <td><strong>{{ $grandfarmCashSaleBulkTotal }} </strong></td>
                                                    <td><strong>{{ $grandshopCashSaleTotal }} </strong></td>
                                                    <td><strong>{{ $grandwholeSaleCashTotal }} </strong></td>
                                                    <td><strong>{{ $grandCreditSaleshopTotal }} </strong></td>
                                                    <td><strong>{{ $grandwholeSalesTotal }} </strong></td>
                                                    <td><strong>{{ $granddailyhomeDeliveryTotal }} </strong></td>
                                                    <td><strong>{{ $grandtotalStock }} </strong></td>

                                                </tr>
                                            </tbody>

                                        </table>
                                    </div>



                                </div>
                            @endif
                        </div>



                        <!-- Report Table -->


                        <!-- Report Summary -->
                        {{-- <div class="row mt-4 mb-1">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded shadow-sm">
                                    <h5 class="mb-0">মোট এন্ট্রি</h5>
                                    <p class="mb-0 text-muted">{{ $milkEntries->count() }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded shadow-sm">
                                    <h5 class="mb-0 text-right">মোট সংগৃহীত দুধ</h5>
                                    <p class="mb-0 text-right text-muted">{{ $totalMilkCollected }} লিটার</p>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                    <div class="card-footer text-muted">
                        <!-- Generated on {{ now()->format('Y-m-d H:i:s') }} -->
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
