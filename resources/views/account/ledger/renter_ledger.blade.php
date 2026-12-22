@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                বাসিন্দা লেজার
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

                    </div> <!-- /.card-body -->

                    <div class="card-body p-3">
                        <form id="renter-ledger-form" action="{{ route('renter-ledger') }}" method="POST">
                            @csrf
                            <div class="row pb-3">
                                <div class="col-lg-2 my-2">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="property_id">সম্পত্তি</label>
                                        <select class="form-control input-div-height" name="property_id"
                                            id="filter_property">
                                            <option value="">একটি নির্বাচন করুন</option>
                                            @foreach ($properties as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('property_id', request('property_id')) == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="floor_id">ফ্লোর</label>
                                        <select class="form-control input-div-height" name="floor_id" id="filter_floor">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="unit_id">ইউনিট</label>
                                        <select class="form-control input-div-height" name="unit_id" id="filter_unit">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="renter_id"> বাসিন্দা</label>
                                        <select name="renter_id" id="renter_id" class="form-control input-div-height">
                                            <option value="">বাসিন্দা নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 my-2">
                                    <div class="input-parent-div">
                                        <div class="input-parent-div">
                                            <label class="input-label-div" for="start_date">শুরুর তারিখ</label>
                                            <input type="date" class="form-control input-div-height" name="start_date"
                                                id="start_date" value="{{ $start_date ?? date('Y-m-d') }}" />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-2 my-2">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="end_date">শেষ তারিখ</label>
                                        <input type="date" class="form-control input-div-height" name="end_date"
                                            id="end_date" value="{{ $end_date ?? date('Y-m-d') }}" />
                                    </div>

                                </div>



                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block" onclick="viewLedger();">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="wrapper">

    </div>
    @if ($renter_id != null)
        <div class="row">
            <div class="col-md-12 text-right">
                @php $date = date('d/m/Y'); @endphp
                <button
                    class="mt-2 col-sm-1 btn btn-warning "onClick="document.title = '{{ $company_name }}-Daily Ledger-{{ $date }}'; printArea('printableArea');"
                    style="margin-right:100px"><i class="fa fa-print" aria-hidden="true"></i> Print</button>
            </div>
        </div>
        <div id="printableArea">
            <div class="container" style="margin-top: 80px" id="main-table">

                <div class="row text-center">
                    <div class="col-sm-12">
                        <h2>{{ $company_name }}</h2>
                        <h5><strong> বাসিন্দার লেজার রিপোর্ট</strong></h5>
                        <h6>{{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</h6>
                    </div>
                </div>
                <div class="row" style="margin-top: 20px">
                    <div class="col-sm-12">

                        {{-- <table class="table table-bordered">
                            <thead class="">
                                <tr>
                                    <th>তারিখ</th>
                                    <th>বিবরণ</th>
                                    <th>গ্রহণ</th>
                                    <th>ভাউচার নং</th>
                                    <th>পেমেন্ট</th>
                                    <th>ভাউচার নং</th>
                                    <th>ব্যালেন্স </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                    $total_expense = 0;
                                    $total_receive = 0;
                                    $final_total = 0;
                                    $advanceTotal = 0;
                                @endphp
                                @if ($prev_balance)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($start_date)) }}</td>
                                        <td>
                                            Renter Previous Due
                                            {{ date('d/m/Y', strtotime($formattedPreviousDate)) }}</td>
                                        <td class="text-right">{{ $prev_balance }}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">@php
                                            $total += $prev_balance;
                                            $total_receive += $prev_balance;
                                        @endphp {{ $total }}</td>
                                    </tr>
                                @endif
                                @if ($renter_advance_amount)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($start_date)) }}</td>
                                        <td>Advance amount </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">{{ $renter_advance_amount }}</td>
                                        <td></td>
                                        <td class="text-right">@php
                                            $total -= $renter_advance_amount;
                                            $total_expense += $renter_advance_amount;
                                        @endphp {{ $total }}</td>
                                    </tr>
                                @endif
                                @if ($rental_bill)
                                    @foreach ($rental_bill as $income)
                                        <tr>
                                            <td>{{ date('d/m/Y', strtotime($income->bill_date)) }}</td>
                                            <td>Rent Amount</td>
                                            <td class="text-right">{{ $income->total_amount }}</td>
                                            <td class="text-right">{{ $income->invoice_no ? $income->invoice_no : '' }}
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right">@php
                                                $total += $income->total_amount;
                                                $total_receive += $income->total_amount;
                                            @endphp {{ $total }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                                @if ($rental_incomes)
                                    @foreach ($rental_incomes as $payment)
                                        <tr>
                                            <td>{{ date('d/m/Y', strtotime($payment->date)) }}</td>
                                            <td>Rent Payment</td>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right">{{ $payment->amount }}</td>
                                            <td class="text-right">{{ $payment->bill ? $payment->bill->invoice_no : '' }}
                                            <td class="text-right">@php
                                                $total -= $payment->amount;
                                                $total_expense += $payment->amount;
                                            @endphp {{ $total }}</td>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th class="text-right">{{ $total_receive }}</th>
                                    <th></th>
                                    <th class="text-right">{{ $total_expense }}</th>
                                    <th></th>
                                    <th class="text-right">{{ $total }}</th>
                                </tr>
                            </tfoot>

                        </table>
                        <table class="table table-bordered col-sm-6"
                            style="margin-top: 50px; margin-bottom:10px;margin-left:50%;">
                            <thead>
                                <tr>
                                    <th colspan="2" class="text-right">মোট বিল</th>
                                    <th class="text-right">{{ $total_receive }}</th>
                                </tr>
                                <tr>
                                    <th colspan="2" class="text-right">মোট পেমেন্ট</th>
                                    <th class="text-right">{{ $total_expense }}</th>
                                </tr>
                                <tr>
                                    <th colspan="2" class="text-right">বকেয়া ব্যালেন্স</th>
                                    <th class="text-right">{{ $total }}</th>
                                </tr>


                            </thead>
                        </table> --}}

                        <div class="d-flex">
                            <table class="table" style="margin-right: 60px">
                                <thead class="">
                                    <tr style="border: none">
                                        <th colspan="2" class="text-center">Monthly Rent Due</th>
                                        {{-- <th colspan="2" class="text-center">Cash-out Flow (Expense)</th> --}}
                                    </tr>
                                </thead>
                                <tbody style="border: 1px solid #d3d3d3">
                                    @php
                                        $total = 0;
                                        $income_subtotal = 0;
                                        $total_expense = 0;
                                        $total_receive = 0;
                                        $final_total = 0;
                                    @endphp
                                    <tr style="background: #d3d3d3">
                                        <td>
                                            <strong style="font-size: 14px">GL Account Head</strong>
                                        </td>
                                        <td class="text-right"><strong>Amount</strong> </td>

                                    </tr>
                                    <tr>
                                        <td>
                                            <strong style="font-size: 14px">Opening Balance</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">
                                            <strong style="font-size: 14px"> Renter Previous Due</strong>
                                        </td>
                                        <td style="border: none" class="text-right">{{ $prev_balance }}</td>
                                    </tr>
                                    <tr style="margin:10px 0px;">
                                        <td style="border: none">
                                            <p style="border-bottom:1px solid black!important;"></p>
                                        </td>
                                        <td style="border: none"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none"></td>
                                        <td style="border: none"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none"></td>
                                        <td style="border: none"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">
                                            <strong style="font-size: 14px">Total Opening Balance</strong>
                                        </td>
                                        <td class="text-right" style="border: none">{{ $prev_balance }}</td>
                                        @php
                                            $total += $prev_balance;
                                            $total_receive += $prev_balance;
                                        @endphp
                                    </tr>


                                    @if (count($rental_bill) != 0)
                                        @foreach ($rental_bill as $item)
                                            <tr>
                                                <td style="border: none"><strong>
                                                        {{ \Carbon\Carbon::parse($item->month)->format('F Y') }} rent
                                                        due</strong>
                                                </td>
                                                <td style="border: none" class="text-right">
                                                    {{ $item->total_amount }}</td>
                                                @php
                                                    $total += $item->total_amount;
                                                    $total_receive += $item->total_amount;
                                                    $income_subtotal += $item->total_amount;
                                                @endphp
                                            </tr>
                                        @endforeach
                                    @endif


                                    <tr style="margin:10px 0px;">
                                        <td style="border: none">
                                            <p style="border-bottom:1px solid black!important;"></p>
                                        </td>
                                        <td style="border: none"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">
                                            <strong style="font-size: 14px">Rent due Subtotal</strong>
                                        </td>
                                        <td style="border: none" class="text-right">{{ $income_subtotal }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: none">
                                            <strong style="font-size: 14px">Total Rent due</strong>
                                        </td>
                                        <td style="border: none" class="text-right">{{ $total_receive }}</td>
                                    </tr>

                                </tbody>

                            </table>
                            <table class="table">
                                <thead class="">
                                    <tr>
                                        {{-- <th colspan="2" class="text-center">Cash-in Flow (Income)</th> --}}
                                        <th colspan="2" class="text-center">Rent payment</th>
                                    </tr>
                                </thead>
                                <tbody style="border: 1px solid #d3d3d3">

                                    <tr style="background: #d3d3d3">
                                        <td>
                                            <strong style="font-size: 14px">GL Account Head</strong>
                                        </td>
                                        <td class="text-right"> <strong>Amount</strong> </td>

                                    </tr>

                                    @if ($advance_amount)
                                        <tr>
                                            <td style="border: none"><strong>
                                                    Advance Amount</strong>
                                            </td>
                                            <td style="border: none" class="text-right">
                                                {{ $advance_amount - $rental_incomes->sum('advance_deduction') - $prev_rental_deduction }}
                                            </td>

                                        </tr>
                                    @endif
                                    <tr>
                                        <td style="border: none"><strong>Rental payment Description</strong> </td>
                                    </tr>

                                    @foreach ($rental_incomes as $item)
                                        @php
                                            $normalPayment = $item->amount;
                                            $advanceDeduction = $item->advance_deduction;
                                            $totalRentPayment = $item->amount + $item->advance_deduction;
                                        @endphp
                                        <tr>
                                            <td style="border: none">
                                                <strong>

                                                    {{-- Rent payment - --}}
                                                    {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }} Rent Payment
                                                </strong>
                                            </td>
                                            <td style="border: none" class="text-right">{{ $normalPayment }} </td>
                                            @php
                                                $total -= $normalPayment;
                                                $total_expense += $normalPayment;
                                            @endphp
                                        </tr>
                                        <tr>
                                            <td style="border: none">
                                                <strong>

                                                    {{-- Rent payment - --}}
                                                    {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }} Advance
                                                    Deduction
                                                </strong>
                                            </td>
                                            <td style="border: none" class="text-right">{{ $advanceDeduction }} </td>
                                            @php
                                                $total -= $advanceDeduction;
                                                $total_expense += $advanceDeduction;
                                            @endphp
                                        </tr>
                                    @endforeach

                                    <tr style="margin:10px 0px;">
                                        <td style="border: none">
                                            <p style="border-bottom:1px solid black!important;"></p>
                                        </td>
                                        <td style="border: none"></td>
                                    </tr>

                                    <tr>
                                        <td style="border: none"><strong>Total Payment</strong></td>
                                        <td style="border: none" class="text-right">{{ $total_expense }}</td>
                                    </tr>
                                    <tr style="margin:10px 0px;">
                                        <td style="border: none">
                                            <p style="border-bottom:1px solid black!important;"></p>
                                        </td>
                                        <td style="border: none"></td>
                                    </tr>
                                    <tr>
                                        <td style="border: none"><strong>Current Due</strong></td>
                                        <td style="border: none" class="text-right">{{ $total }}</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>


                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-sm-4">
                        <p>প্রস্তুত করেছেন</p>
                    </div>
                    <div class="col-sm-4">
                        <p>পরীক্ষা করেছেন</p>
                    </div>
                    <div class="col-sm-4">
                        <p>অনুমোদন করেছেন</p>
                    </div>
                </div>



            </div>
        </div>
    @endif
