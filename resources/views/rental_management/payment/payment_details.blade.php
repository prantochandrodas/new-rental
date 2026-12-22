@extends('layouts.app')
<style>
    .contain {
        max-width: 900px !important;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
        background-color: #f9f9f9;
        /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); */
    }

    .styled-table thead tr {
        background-color: #4CAF50;
        color: white;
        text-align: center;
    }

    .styled-table th,
    .styled-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
    }

    .styled-table tbody tr {
        transition: background-color 0.3s ease;
    }

    .styled-table tbody tr:nth-of-type(even) {
        background-color: #f3f3f3;
    }

    .styled-table tbody tr:hover {
        background-color: #f1f1f1;
    }

    .styled-table th {
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .styled-table td {
        text-align: center;
    }

    @media (max-width: 768px) {
        .styled-table {
            font-size: 14px;
        }

        .styled-table th,
        .styled-table td {
            padding: 10px;
        }
    }
</style>
@section('content')
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #d4edda;">
                    <h5 class="modal-title text-center" id="successModalLabel" style="font-weight: bold; color: #155724;">
                        Success!
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #155724;">
                    {{ session('modal_message') }}
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                পেমেন্টের বিবরণ
                            </h3>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('rental-payment') }}" class="btn btn-success mr-3">
                                    বিল গ্রহণ করুন
                                </a>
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

                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        <form action="{{ route('rental-payment-details') }}" method="POST">
                            @csrf
                            <div class="row pb-3">


                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="property_id">সম্পত্তি</label>
                                    <select class="form-control input-div-height" name="property_id" id="filter_property">
                                        <option value="">সম্পত্তি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('property_id', request('property_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="floor_id">ফ্লোর</label>
                                    <select class="form-control input-div-height" name="floor_id" id="filter_floor">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="unit_id">ইউনিট</label>
                                    <select class="form-control input-div-height" name="unit_id" id="filter_unit">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>

                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="renter_id">বাসিন্দা</label>
                                    <select class="form-control input-div-height" name="renter_id" id="filter_renter">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>

                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="status">পেমেন্ট স্ট্যাটাস</label>
                                    <select class="form-control input-div-height" name="status">
                                        <option value="">পেমেন্ট স্ট্যাটাস নির্বাচন করুন</option>
                                        <option value="1"
                                            {{ old('status', request('status')) == 1 ? 'selected' : '' }}>Approved
                                        </option>
                                        <option value="2"
                                            {{ old('status', request('status')) == 2 ? 'selected' : '' }}>Pending</option>
                                        <option value="3"
                                            {{ old('status', request('status')) == 3 ? 'selected' : '' }}>Cancelled
                                        </option>
                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="start_date">শুরুর তারিখ</label>
                                    <input value="{{ old('start_date', request('start_date')) }}" type="date"
                                        class="form-control input-div-height" name="start_date" />

                                </div>
                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="end_date">শেষ তারিখ</label>
                                    <input value="{{ old('end_date', request('end_date')) }}" type="date"
                                        class="form-control input-div-height" name="end_date" />
                                </div>


                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>

                            </div>
                        </form>
                        <div class="col-lg-2 mb-3 d-flex align-items-end">
                            <form id="printForm" action="{{ url('rental-payment-details-print') }}" method="POST"
                                style="display: none;">
                                @csrf
                                <input type="hidden" name="property_id" value="{{ request()->get('property_id') }}">
                                <input type="hidden" name="unit_id" value="{{ request()->get('unit_id') }}">
                                <input type="hidden" name="floor_id" value="{{ request()->get('floor_id') }}">
                                <input type="hidden" name="renter_id" value="{{ request()->get('renter_id') }}">
                                <input type="hidden" name="type" value="{{ request()->get('type') }}">
                                <input type="hidden" name="status" value="{{ request()->get('status') }}">
                                <input type="hidden" name="start_date" value="{{ request()->get('start_date') }}">
                                <input type="hidden" name="end_date" value="{{ request()->get('end_date') }}">
                            </form>

                            <a href="javascript:void(0)" onclick="document.getElementById('printForm').submit()"
                                class="btn btn-warning float-end ">
                                <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                            </a>
                        </div>

                        <div class="row">
                            <div class="col-12 text-right">


                            </div>
                        </div>
                        <div class="row">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">ক্র/নং</th>
                                        <th class="text-center">রিসিপ্ট নং</th>
                                        <th class="text-center">সম্পত্তি</th>
                                        <th class="text-center">ফ্লোর</th>
                                        <th class="text-center">ইউনিট</th>
                                        <th class="text-center">বাসিন্দা</th>
                                        {{-- <th class="text-center">সম্পত্তি</th>
                                        {{-- <th class="text-center">পেমেন্ট তহবিল</th> --}}
                                        {{-- <th class="text-center">পেমেন্টের ধরণ</th> --}}
                                        <th class="text-center">পেমেন্টের তারিখ</th>
                                        {{-- <th class="text-center">ব্যাংকের নাম</th> --}}
                                        {{-- <th class="text-center">ব্যাংক অ্যাকাউন্ট নম্বর</th> --}}
                                        <th class="text-center">অগ্রিম কর্তন</th>
                                        <th class="text-center">পরিশোধ পরিমাণ</th>
                                        <th class="text-center">মোট পরিশোধ</th>
                                        <th class="text-center">অ্যাকশন</th>

                                        <th class="text-center">স্ট্যাটাস</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $serial = ($payment_data->currentPage() - 1) * $payment_data->perPage();
                                        $total_advance = 0;
                                        $total_amount = 0;
                                        $finalTotal_paid = 0;
                                        $total_paid = 0;
                                    @endphp
                                    @foreach ($payment_data as $p)
                                        @php
                                            $advance = $p->advance_deduction ?? 0;
                                            $amount = $p->amount;
                                            $paid = $amount + $advance;

                                            $total_advance += $advance;
                                            $finalTotal_paid += $amount;
                                            $total_paid += $paid;
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ ++$serial }}</td>
                                            {{-- <td class="text-center">
                                                {{ $p->unit ? $p->unit->property->name : 'No Fund Assigned' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $p->unit ? $p->unit->floor->floor_name : 'No Fund Assigned' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $p->unit ? $p->unit->unit_name : 'No Fund Assigned' }}
                                            </td> --}}
                                            <td>{{ $p->receipt_no ?? '' }}</td>
                                            <td>{{ $p->unit?->property->name ?? '' }}</td>
                                            <td>{{ $p->unit?->floor->floor_name ?? '' }}</td>
                                            <td>{{ $p->unit?->unit_name ?? '' }}</td>
                                            <td class="text-center">
                                                {{ $p->renter ? $p->renter->name : 'No Fund Assigned' }}
                                            </td>
                                            {{-- <td class="text-center">
                                                {{ $p->fund ? $p->fund->name : 'No Fund Assigned' }}
                                            </td> --}}
                                            {{-- <td class="text-center">
                                                {{ $p->payment_type ? $p->payment_type : 'N/A' }}
                                            </td> --}}
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($p->date)->format('d F Y') }}
                                            </td>
                                            {{-- <td class="text-center">
                                                {{ $p->bank ? $p->bank->name : 'N/A' }}
                                            </td> --}}
                                            {{-- <td class="text-center">
                                                {{ $p->account ? $p->account->account_no : 'N/A' }}
                                            </td> --}}

                                            <td class="text-center">
                                                {{ $p->advance_deduction ? $p->advance_deduction : 0 }}
                                                Tk.</td>
                                            <td class="text-center">{{ $p->amount }} Tk.</td>
                                            <td class="text-center">
                                                @php
                                                    $total_amount = $p->amount + $p->advance_deduction;
                                                @endphp
                                                {{ $total_amount }} Tk.</td>
                                            <td>
                                                <a data-toggle="modal" data-target=".new-modal-{{ $p->id }}"
                                                    style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('rental_money_recipt_print', $p->id) }}"
                                                    style="padding:2px; color:white" class="btn btn-xs btn-primary mr-1"
                                                    target="_blank">
                                                    <i class="fa fa-print"></i>
                                                </a>
                                                @if ($p->attachment != null)
                                                    <a href="{{ asset('attachment/' . $p->attachment) }}" target="_blank"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fa fa-download"></i>
                                                    </a>
                                                @else
                                                    <span class="text-muted">No Attachment</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($p->payment_status == 1)
                                                    <p class="text-success">Approved</p>
                                                @elseif($p->payment_status == 2 && auth()->user()->role == 'SuperAdmin')
                                                    <a style="cursor: pointer;" data-toggle="modal"
                                                        data-target=".view-modal-{{ $p->id }}"
                                                        class="text-warning">Pending</a>
                                                @elseif($p->payment_status == 2 && auth()->user()->role == 'Admin')
                                                    <a style="cursor: pointer;" class="text-warning">Pending</a>
                                                @elseif($p->payment_status == 3)
                                                    <p class="text-danger">Cancelled</p>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right">মোট:</th>
                                        <th class="text-center">{{ $total_advance }} Tk.</th>
                                        <th class="text-center">{{ $finalTotal_paid }} Tk.</th>
                                        <th class="text-center">{{ $total_paid }} Tk.</th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="row pt-3">
                                <div class="col-lg-12">
                                    {{ $payment_data->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- View modal start --}}


    @foreach ($payment_data as $item)
        <div class="modal fade new-modal-{{ $item->id }}" id="modal-{{ $item->id }}" tabindex="-1"
            role="dialog" aria-labelledby="modalLabel-{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content custom-modal">
                    <div class="d-flex justify-content-end">

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <h5 class="mb-4 text-center">পেমেন্টের বিবরণ</h5>
                            <ul class="row ">
                                <li class="col-md-6 list-group-item"><strong>প্রপার্টি:</strong>
                                    {{ $item->unit ? $item->unit->property->name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>ফ্লোর:</strong>
                                    {{ $item->unit ? $item->unit->floor->floor_name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>ইউনিট:</strong>
                                    {{ $item->unit ? $item->unit->unit_name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>বাসিন্দা:</strong>
                                    {{ $item->renter ? $item->renter->name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>রিসিপ্ট নম্বর:</strong>
                                    {{ $item->receipt_no ?? 'No Data' }}</li>

                                <li class="col-md-6 list-group-item"><strong>পেমেন্টের তারিখ:</strong>
                                    {{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</li>
                                <li class="col-md-6 list-group-item"><strong>পেমেন্টের তহবিল:</strong>
                                    {{ $item->fund->name ?? '' }}</li>
                                @if ($item->bank_name)
                                    <li class="col-md-6 list-group-item"><strong>ব্যাংকের নাম:</strong>
                                        {{ $item->bank_name ?? '' }}</li>
                                @endif

                                @if ($item->account_no)
                                    <li class="col-md-6 list-group-item"><strong>ব্যাংক অ্যাকাউন্ট নম্বর:</strong>
                                        {{ $item->account_no ?? '' }}</li>
                                @endif
                                @if ($item->cheque_no)
                                    <li class="col-md-6 list-group-item"><strong>চেক নম্বর:</strong>
                                        {{ $item->cheque_no ?? '' }}</li>
                                @endif
                                @if ($item->cheque_issue_date)
                                    <li class="col-md-6 list-group-item"><strong>চেক ইস্যুর তারিখ :</strong>
                                        {{ \Carbon\Carbon::parse($item->cheque_issue_date)->format('d F Y') }}</li>
                                @endif
                                @php
                                    $total_amount = $item->amount + $item->advance_deduction;
                                @endphp
                                <li class="col-md-6 list-group-item"><strong>পরিমাণ:</strong> {{ $total_amount }} Tk.</li>
                            </ul>

                            <table class="styled-table" id="due-table">
                                <thead>
                                    <tr>
                                        <th>ক্র/নং</th>
                                        <th>বিল নম্বর</th>
                                        <th>মাস</th>
                                        <th>বিবরণ</th>
                                        <th>বিলের পরিমাণ</th>
                                        <th>বকেয়া পরিমাণ</th>
                                        <th>পরিশোধের পরিমান</th>
                                        {{-- <th>বর্তমান বকেয়া</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total_bill = 0; // Total bill amount
                                        $total_due = 0; // Total bill amount
                                        $total_paid = 0; // Total paid amount
                                        $total_current_due = 0; // Total current due (বর্তমান বকেয়া)
                                    @endphp

                                    @foreach ($item->details as $bill_data)
                                        @php
                                            $advanceDetuctionAmount = \App\Models\RentalPaymentDetails::where(
                                                'bill_id',
                                                $bill_data->bill_id,
                                            )
                                                ->get() // Fetch the data first
                                                ->filter(function ($detail) {
                                                    return $detail->rentalPayment &&
                                                        $detail->rentalPayment->payment_status != 3;
                                                })
                                                ->sum('advance_deduction');

                                            $paymentAmount = \App\Models\RentalPaymentDetails::where(
                                                'bill_id',
                                                $bill_data->bill_id,
                                            )
                                                ->get() // Fetch the data first
                                                ->filter(function ($detail) {
                                                    return $detail->rentalPayment &&
                                                        $detail->rentalPayment->payment_status != 3;
                                                })
                                                ->sum('paid_amount');
                                            $collectedAmount =
                                                $bill_data->bill?->total_amount -
                                                ($advanceDetuctionAmount + $paymentAmount);
                                            $total_bill += $bill_data->bill?->total_amount ?? 0;
                                            $total_due += $collectedAmount ?? 0;
                                            $total_paid += $bill_data->paid_amount ?? 0;
                                            $current_due =
                                                $bill_data->bill?->due_amount - ($bill_data->paid_amount ?? 0);
                                            $total_current_due += $current_due; // Sum up বর্তমান বকেয়া
                                        @endphp

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $bill_data->bill?->invoice_no ?? '' }}</td>
                                            <td>{{ $bill_data->bill?->month ? \Carbon\Carbon::parse($bill_data->bill?->month)->format('F Y') : '' }}
                                            </td>
                                            <td>ভাড়া বিল</td>
                                            <td>{{ number_format($bill_data->bill?->total_amount, 0) }}</td>
                                            <td>{{ number_format($collectedAmount, 0) }}</td>
                                            <td class="text-center">{{ $bill_data->paid_amount ?? 0 }}</td>
                                            {{-- <td class="text-center">{{ number_format($current_due, 0) }}</td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">মোট:</th>
                                        <th class="text-center">{{ number_format($total_bill, 0) }}</th>
                                        <th class="text-center">{{ number_format($total_due, 0) }}</th>
                                        <th class="text-center">{{ number_format($total_paid, 0) }}</th>
                                        {{-- <th class="text-center">{{ number_format($total_current_due, 0) }}</th> --}}
                                    </tr>
                                    <tr>
                                        <th colspan="8" class="text-end">
                                            মোট বিলের পরিমাণ : {{ number_format($total_bill, 0) }} <br>
                                            পরিশোধের পরিমাণ : {{ number_format($item->amount, 0) }} <br>
                                            অগ্রিম কর্তন সহ : {{ number_format($item->advance_deduction, 0) }} <br>
                                            মোট পরিশোধের পরিমাণ : {{ number_format($total_paid, 0) }} <br>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    @endforeach


    @foreach ($payment_data as $item)
        <div class="modal fade view-modal-{{ $item->id }}" id="modal-{{ $item->id }}" tabindex="-1"
            role="dialog" aria-labelledby="modalLabel-{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content custom-modal">
                    <div class="d-flex justify-content-end">

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <h5 class="mb-4 text-center">পেমেন্টের বিবরণ</h5>
                            <ul class="row ">
                                <li class="col-md-6 list-group-item"><strong>প্রপার্টি:</strong>
                                    {{ $item->unit ? $item->unit->property->name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>ফ্লোর:</strong>
                                    {{ $item->unit ? $item->unit->floor->floor_name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>ইউনিট:</strong>
                                    {{ $item->unit ? $item->unit->unit_name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>বাসিন্দা:</strong>
                                    {{ $item->renter ? $item->renter->name : 'No Data' }}</li>
                                <li class="col-md-6 list-group-item"><strong>পেমেন্টের তারিখ:</strong>
                                    {{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</li>
                                <li class="col-md-6 list-group-item"><strong>পেমেন্টের তহবিল:</strong>
                                    {{ $item->fund->name ?? '' }}</li>
                                @if ($item->bank_name)
                                    <li class="col-md-6 list-group-item"><strong>ব্যাংকের নাম:</strong>
                                        {{ $item->bank_name ?? '' }}</li>
                                @endif

                                @if ($item->account_no)
                                    <li class="col-md-6 list-group-item"><strong>ব্যাংক অ্যাকাউন্ট নম্বর:</strong>
                                        {{ $item->account_no ?? '' }}</li>
                                @endif
                                @if ($item->cheque_no)
                                    <li class="col-md-6 list-group-item"><strong>চেক নম্বর:</strong>
                                        {{ $item->cheque_no ?? '' }}</li>
                                @endif
                                @if ($item->cheque_issue_date)
                                    <li class="col-md-6 list-group-item"><strong>চেক ইস্যুর তারিখ :</strong>
                                        {{ \Carbon\Carbon::parse($item->cheque_issue_date)->format('d F Y') }}</li>
                                @endif
                                @php
                                    $total_amount = $item->amount + $item->advance_deduction;
                                @endphp
                                <li class="col-md-6 list-group-item"><strong>পরিমাণ:</strong> {{ $total_amount }} Tk.</li>
                            </ul>

                            <table class="styled-table" id="due-table">
                                <thead>
                                    <tr>
                                        <th>ক্র/নং</th>
                                        <th>বিল নম্বর</th>
                                        <th>মাস</th>
                                        <th>বিবরণ</th>
                                        <th>বিলের পরিমাণ</th>
                                        <th>বকেয়া পরিমাণ</th>
                                        <th>পরিশোধের পরিমান</th>
                                        {{-- <th>বর্তমান বকেয়া</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total_bill = 0; // Total bill amount
                                        $total_due = 0; // Total bill amount
                                        $total_paid = 0; // Total paid amount
                                        $total_current_due = 0; // Total current due (বর্তমান বকেয়া)
                                        $billAdvanceAmount = 0; // Total current due (বর্তমান বকেয়া)
                                        $billPaymentAmount = 0; // Total current due (বর্তমান বকেয়া)
                                        $billAmount = 0;
                                        $newCollectedAmount = 0;
                                    @endphp

                                    @foreach ($item->details as $bill_data)
                                        @php

                                            $billAdvanceAmount = $renterPaymentDetails
                                                ->where('bill_id', $bill_data->bill_id)
                                                ->filter(function ($detail) {
                                                    return $detail->rentalPayment &&
                                                        $detail->rentalPayment->payment_status != 3;
                                                })
                                                ->sum('advance_deduction');
                                            $billPaymentAmount = $renterPaymentDetails

                                                ->where('bill_id', $bill_data->bill_id)
                                                ->filter(function ($detail) {
                                                    return $detail->rentalPayment &&
                                                        $detail->rentalPayment->payment_status != 3;
                                                })
                                                ->sum('paid_amount');
                                            $billAmount =
                                                $bill_data->bill?->total_amount -
                                                ($billAdvanceAmount + $billPaymentAmount);
                                            $advanceDetuctionAmount = \App\Models\RentalPaymentDetails::where(
                                                'bill_id',
                                                $bill_data->bill_id,
                                            )
                                                ->get() // Fetch the data first
                                                ->filter(function ($detail) {
                                                    return $detail->rentalPayment &&
                                                        $detail->rentalPayment->payment_status != 3;
                                                })
                                                ->sum('advance_deduction');

                                            $paymentAmount = \App\Models\RentalPaymentDetails::where(
                                                'bill_id',
                                                $bill_data->bill_id,
                                            )
                                                ->get() // Fetch the data first
                                                ->filter(function ($detail) {
                                                    return $detail->rentalPayment &&
                                                        $detail->rentalPayment->payment_status != 3;
                                                })
                                                ->sum('paid_amount');
                                            $collectedAmount =
                                                $bill_data->bill?->total_amount -
                                                ($advanceDetuctionAmount + $paymentAmount);
                                            $total_bill += $billAmount ?? 0;
                                            $total_due += $collectedAmount ?? 0;
                                            $total_paid += $bill_data->paid_amount + $bill_data->advance_deduction;
                                            $current_due =
                                                $bill_data->bill?->due_amount - ($bill_data->paid_amount ?? 0);
                                            $total_current_due += $current_due; // Sum up বর্তমান বকেয়া
                                        @endphp

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $bill_data->bill?->invoice_no ?? '' }}</td>
                                            <td>{{ $bill_data->bill?->month ? \Carbon\Carbon::parse($bill_data->bill?->month)->format('F Y') : '' }}
                                            </td>
                                            <td>ভাড়া বিল</td>
                                            <td>{{ number_format($billAmount, 0) }}</td>
                                            <td>{{ number_format($collectedAmount, 0) }}</td>
                                            <td class="text-center">
                                                @php
                                                    $newCollectedAmount =
                                                        $bill_data->paid_amount + $bill_data->advance_deduction;
                                                @endphp
                                                {{ $newCollectedAmount ?? 0 }}
                                            </td>
                                            {{-- <td class="text-center">{{ number_format($current_due, 0) }}</td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">মোট:</th>
                                        <th class="text-center">{{ number_format($total_bill, 0) }}</th>
                                        <th class="text-center">{{ number_format($total_due, 0) }}</th>
                                        <th class="text-center">{{ number_format($total_paid, 0) }}</th>
                                        {{-- <th class="text-center">{{ number_format($total_current_due, 0) }}</th> --}}
                                    </tr>
                                    <tr>
                                        <th colspan="8" class="text-end">
                                            মোট বিলের পরিমাণ : {{ number_format($total_bill, 0) }} <br>
                                            বকেয়ার পরিমান : {{ number_format($total_due, 0) }} <br>
                                            পরিশোধের পরিমাণ : {{ number_format($item->amount, 0) }} <br>
                                            অগ্রিম কর্তন : {{ number_format($item->advance_deduction, 0) }} <br>
                                            মোট পরিশোধের পরিমাণ : {{ number_format($total_paid, 0) }} <br>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ route('rental-payment-status', $item->id) }}" type="button" class="btn btn-success"
                            onclick="approvePayment({{ $item->id }})">অনুমোদন </a>
                        <a href="{{ route('rental-payment-cancel', $item->id) }}" type="button" class="btn btn-danger"
                            onclick="cancelPayment({{ $item->id }})">বাতিল </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>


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
                            console.log(data);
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
                            $('#filter_renter').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');

                            $.each(data.renter, function(key, value) {

                                let isSelected = selectedRenterId == value.id ?
                                    'selected' : '';
                                $('#filter_renter').append('<option value="' + value
                                    .id +
                                    '" ' + isSelected + '>' + value.name +
                                    '</option>');
                            });
                        }
                    });
                } else {
                    $('#filter_renter').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            $('.bank').hide();
            $('.cheque').hide();
            $('.mobile').hide();
            console.log("ready!");
        });


        function checkType() {
            var fundSelect = document.getElementById("fund_id");
            var paymentTypeSelect = document.getElementById("payment_type");
            var selectedFundId = fundSelect.value;
            var paymentTypeOption = paymentTypeSelect.querySelector("option[value='Bank']");

            if (selectedFundId === "1") {
                paymentTypeOption.selected = true;
            }

            // $(".chosen-select").chosen();
        }

        function checkPaymentType() {
            var fund_id = document.getElementById('fund_id').value;
            if (fund_id == 2) {
                $('.bank').hide().removeAttr('required', true);
                $('.cheque').hide();
                $('.mobile').hide();

            }
            if (fund_id == 1) {
                $('.bank').show().prop('required', true);
                $('.cheque').show();
                $('.mobile').hide();

            }
            if (fund_id == 3) {
                $('.bank').hide().removeAttr('required', true);
                $('.cheque').hide();
                $('.mobile').show();
            }
            if (fund_id == 4) {
                $('.bank').hide().removeAttr('required', true);
                $('.cheque').hide();
                $('.mobile').hide();
            }
        }

        function filterHead(e) {
            var text = e.id;
            var id = text.replace('category-', '');
            var category_id = document.getElementById('category-' + id).value;
            if (category_id == 'new_category') {
                console.log(category_id);
                $('#head-' + id).empty().append(
                        '<option value="" disabled selected>Choose Head</option><option value="new_head">New Head</option>')
                    .trigger("chosen:updated");
            } else {
                var url = "{{ route('filter-head-data') }}";
                $.ajax({
                    type: "GET",
                    url: url,
                    data: {
                        category_id
                    },
                    success: function(data) {
                        $('#head-' + id).find('option').remove();
                        $('#head-' + id).html('');
                        $('#head-' + id).append('<option value="new_head">Choose Head</option>');
                        $('#head-' + id).append('<option value="new_head">New Head</option>');
                        $.each(data, function(key, value) {
                            $('#head-' + id).append('<option value="' + value.id + '">' + value
                                .head_name +
                                '</option>');
                        });

                        $('#head-' + id).trigger("chosen:updated");
                    },
                });
            }
        }

        function generateIncomeCode() {
            var category_id = document.getElementById('category-1').value;
            if (category_id) {
                var lastIncomeId = {{ $income_code ?? 0 }}; // Set lastExpenseId to 0 if it's not available
                var nextIncomeId = lastIncomeId + 1; // Increment last expense ID or start from 1 if no previous expenses
                var incomeCode = 'INC-' + nextIncomeId;
                document.getElementById('code_no').value = incomeCode;
            } else {
                document.getElementById('code_no').value = ''; // Reset if no category selected
            }
        }

        function filterProject() {
            var company_id = document.getElementById('company').value;
            var url = "{{ route('filter-project') }}";
            $.ajax({
                type: "GET",
                url: url,
                data: {
                    company_id
                },
                success: function(data) {
                    $('#project').find('option').remove();
                    $('#project').html('<option value="" selected >Select Project..</option>');
                    $.each(data, function(key, value) {
                        $('#project').append('<option value="' + value.id + '">' + value.name +
                            '</option>');
                    });
                    $('#project').trigger("chosen:updated");
                },
            });
        }

        function filterAccount() {
            var bank_id = document.getElementById('bank_id').value;
            var url = "{{ route('filter-account') }}";
            $.ajax({
                type: "GET",
                url: url,
                data: {
                    bank_id
                },
                success: function(data) {
                    $('#account').find('option').remove();
                    $('#account').html('<option value="">Select One</option>');
                    $.each(data, function(key, value) {
                        $('#account').append('<option value="' + value.id + '">' + value.account_no +
                            '</option>');
                    });
                    $('#account').trigger("chosen:updated");
                },
            });
        }

        function totalAmount(e) {
            var text = e.id;
            var total = 0;
            var id = text.replace('amount-', '');
            var amount = document.getElementById('amount-' + id).value;
            let total_amount = 0;
            let ajaxPromises = [];
            $('[id^="amount-"]').each(function() {
                const currentAmount = parseFloat($(this).val());
                if (currentAmount) {
                    total += currentAmount
                }
            });
            document.getElementById('total_amount').value = total;
            document.getElementById('hidden_amount').value = total;
        }

        function newCategoryAdd(e) {
            var text = e.id;
            var id = text.replace('category-', '');
            var category = document.getElementById('category-' + id).value;
            if (category == 'new_category') {
                $('#categoryAdd-' + id).append(`
                    <div class="col-lg-12">
                            <div class="form-group row pb-3 mt-3">
                                    <div class="col-lg-11">
                                        <input type="text" name="category_name" class="form-control" id="" placeholder="Enter Category Name"/>
                                        <input type="hidden" name="category_type" class="form-control" id="" value="Income"/>
                                    </div>
                                <button class="remove btn btn-danger btn-sm " style=""><i class="fa fa-times"></i></button>
                            </div>
                    </div>
            `);

                $('#categoryAdd-' + id).on('click', '.remove', function() {
                    $(this).parent().remove();
                });
            } else {
                $('#categoryAdd-' + id).hide();
            }

        }

        function newHeadAdd(e) {
            var text = e.id;
            var id = text.replace('head-', '');
            var head = document.getElementById('head-' + id).value;
            if (head == 'new_head') {
                $('#headAdd-' + id).empty().show().append(`
                    <div class="col-lg-12">
                            <div class="form-group row pb-3 mt-3">
                                    <div class="col-lg-11">
                                        <input type="text" name="head_name" class="form-control" id="" placeholder="Enter Head Name"/>
                                    </div>
                                <button class="remove btn btn-danger btn-sm  " style=""><i class="fa fa-times"></i></button>
                            </div>
                    </div>
            `);

                $('#headAdd-' + id).on('click', '.remove', function() {
                    $(this).parent().remove();
                });
            } else {
                $('#headAdd-' + id).hide();
            }

        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
@endpush
