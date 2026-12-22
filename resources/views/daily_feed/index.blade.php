@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">খাদ্য প্রদান তালিকা</h3>
                    </div>

                    <div class="card-body p-3">

                        {{-- Filter Form --}}
                        <form method="GET" class="row mb-3">
                            <div class="col-md-2">
                                <label>শুরুর তারিখ</label>
                                <input type="date" name="start_date" class="form-control" value="{{ $start_date }}">
                            </div>
                            <div class="col-md-2">
                                <label>শেষ তারিখ</label>
                                <input type="date" name="end_date" class="form-control" value="{{ $end_date }}">
                            </div>
                            <div class="col-md-3">
                                <label>গরু নির্বাচন</label>
                                <select name="cattel_id" class="form-control">
                                    <option value="">সব গরু</option>
                                    @foreach ($cattels as $cattel)
                                        <option value="{{ $cattel->id }}"
                                            {{ $selected_cattel == $cattel->id ? 'selected' : '' }}>
                                            {{ $cattel->code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>ফুড আইটেম নির্বাচন</label>
                                <select name="item_id" class="form-control">
                                    <option value="">সব আইটেম</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $selected_item == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-success w-100">সার্চ</button>
                            </div>
                        </form>

                        <div class="d-flex justify-content-end mb-2">
                            <button class="btn btn-warning" onclick="printTable()">প্রিন্ট</button>
                        </div>
                        <div class="text-center mb-3">
                            <h4>খাদ্য প্রদান তালিকা</h4>
                        </div>
                        {{-- Pagination Table --}}
                        <table class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>ক্র/নং</th>
                                    <th>তারিখ</th>
                                    <th>গরুর নাম / কোড</th>
                                    <th>ফুড আইটেম</th>
                                    <th>পরিমাণ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalQty = 0; @endphp
                                @foreach ($feedRecords as $index => $record)
                                    @php
                                        $totalQty += $record->quantity;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 + ($feedRecords->currentPage() - 1) * $feedRecords->perPage() }}
                                        </td>
                                        <td>{{ date('d-m-Y', strtotime($record->date)) }}</td>
                                        <td>{{ $record->cattel->code ?? '' }}</td>
                                        <td>{{ $record->item->name ?? '' }}</td>
                                        <td>{{ $record->quantity }}</td>
                                    </tr>
                                @endforeach
                                @if ($feedRecords->isEmpty())
                                    <tr>
                                        <td colspan="5">কোনো রেকর্ড পাওয়া যায়নি।</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4">মোট</th>
                                    <th>{{ $totalQty }}</th>
                                </tr>
                                <tr>
                                    <th colspan="4">সর্বমোট</th>
                                    <th>{{ $total_quantity }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        {{ $feedRecords->links() }}

                        {{-- Hidden print table --}}
                        <div id="printArea" style="display:none;">
                            <div class="text-center mb-3">
                                <h2>{{ Session::get('company_name', 'কোম্পানি নাম') }}</h2>
                                <h4>খাদ্য প্রদান তালিকা</h4>
                                @if ($start_date && $end_date)
                                    <p>তারিখ: {{ $start_date }} থেকে {{ $end_date }}</p>
                                @endif

                            </div>
                            <table class="table table-bordered table-striped styled-table">
                                <thead>
                                    <tr>
                                        <th>ক্র/নং</th>
                                        <th>তারিখ</th>
                                        <th>গরুর নাম / কোড</th>
                                        <th>ফুড আইটেম</th>
                                        <th>পরিমাণ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalQtyPrint = 0; @endphp
                                    @foreach ($feedRecordsAll as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ date('d-m-Y', strtotime($record->date)) }}</td>
                                            <td>{{ $record->cattel->code ?? '' }}</td>
                                            <td>{{ $record->item->name ?? '' }}</td>
                                            <td>{{ $record->quantity }}</td>
                                            @php $totalQtyPrint += $record->quantity; @endphp
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">মোট</th>
                                        <th>{{ $totalQtyPrint }}</th>
                                    </tr>

                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            font-size: 14px;
            text-align: center;
        }

        .styled-table th,
        .styled-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .styled-table thead tr {
            background-color: #4CAF50;
            color: white;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        @media print {
            body {
                font-size: 16px;
                /* ফন্ট একটু বড় হবে */
            }

            #printArea table {
                width: 100%;
                border-collapse: collapse;
            }

            #printArea th,
            #printArea td {
                padding: 12px 8px;
                /* সেলগুলোর মধ্যে space বাড়ানো */
                border: 1px solid #000;
            }

            #printArea thead tr {
                background-color: #4CAF50 !important;
                color: white !important;
            }

            #printArea tbody tr:nth-of-type(even) {
                background-color: #f3f3f3 !important;
            }

            #printArea h2,
            #printArea h4,
            #printArea p {
                text-align: center;
                margin: 0 0 10px 0;
                /* হেডারের নিচে space */
            }
        }
    </style>

    <script>
        function printTable() {
            var printContents = document.getElementById('printArea').innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }
    </script>
@endsection