@endsection

{{-- <script>
    function viewLedger() {
        $('#main-table').hide();
        $('.btn-warning').hide();
        var renter_id = document.getElementById('renter_id').value;
        var start_date = document.getElementById('start_date').value;
        var end_date = document.getElementById('end_date').value;
        var url = "{{ route('renter-ledger') }}"

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                start_date,
                end_date,
                renter_id
            },
            success: function(data) {
                $('#wrapper').html(data);
            }
        });
    }
</script> --}}

<script>
    function printArea(divId) {
        var printContents = document.getElementById(divId).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;
    }
</script>
@push('script_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(".chosen-select").chosen();
    </script>

    <script>
        $(document).ready(function() {
            $('#filter_property').on('change', function() {
                let propertyId = $(this).val();
                let selectedFloorId =
                    "{{ old('floor_id', request('floor_id')) }}"; // Preselected value for floor
                if (propertyId) {
                    $.ajax({
                        url: '/get-floors-by-property/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#filter_floor').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.floors, function(key, value) {
                                let isSelected = selectedFloorId == value.id ?
                                    'selected' : '';
                                $('#filter_floor').append('<option value="' + value.id +
                                    '" ' + isSelected + '>' + value.floor_name +
                                    '</option>');
                            });
                            $('#filter_floor').trigger(
                                'change'); // Optional: Trigger change if needed
                        }
                    });
                } else {
                    $('#filter_floor').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                    $('#filer_unit_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });

            // When Property is selected

            if ($('#filter_property').val()) {
                $('#filter_property').trigger('change');
            }
            // When Floor is selected
            $('#filter_floor').on('change', function() {
                let floorId = $(this).val();
                let propertyId = $('#property_id').val();
                let selectedUnitId = "{{ old('unit_id', request('unit_id')) }}";
                if (floorId) {
                    $.ajax({
                        url: '/get-units-by-floor/' + floorId + '/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#filter_unit').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.units, function(key, value) {
                                let isSelected = selectedUnitId == value.id ?
                                    'selected' : '';
                                $('#filter_unit').append('<option value="' + value.id +
                                    '" ' + isSelected + '>' + value.unit_name +
                                    '</option>');
                                $('#filter_unit').trigger('change');

                            });
                        }
                    });
                } else {
                    $('#filter_unit').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });

            $('#filter_unit').on('change', function() {

                let unitId = $(this).val();

                let propertyId = $('#filter_property').val();
                let floorId = $('#filter_floor').val();
                let selectedRenterId = "{{ old('renter_id', request('renter_id')) }}";

                if (unitId) {
                    $.ajax({
                        url: '/get-renter/' + unitId + '/' + floorId + '/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#renter_id').empty().append(
                                '<option value="">বাসিন্দা নির্বাচন করুন</option>');
                            // console.log(data);
                            $.each(data.renter, function(key, value) {
                                let isSelected = selectedRenterId == value.id ?
                                    'selected' : '';
                                $('#renter_id').append('<option value="' + value
                                    .id +
                                    '" ' + isSelected + '>' + value.name +
                                    '</option>');
                            });
                        }
                    });
                } else {
                    $('#renter_id').empty().append('<option value="">বাসিন্দা নির্বাচন করুন</option>');
                }
            });

            $('#renter-ledger-form').submit(function(event) {
                var renterId = $('#renter_id').val();

                if (!renterId) {
                    alert('অনুগ্রহ করে একটি বাসিন্দা নির্বাচন করুন!');
                    event.preventDefault();
                }
            });
        });
    </script>
@endpush
