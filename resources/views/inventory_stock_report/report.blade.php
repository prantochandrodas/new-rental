@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                ইনভেনটরি স্টক রিপোর্ট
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
                        <form method="GET" action="{{ route('inventory-stock.report') }}"
                            class="row g-3 align-items-end mb-4">
                            <div class="col-md-3">
                                <label class="form-label">আইটেম ক্যাটাগরি</label>
                                <select name="food_item_id" id="food_item_id" class="form-control">
                                    <option value="">Select One</option>
                                    @foreach ($itemCategories as $item)
                                        <option value="{{ $item->id }}"
                                            {{ request('food_item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="item_id" class="form-label">আইটেম</label>
                                <select name="item_id" id="item_id" class="form-control">
                                    <option value="">Select One</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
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
                            <div class="col-md-3 d-flex mt-2">
                                <button type="submit" class="btn btn-primary mr-1">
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
                            @if ($start_date && $end_date)
                                <div class="row text-center">
                                    <div class="col-sm-12">
                                        <h2>{{ $company_name }}</h2>
                                        <h5><strong> ইনভেনটরি স্টক রিপোর্ট</strong></h5>
                                        <h6>{{ date('d/m/Y', strtotime($start_date ?? '')) }} -
                                            {{ date('d/m/Y', strtotime($end_date ?? '')) }}
                                        </h6>
                                    </div>
                                </div>

                                <div class="table-responsive" id="printSection">
                                    <table class="table table-striped table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>আইটেম</th>
                                                <th>ওপেনিং স্টক</th>
                                                <th>ক্রয়কৃত স্টক</th>
                                                <th>ব্যবহৃত স্টক</th>
                                                <th>বর্তমান স্টক</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <tbody>
                                            @if (!empty($stockReports))
                                                @foreach ($stockReports as $row)
                                                    <tr>
                                                        <td>{{ $row['item_name'] }}</td>
                                                        <td>{{ $row['opening_stock'] }}</td>
                                                        <td>{{ $row['purchase'] }}</td>
                                                        <td>{{ $row['consumption'] }}</td>
                                                        <td>{{ $row['closing_stock'] }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="5" class="text-center">কোনো ডাটা পাওয়া যায়নি</td>
                                                </tr>
                                            @endif
                                        </tbody>

                                        </tbody>
                                        <tfoot>

                                        </tfoot>
                                    </table>


                                </div>
                            @endif
                        </div>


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
