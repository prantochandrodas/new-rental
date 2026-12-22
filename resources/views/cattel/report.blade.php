@extends('layouts.app')

@section('content')
    <div class="container mt-2" style="max-width:100%!important;">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">গবাদি পশু রিপোর্ট</h3>

                            <div>
                                @if ($cattel)
                                    <button onclick="window.print()" class="btn btn-outline-dark me-2">
                                        🖨️ প্রিন্ট
                                    </button>
                                @endif

                                <button class="btn btn-success" onclick="window.history.back();">
                                    পিছনে
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body" style="padding:20px!important">

                        {{-- ================= Filter Form ================= --}}
                        <form method="POST" action="{{ route('cattel-report') }}" class="no-print">
                            @csrf
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">গবাদি পশুর কোড</label>
                                    <input type="text" name="cattel_code" class="form-control" id="cattel_code"
                                        placeholder="CATTEL-0001" value="{{ request('cattel_code') }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">শুরুর তারিখ</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control"
                                        value="{{ request('start_date') }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">শেষ তারিখ</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control"
                                        value="{{ request('end_date') }}">
                                </div>

                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        রিপোর্ট দেখুন
                                    </button>
                                </div>
                            </div>
                        </form>
                        {{-- ================= End Filter Form ================= --}}

                        {{-- ================= Report Section ================= --}}
                        @if ($cattel)
                            {{-- Report Header --}}
                            <div class="text-center mb-4">
                                <h2 class="fw-bold">গবাদি পশু রিপোর্ট</h2>
                                <p class="mb-0">ফার্ম / প্রতিষ্ঠান নাম</p>
                                <small>
                                    রিপোর্ট তৈরির তারিখ :
                                    {{ now()->format('d-m-Y') }}
                                </small>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="report-hedding">গবাদি পশুর তথ্য</h4>
                                    {{-- Cattle Information Report --}}
                                    <table class="table table-bordered report-table">
                                        <tr class="table-secondary">
                                            <th width="35%">বিবরণ</th>
                                            <th>তথ্য</th>
                                        </tr>

                                        <tr>
                                            <td>গবাদি পশুর কোড</td>
                                            <td>{{ $cattel->code }}</td>
                                        </tr>

                                        <tr>
                                            <td>লিঙ্গ / প্রকার</td>
                                            <td>{{ $cattel->category->name ?? '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td>জাত</td>
                                            <td>{{ $cattel->breed->name ?? '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td>জন্ম তারিখ</td>
                                            <td>{{ $cattel->date_of_birth ?? '-' }}</td>
                                        </tr>

                                        <tr>
                                            <td>ক্রয়ের তারিখ</td>
                                            <td>
                                                {{ $cattel->purchase_date ? \Carbon\Carbon::parse($cattel->purchase_date)->format('d-m-Y') : '-' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>স্ট্যাটাস</td>
                                            <td>
                                                @if ($cattel->status == 1)
                                                    <span class="badge bg-success">সক্রিয়</span>
                                                @else
                                                    <span class="badge bg-danger">নিষ্ক্রিয়</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                @if ($cattelChilds->count() > 0)
                                    <div class="col-md-6">
                                        <h4 class="report-hedding">গবাদি পশুর বাচ্চার তথ্য</h4>
                                        <table class="table table-bordered report-table">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>পশুর কোড</th>
                                                    <th>বীজ নং</th>
                                                    <th>ষাঁড়ের নাম</th>
                                                    <th>জন্ম তারিখ</th>
                                                    <th>ওজন</th>
                                                    <th>পশুর রং</th>
                                                    <th>মায়ের বিবরণ</th>
                                                    <th>স্ট্যাটাস</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($cattelChilds as $item)
                                                    <tr>
                                                        <td>{{ $item->code ?? '-' }}</td>
                                                        <td>{{ $item->insemination->qunick_no ?? '-' }}</td>
                                                        <td>{{ $item->insemination->bull_name ?? '-' }}</td>
                                                        <td>{{ $item->birth_date }}</td>
                                                        <td>{{ $item->weight }}</td>
                                                        <td>{{ $item->color }}</td>
                                                        <td>{{ $item->mother_details }}</td>
                                                        <td>
                                                            @if ($item->status == 1)
                                                                <span class="badge bg-success">Active</span>
                                                            @else
                                                                <span class="badge bg-danger">Inactive</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                @if (!empty($lactationReports))
                                    <div class="col-md-6">
                                        <h4 class="report-hedding">ল্যাকটেশন রিপোর্ট</h4>

                                        <table class="table table-bordered report-table">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>ল্যাকটেশন নং</th>
                                                    <th>শুরুর তারিখ</th>
                                                    <th>শেষ তারিখ</th>
                                                    <th>স্ট্যাটাস</th>
                                                    <th>মোট দুধ উৎপাদন (লিটার)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($lactationReports as $item)
                                                    <tr>
                                                        <td>{{ $item['lactation']->lactation_no }}</td>
                                                        <td>{{ $item['lactation']->start_date }}</td>
                                                        <td>{{ $item['lactation']->end_date ?? date('Y-m-d') }}</td>
                                                        <td>
                                                            @if ($item['lactation']->status == 1)
                                                                <span class="badge bg-success">Active</span>
                                                            @else
                                                                <span class="badge bg-danger">Closed</span>
                                                            @endif
                                                        </td>
                                                        <td class="fw-bold">
                                                            {{ $item['total_milk'] }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                @if ($cattelHeatRecord->count() > 0)
                                    <div class="col-md-6">
                                        <h4 class="report-hedding">গবাদি পশুর বীজ ও হিট তথ্য</h4>

                                        <table class="table table-bordered report-table">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>তারিখ</th>
                                                    <th>হিট নং</th>
                                                    <th>বীজ নং</th>
                                                    <th>বীজ প্রদান তারিখ</th>
                                                    <th>ডেলিভারি তারিখ</th>
                                                    <th>গর্ভপাত তারিখ</th>
                                                    <th>স্ট্যাটাস</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($cattelHeatRecord as $heat)
                                                    @php
                                                        $inseminationCount = $heat->inseminations->count();
                                                    @endphp

                                                    @foreach ($heat->inseminations as $key => $insemination)
                                                        <tr>
                                                            @if ($key == 0)
                                                                <td rowspan="{{ $inseminationCount }}">
                                                                    {{ \Carbon\Carbon::parse($heat->date)->format('d-m-Y') }}
                                                                </td>
                                                                <td rowspan="{{ $inseminationCount }}">
                                                                    {{ $heat->heat_no }}
                                                                </td>
                                                            @endif

                                                            <td>{{ $insemination->qunick_no }}</td>
                                                            <td>{{ $insemination->date }}</td>
                                                            <td>{{ $insemination->delivery_date }}</td>
                                                            <td>{{ $insemination->miscarriage_date }}</td>
                                                            <td>
                                                                @if ($insemination->status == 1)
                                                                    <span class="badge bg-warning">Pending</span>
                                                                @elseif ($insemination->status == 2)
                                                                    <span class="badge bg-info">Pregnancy
                                                                        Confirmed</span>
                                                                @elseif ($insemination->status == 3)
                                                                    <span class="badge bg-danger">Miscarriage</span>
                                                                @elseif ($insemination->status == 4)
                                                                    <span class="badge bg-success">Delivered</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                {{-- ================= Milk production summary (combined + amount) ================= --}}
                                @if ($milkProductionRecord && $milkProductionRecord->first_date)
                                    <div class="col-md-6">
                                        <h4 class="report-hedding">
                                            দুধ উৎপাদন সারসংক্ষেপ
                                            <small>
                                                ({{ \Carbon\Carbon::parse($milkProductionRecord->first_date)->format('d M Y') }}
                                                থেকে
                                                {{ \Carbon\Carbon::parse($milkProductionRecord->last_date)->format('d M Y') }})
                                            </small>
                                        </h4>

                                        <table class="table table-bordered report-table">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>বিবরণ</th>
                                                    <th>পরিমাণ</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td>মোট দুধ উৎপাদন (সকাল + বিকাল + রাত)</td>
                                                    <td>{{ number_format($totalMilk, 2) }} লিটার</td>
                                                </tr>
                                                <tr>
                                                    <td>প্রতি লিটার দুধের বিক্রয় মূল্য</td>
                                                    <td>{{ number_format($milkSaleRate, 2) }} টাকা</td>
                                                </tr>
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th>মোট দুধ উৎপাদনের মূল্য</th>
                                                    <th>{{ number_format($totalMilkAmount, 2) }} টাকা</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif

                                @if ($vaccineRecords->count() > 0)
                                    <div class="col-md-6">
                                        <h4 class="report-hedding">ভ্যাকসিন ব্যবহারের তথ্য</h4>
                                        <table class="table table-bordered report-table">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>ব্যবহারের তারিখ</th>
                                                    <th>ভ্যাকসিনের নাম</th>
                                                    <th>ব্যবহৃত পরিমাণ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($vaccineRecords as $vaccine)
                                                    <tr>
                                                        <td>{{ $vaccine->date ?? '' }}</td>
                                                        <td>{{ $vaccine->item->name ?? '' }}</td>
                                                        <td>{{ $vaccine->quantity ?? '' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                @if (!empty($foods))
                                    <div class="col-md-6">
                                        <h4 class="report-hedding">খাদ্য প্রদান তথ্য</h4>
                                        <table class="table table-bordered report-table">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>খাদ্যের নাম</th>
                                                    <th>ব্যবহৃত পরিমাণ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($foods as $food)
                                                    <tr>
                                                        <td>{{ $food['food']->name ?? '-' }}</td>
                                                        <td>{{ $food['used_quantity'] ?? 0 }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>

                        @endif
                        {{-- ================= End Report Section ================= --}}

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#cattel_code').on('input', function() {

                let cattel_code = $(this).val();
                if (cattel_code != '') {
                    $.ajax({
                        url: "{{ route('get-cattel-by-code') }}",
                        type: "GET",
                        data: {
                            cattel_code: cattel_code
                        },
                        success: function(response) {

                            if (response.status) {
                                $('#start_date').val(response.purchase_date);
                                $('#end_date').val('{{ date('Y-m-d') }}');
                            } else {
                                $('#start_date').val('');
                                $('#end_date').val('');
                            }

                        }
                    })
                }
            })
        });
    </script>
@endsection

@push('style_css')
    <style>
        /* Table spacing */
        .report-hedding {
            font-size: 15px;
            font-weight: bold;
        }

        .report-table {
            width: 100% !important;
            margin: 10px 0 !important;
            table-layout: auto;
        }

        .report-table th,
        .report-table td {
            padding: 4px;
            font-size: 13px;
        }

        @media print {

            .no-print,
            button {
                display: none !important;
            }

            body {
                background: #fff !important;
            }

            .card {
                border: none !important;
            }
        }
    </style>
@endpush
