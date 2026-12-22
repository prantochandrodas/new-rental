@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                বকেয়া বিক্রয় রিপোর্ট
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
                    <div class="card-body p-4">
                        <!-- Filter Form -->
                        <form method="GET" action="{{ route('due-sale.report') }}" class="row g-3 align-items-end mb-4"
                            id="filterForm">
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">
                                    ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                <select name="distribution_party_id" id="distribution_party_id" class="form-control">
                                    <option value="">একটি নির্বাচন করুন</option>
                                    <option value="4" {{ request('distribution_party_id') == '4' ? 'selected' : '' }}>
                                        Credit Shop Sale</option>
                                    <option value="5" {{ request('distribution_party_id') == '5' ? 'selected' : '' }}>
                                        Whole Sales</option>
                                    <option value="6" {{ request('distribution_party_id') == '6' ? 'selected' : '' }}>
                                        Daily home delivery</option>
                                </select>

                            </div>
                            <div class="col-md-3">
                                <label for="customer_id" class="form-label">
                                    ক্রেতা</label>
                                <select name="customer_id" id="customer_id" class="form-control">
                                    <option value="">একটি নির্বাচন করুন</option>
                                </select>

                            </div>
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
                            <div class="col-md-4 mt-2">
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
                            @if ($dueSalesReport !== null)
                                <div class="row text-center">
                                    <div class="col-sm-12">
                                        <h2>{{ $company_name }}</h2>
                                        @if (request()->has('distribution_party_id') && request()->distribution_party_id == 4)
                                            <h5><strong> Credit Shop Sale</strong></h5>
                                        @elseif (request()->has('distribution_party_id') && request()->distribution_party_id == 5)
                                            <h5><strong>Whole Sales</strong></h5>
                                        @elseif (request()->has('distribution_party_id') && request()->distribution_party_id == 6)
                                            <h5><strong>Daily home delivery</strong></h5>
                                        @endif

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
                                                    <th>পার্টি টাইপ</th>
                                                    <th>ক্রেতা</th>
                                                    <th>পরিমাণ</th>
                                                    <th>দর</th>
                                                    <th>টাকা</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $grandSalesTotal = 0;
                                                    $grandSalesPriceTotal = 0;
                                                    $serial = 0;
                                                @endphp
                                                {{-- @dd($saleEntries) --}}
                                                @foreach ($dueSalesReport as $item)
                                                    <tr>
                                                        @php
                                                            $price = $item->rate * $item->total_quantity;
                                                            $grandSalesTotal += $item->total_quantity;
                                                            $grandSalesPriceTotal += $price;
                                                        @endphp
                                                        <td>{{ $serial++ }}</td>
                                                        <td>{{ $item->distributor_name }}</td>
                                                        <td>{{ $item->customer_name }}</td>
                                                        <td>{{ $item->total_quantity }}</td>
                                                        <td>{{ $item->rate }}</td>
                                                        <td>{{ $price }}</td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td colspan="3" style="text-align: right"><strong>মোট</strong></td>
                                                    <td><strong>{{ $grandSalesTotal }} Liters</strong></td>
                                                    <td></td>
                                                    <td><strong>{{ $grandSalesPriceTotal }} </strong></td>

                                                </tr>
                                            </tbody>
                                            {{-- <tfoot>
                                                <tr>
                                                    <td colspan="2" style="text-align: right"><strong>মোট</strong></td>
                                                    <td><strong>{{ $grandSalesTotal }} Liters</strong></td>
                                                    <td><strong>{{ $grandSalesPriceTotal }} ৳</strong></td>

                                                </tr>
                                            </tfoot> --}}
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
    <script>
        $(document).ready(function() {
            // Form submission validation


            $('#distribution_party_id').on('change', function() {
                let typeId = $(this).val();
                let selectedFloorId =
                    "{{ old('customer_id', request('customer_id')) }}"; // Preselected value for floor
                if (typeId) {
                    $.ajax({
                        url: '/get-customer/' + typeId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#customer_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.getCustomer, function(key, value) {
                                let isSelected = selectedFloorId == value.id ?
                                    'selected' : '';
                                $('#customer_id').append('<option value="' + value.id +
                                    '" ' + isSelected + '>' + value.name +
                                    '</option>');
                            });

                        }
                    });
                } else {
                    $('#customer_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');

                }
            });
            if ($('#distribution_party_id').val()) {
                $('#distribution_party_id').trigger('change');
            }

        });
    </script>
@endsection
