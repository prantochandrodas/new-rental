@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <h3 class="card-title">ভ্যাকসিন প্রদান তালিকা</h3>
                    </div>

                    <div class="card-body">

                        {{-- Filter --}}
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
                                <label>গরু</label>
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
                                <label>ভ্যাকসিন</label>
                                <select name="item_id" class="form-control">
                                    <option value="">সব ভ্যাকসিন</option>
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
                        @php
                            use Carbon\Carbon;
                            $today = Carbon::today();
                        @endphp
                        {{-- Table --}}
                        <div class="text-center mb-3">
                            <h4>ভ্যাকসিন প্রদান তালিকা</h4>
                        </div>
                        {{-- <div class="text-center mb-3">
                            <h2>{{ Session::get('company_name', 'কোম্পানি নাম') }}</h2>
                            <h4>খাদ্য প্রদান তালিকা</h4>
                            <p>তারিখ: {{ $start_date }} থেকে {{ $end_date }}</p>
                        </div> --}}
                        <table class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>ক্র</th>
                                    <th>গরু</th>
                                    <th>ভ্যাকসিন</th>
                                    <th>তারিখ</th>
                                    <th>পরবর্তী প্রদান তারিখ</th>
                                    <th>পরিমাণ</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php

                                    $pageTotal = 0;
                                @endphp

                                @foreach ($vaccineRecords as $index => $record)
                                    @php
                                        $pageTotal += $record->quantity;
                                        $isReminderActive = false;

                                        /**
                                         * ✅ FINAL LOGIC (NO END DATE)
                                         * 1) latest record হতে হবে
                                         * 2) today >= reminder_apply_date
                                         */

                                        if (in_array($record->id, $latestIds) && $record->reminder_apply_date) {
                                            $start = Carbon::parse($record->reminder_apply_date)->startOfDay();

                                            if ($today->greaterThanOrEqualTo($start)) {
                                                $isReminderActive = true;
                                            }
                                        }
                                    @endphp

                                    <tr style="{{ $isReminderActive ? 'background-color:#f8d7da;' : '' }}">
                                        <td>{{ $index + 1 + ($vaccineRecords->currentPage() - 1) * $vaccineRecords->perPage() }}
                                        </td>
                                        <td>{{ $record->cattel->code ?? '' }}</td>
                                        <td>{{ $record->item->name ?? '' }}</td>
                                        <td>{{ date('d-m-Y', strtotime($record->date)) }}</td>
                                        <td>{{ date('d-m-Y', strtotime($record->next_apply_date)) }}</td>
                                        <td>{{ $record->quantity }}</td>
                                    </tr>
                                @endforeach

                                @if ($vaccineRecords->isEmpty())
                                    <tr>
                                        <td colspan="6">কোনো রেকর্ড পাওয়া যায়নি</td>
                                    </tr>
                                @endif
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="5">এই পেইজ মোট</th>
                                    <th>{{ $pageTotal }}</th>
                                </tr>
                                <tr>
                                    <th colspan="5">সর্বমোট</th>
                                    <th>{{ $total_quantity }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        {{ $vaccineRecords->links() }}


                        <div id="printArea" style="display:none;">
                            <div class="text-center mb-3">
                                <h2>{{ Session::get('company_name', 'কোম্পানি নাম') }}</h2>
                                <h4>খাদ্য প্রদান তালিকা</h4>
                                @if ($start_date && $end_date)
                                    <p>তারিখ: {{ $start_date }} থেকে {{ $end_date }}</p>
                                @endif

                            </div>
                            <table class="table table-bordered table-striped text-center">
                                <thead>
                                    <tr>
                                        <th>ক্র</th>
                                        <th>গরু</th>
                                        <th>ভ্যাকসিন</th>
                                        <th>তারিখ</th>
                                        <th>পরবর্তী প্রদান তারিখ</th>
                                        <th>পরিমাণ</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php

                                        $pageTotal = 0;
                                    @endphp

                                    @foreach ($vaccineRecordsAll as $index => $record)
                                        @php
                                            $pageTotal += $record->quantity;
                                            $isReminderActive = false;
                                            if (in_array($record->id, $latestIds) && $record->reminder_apply_date) {
                                                $start = Carbon::parse($record->reminder_apply_date)->startOfDay();

                                                if ($today->greaterThanOrEqualTo($start)) {
                                                    $isReminderActive = true;
                                                }
                                            }
                                        @endphp

                                        <tr style="{{ $isReminderActive ? 'background-color:#f8d7da;' : '' }}">
                                            <td>{{ $index + 1 + ($vaccineRecords->currentPage() - 1) * $vaccineRecords->perPage() }}
                                            </td>
                                            <td>{{ $record->cattel->code ?? '' }}</td>
                                            <td>{{ $record->item->name ?? '' }}</td>
                                            <td>{{ date('d-m-Y', strtotime($record->date)) }}</td>
                                            <td>{{ date('d-m-Y', strtotime($record->next_apply_date)) }}</td>
                                            <td>{{ $record->quantity }}</td>
                                        </tr>
                                    @endforeach

                                    @if ($vaccineRecords->isEmpty())
                                        <tr>
                                            <td colspan="6">কোনো রেকর্ড পাওয়া যায়নি</td>
                                        </tr>
                                    @endif
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="5">এই পেইজ মোট</th>
                                        <th>{{ $pageTotal }}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="5">সর্বমোট</th>
                                        <th>{{ $total_quantity }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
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
