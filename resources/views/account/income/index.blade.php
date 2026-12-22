@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6f7ff;
            margin: 0;
            padding: 0;
        }

        .container-voucher {
            /* width: 800px;
                                                                                                                    margin: 50px auto; */
            padding: 20px;
            /* background-color: #89d8e6; */
            /* border: 2px solid #000; */
            /* border-radius: 10px; */
        }

        .with-margin {
            margin-bottom: -8px !important;
        }

        .with-margin-address {
            margin-bottom: -1px !important;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-section .logo img {
            height: 100px;
            width: auto;
        }

        .mr-6 {
            margin-right: 16.4rem !important;
        }

        .company-info {
            text-align: center;
        }

        .company-info h1 {
            font-size: 3rem !important;
            margin: 0;
        }

        .company-info h5 {
            font-size: 16px;
            margin: 0;
        }

        .company-info h6 {
            font-size: 14px;
            margin: 0;
        }

        .voucher-show-info {
            text-align: center;
        }

        .voucher-show-info h3 {
            font-size: 18px;
            margin: 0;
        }

        .voucher-show-info h5 {
            font-size: 14px;
            margin: 0;
        }

        .voucher-info {
            display: flex;
            justify-content: end;
            margin-top: 10px;
        }

        .details-section {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .dotted-container {
            display: flex;
            align-items: center;
            font-size: 14px;
            margin: 5px 0;
        }

        .dotted-line-voucher {
            flex-grow: 1;
            border-bottom: 1px dotted #000;
            margin-left: 10px;
            padding: 0 5px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .details-table th,
        .details-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        .details-table th {
            background-color: #161616;
            color: #fff;
        }

        .amount-words {
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        .footer-section {
            display: flex;
            justify-content: space-between;
            margin-top: 21px;
        }

        .footer-box {
            text-align: center;
            font-size: 14px;
            padding-top: 20px;
            /* border-top: 1px solid #000; */
            width: 18%;
        }

        .modal-body {
            /* background-color: #89d8e6 !important; */
        }
    </style>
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
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #d4edda;">
                    <h5 class="modal-title text-center" id="errorModalLabel" style="font-weight: bold; color: #721c24;">
                        Error
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #721c24;">
                    {{ session('modal_message_error') }}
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
                        <h3 class="card-title">

                        </h3>
                    </div>
                    <div class="card-header">
                        <a class="text-end col-sm-2 btn btn-success" href="{{ route('create-income') }}">
                            <i class="fa fa-plus" aria-hidden="true"></i> আয় যোগ করুন
                        </a>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                আয় লিস্ট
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
                    <div class="card-body p-3">
                        <form action="{{ route('income-list') }}" method="get">
                            <div class="row">
                                <!-- Income Category -->
                                <div class="col-lg-3 mb-3 input-parent-div">
                                    <label for="category" class="font-weight-bold input-label-div">আয়ের ধরন</label>
                                    <select name="category" class="form-control input-div-height" id="category"
                                        onchange="filterHead(this);">
                                        <option value="">একটি নির্বাচন করুন..</option>
                                        @foreach ($categories as $v_category)
                                            <option {{ request('category') == $v_category->id ? 'selected' : '' }}
                                                value="{{ $v_category->id }}">{{ $v_category->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>


                                <!-- Income Head -->
                                <div class="col-lg-3 mb-3 input-parent-div">
                                    <label for="head" class="font-weight-bold input-label-div">আয়ের হেড</label>
                                    <select name="head" class="form-control input-div-height" id="head">
                                        <option value="">একটি নির্বাচন করুন...</option>
                                        @foreach ($head as $v_head)
                                            <option value="{{ $v_head->id }}">{{ $v_head->head_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Search For -->
                                {{-- <div class="col-lg-6 mb-3 input-parent-div">
                                    <label for="search" class="font-weight-bold input-label-div"> সার্চ ফর</label>
                                    <input type="text" name="search" class="form-control input-div-height"
                                        placeholder="কীওয়ার্ড লিখুন...">
                                </div> --}}

                                <!-- Fund -->
                                <div class="col-lg-3 mb-3 input-parent-div">
                                    <label for="fund_id" class="font-weight-bold input-label-div">ফান্ড</label>
                                    <select name="fund_id" class="form-control input-div-height">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($fund_data as $item)
                                            <option {{ request('fund_id') == $item->id ? 'selected' : '' }}
                                                value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @php
                                    $currentMonthStart = now()->startOfMonth()->toDateString();
                                    $currentMonthEnd = now()->endOfMonth()->toDateString();
                                @endphp

                                <!-- Start Date -->
                                <div class="col-lg-3 mb-3">
                                    <label for="start_date" class="font-weight-bold">শুরুর তারিখ</label>
                                    <input type="date" class="form-control" name="start_date"
                                        value="{{ old('start_date', request('start_date')) ? old('start_date', request('start_date')) : $currentMonthStart }}" />
                                </div>

                                <!-- End Date -->
                                <div class="col-lg-3 mb-3">
                                    <label for="end_date" class="font-weight-bold">শেষ তারিখ</label>
                                    <input type="date" class="form-control" name="end_date"
                                        value="{{ old('end_date', request('end_date')) ? old('end_date', request('end_date')) : $currentMonthEnd }}" />
                                </div>

                                <!-- Action Button -->
                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>

                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <a href="{{ url('income-print?category=' . request()->get('category') . '&head=' . request()->get('head') . '&search=' . request()->get('search') . '&fund_id=' . request()->get('fund_id') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                        target="_blank" class="btn btn-warning float-end">
                                        <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                    </a>
                                </div>
                                <div class="col-lg-2 mb-3 d-flex align-items-end">
                                    <a href="{{ url('income-view?category=' . request()->get('category') . '&head=' . request()->get('head') . '&search=' . request()->get('search') . '&fund_id=' . request()->get('fund_id') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                        target="_blank" class="btn btn-warning float-end">
                                        <i class="fa fa-eye" aria-hidden="true"></i> দেখুন
                                    </a>
                                </div>
                            </div>
                        </form>

                        {{-- <div class="row">
                            <div class="col-12 text-right">
                                <a href="{{ url('income-print?category=' . request()->get('category') . '&head=' . request()->get('head') . '&search=' . request()->get('search') . '&fund_id=' . request()->get('fund_id') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                    target="_blank" class="btn btn-warning float-end m-2">
                                    <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                </a>
                            </div>
                        </div> --}}
                        {{-- <div class="row">
                        <div class="col-12 text-right">
                            <a href="{{url('income-print?fund_id='.request()->get('fund_id').'&start_date='.request()->get('start_date').'&end_date='.request()->get('end_date'))}}" target="_blank" class="btn btn-warning float-end m-2">
                                <i class="fa fa-print" aria-hidden="true"></i> Print
                            </a>
                        </div>
                    </div> --}}
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="bg-info text-white">
                                <tr>
                                    <th>ক্র/নং</th>
                                    <th>তারিখ</th>
                                    <th>বিবরণ</th>
                                    {{-- <th>টাইপ</th> --}}
                                    <th>ভাউচার নম্বর</th>
                                    <th>ফান্ড</th>
                                    <th class="text-right">পরিমাণ</th>
                                    <th>সংযুক্তি</th>
                                    <th>ভিউ এবং প্রিন্ট</th>
                                    <th>এডিট</th>
                                    <th>স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                    $i = 0;
                                @endphp
                                @foreach ($income_data as $item)
                                    <tr>
                                        <!-- SL No -->
                                        <td>
                                            @php
                                                $i =
                                                    $income_data instanceof \Illuminate\Pagination\LengthAwarePaginator
                                                        ? $loop->iteration +
                                                            $income_data->perPage() * ($income_data->currentPage() - 1)
                                                        : ++$i;
                                            @endphp
                                            {{ $i }}
                                        </td>
                                        <!-- Date -->
                                        <td>{{ date('d/m/Y', strtotime($item->payment_date)) }}</td>
                                        <!-- Particulars -->
                                        @if ($item->income_type != 'opening_balance')
                                            <td>{{ $item->head ? $item->head->head_name : 'N/A' }}</td>
                                        @else
                                            <td>Opening Balance</td>
                                        @endif

                                        <!-- Type -->
                                        {{-- <td>{{ $item->payment_type }}</td> --}}
                                        <td>{{ $item->voucher_no ? $item->voucher_no : '' }}</td>
                                        <!-- Fund -->
                                        <td>{{ $item->fund->name }}</td>
                                        <!-- Amount -->
                                        <td class="text-right">Tk. {{ number_format($item->amount) }}</td>
                                        <!-- Attachment -->
                                        <td>
                                            @if ($item->attachment != null)
                                                <a href="{{ asset('attachment/' . $item->attachment) }}" target="_blank"
                                                    class="btn btn-sm btn-info">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">No Attachment</span>
                                            @endif
                                        </td>
                                        <!-- View & Print -->
                                        <td>
                                            <a data-toggle="modal" data-target="#view-modal-{{ $item->id }}"
                                                class="text-success">
                                                <i class="fa fa-eye pr-2"></i>
                                            </a>
                                            <a href="{{ route('print-voucher', $item->id) }}" target="_blank"
                                                class="text-primary">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        </td>
                                        <!-- Edit -->
                                        <td class="text-center">
                                            @if ($item->head?->head_name != 'Advance')
                                                @if ($item->status == 2)
                                                    <a href="{{ route('edit-income', $item->id) }}" class="text-primary">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endif
                                                @if (auth()->user()->role == 'SuperAdmin')
                                                    <a href="javascript:void(0);"
                                                        onclick="confirmDelete({{ $item->id }})">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </a>
                                                    {{--                                             
                                                    <a href="{{ route('income-delete', $item->id) }}"
                                                        onclick="alert('Are You Sure Want to delete this?')"><i
                                                            class="fa fa-trash text-danger" style=""></i></a> --}}
                                                @endif
                                            @endif


                                        </td>
                                        <td class="text-center">
                                            @if ($item->status == 1)
                                                <p class="text-success">Approved</p>
                                            @elseif($item->status == 2 && auth()->user()->role == 'SuperAdmin')
                                                <a style="cursor: pointer;" data-toggle="modal"
                                                    data-target=".view-modal-{{ $item->id }}"
                                                    class="text-warning">Pending</a>
                                            @elseif($item->status == 2 && auth()->user()->role == 'Admin')
                                                <a style="cursor: pointer;" class="text-warning">Pending</a>
                                            @elseif($item->status == 3)
                                                <p class="text-danger">Cancelled</p>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <!-- Expanded Row -->
                                        <td colspan="7" class="bg-light text-muted text-center">
                                            <div class="text-left d-inline-block">
                                                @if ($item->client_name)
                                                    <strong>Client Name:</strong> {{ $item->client_name }}<br>
                                                @endif
                                                @if ($item->client_id)
                                                    <strong>Client ID:</strong> {{ $item->client_id }}<br>
                                                @endif
                                                @if ($item->cheque_no)
                                                    <strong>Check Number:</strong> {{ $item->cheque_no }}<br>
                                                @endif
                                                @if ($item->cheque_issue_date)
                                                    <strong>Check Issue Date:</strong>
                                                    {{ date('d/m/Y', strtotime($item->cheque_issue_date)) }}<br>
                                                @endif
                                                @if ($item->bank)
                                                    <strong>Bank Name:</strong> {{ $item->bank->name }}<br>
                                                @endif
                                                @if ($item->account)
                                                    <strong>Bank Account Name:</strong>
                                                    {{ $item->account->account_no }}<br>
                                                    <strong>Bank Holder Name:</strong>
                                                    {{ $item->account->account_holder_name }}<br>
                                                @endif
                                            </div>
                                        </td>

                                    </tr>
                                    @php
                                        $total += $item->amount;
                                    @endphp
                                @endforeach
                                <!-- Total Row -->
                                <tr class="font-weight-bold bg-light">
                                    <td colspan="5" class="text-right">মোট:</td>
                                    <td class="text-right">Tk. {{ number_format($total) }}</td>
                                    <td colspan="4"></td>
                                </tr>
                                <tr class="font-weight-bold bg-light">
                                    <td colspan="5" class="text-right">সর্বমোট:</td>
                                    <td class="text-right">Tk. {{ $total_income }}</td>
                                    <td colspan="4"></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row pt-3">
                            <div class="col-lg-12">
                                @if ($income_data instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                    {{ $income_data->links() }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @foreach ($income_data as $item)
        <div class="modal fade view-modal-{{ $item->id }}" id="modal-{{ $item->id }}" tabindex="-1"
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
                            <h5 class="mb-4 text-center">আয়ের বিবরণ</h5>
                            <ul class="list-group">
                                <li class="list-group-item"><strong>আয়ের ধরন:</strong>
                                    {{ $item->category ? $item->category->category_name : 'No Data' }}</li>
                                <li class="list-group-item"><strong>
                                        আয়ের হেড:</strong>
                                    {{ $item->category ? $item->head?->head_name : 'No Data' }}</li>
                                <li class="list-group-item"><strong>তারিখ:</strong>
                                    {{ date('d/m/Y', strtotime($item->payment_date)) }}</li>
                                <li class="list-group-item"><strong>বিবরণ:</strong>
                                    {{ $item->remarks ? $item->remarks : 'N/A' }}</li>
                                <li class="list-group-item"><strong>পেমেন্টের তারিখ:</strong>
                                    {{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</li>

                                <li class="list-group-item"><strong>পরিমাণ:</strong> {{ $item->amount }} Tk.</li>

                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('income-payment-status', $item->id) }}" type="button" class="btn btn-success"
                            onclick="approvePayment({{ $item->id }})">অনুমোদন </a>
                        <a href="{{ route('income-payment-status-cancel', $item->id) }}" type="button"
                            class="btn btn-danger" onclick="cancelPayment({{ $item->id }})">বাতিল </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    @foreach ($income_data as $v_item)
        @php
            $company_info = App\Models\Company::where(
                'id',
                $v_item->other_company_id ? $v_item->other_company_id : $v_item->company_id,
            )->first();
        @endphp
        <div class="modal fade view-modal-{{ $v_item->id }}" id="view-modal-{{ $v_item->id }}" tabindex="-1"
            role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content custom-modal">
                    <div class="d-flex justify-content-end">
                        <h5 class="modal-title" id="exampleModalLabel"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container mt-5">
                            <!-- Header Section -->
                            <div class="header-section">
                                <div>

                                </div>
                                <div class="company-info" style="margin-left: 70px">
                                    <h1>{{ $company_info->name }}</h1>
                                    @if ($v_item->head?->head_name != 'Advance')
                                        <h6 class="with-margin-address">{{ $company_info->address }}</h6>
                                        <h6 class="with-margin-address">E-Mail: {{ $company_info->email }}, Phone:
                                            {{ $company_info->phone }}
                                        </h6>
                                    @else
                                        @if ($v_item->property)
                                            <h6 class="with-margin-address">
                                                {{ $v_item->property ? $v_item->property->name : '' }}</h6>
                                            <h6 class="with-margin-address">
                                                {{ $v_item->property ? $v_item->property->address : '' }}</h6>
                                        @endif
                                        @if ($v_item->floor)
                                            <h6 class="with-margin-address">
                                                {{ $v_item->floor ? $v_item->floor->floor_name . ',' : '' }}
                                                {{ $v_item->unit ? $v_item->unit->unit_name : '' }} </h6>
                                        @endif

                                        @if ($v_item->property)
                                            <h6 class="with-margin-address">Phone:
                                                {{ $v_item->property->phone }}
                                            </h6>
                                        @endif
                                    @endif

                                </div>
                                <div class="voucher-show-info">
                                    <h5>Voucher No.:</h5>
                                    <div
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center;">
                                        <h3 style="margin: 0; font-size: 15px;"><strong>{{ $v_item->voucher_no }}</strong>
                                        </h3>
                                    </div>

                                    <div class="mt-1"
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center; font-size: 15px;">
                                        <p style="margin: 0;"><strong>Credit Voucher</strong></p>
                                    </div>
                                </div>

                            </div>



                            <div class="voucher-info">
                                <div style="margin-right: 10px"><strong>Date:
                                        {{ date('d/m/Y', strtotime($v_item->payment_date)) }}</strong>
                                </div>
                            </div>

                            <!-- Head of Accounts and Received From Section -->
                            <div class="details-section">
                                <div class="dotted-container"><strong>Head of Accounts:</strong>
                                    <span class="dotted-line-voucher">{{ $v_item->head->head_name ?? '' }}</span>
                                </div>
                                <div class="dotted-container"><strong>Received From:</strong>

                                    <span class="dotted-line-voucher">
                                        {{ $v_item->receive_by ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                            <table style="width: 100%; border-collapse: collapse;  border: 1px solid #000000;">
                                <thead>
                                    <tr style=" text-align: center; color: #000000;">
                                        <th style="border: 1px solid #000000; padding: 10px;">Particulars</th>
                                        <th style="border: 1px solid #000000; padding: 10px; width: 25%;">Amount (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #000000; padding: 20px; height: 100px; vertical-align: top;">
                                            <b>{{ $v_item->remarks ?? '' }}</b>
                                        </td>
                                        <td rowspan="2"
                                            style="font-size: 14px; border: 1px solid #000000; padding: 20px; text-align: center; vertical-align: top;">
                                            <b>{{ number_format($v_item->amount ?? $v_item->amount, 2) }}</b>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan=""
                                            style="font-size: 14px; border: 1px solid #000000; padding: 10px; height: 50px;">
                                            <div class="row">
                                                <div class="col-sm-5"> <strong style="">Bank:</strong>
                                                    {{ $v_item->bank->name ?? 'N/A' }}
                                                </div>
                                                <div class="col-sm-6"> <strong style="">Accounts
                                                        no:</strong>
                                                    {{ $v_item->account->account_no ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="" style="font-size: 14px; padding: 10px;">
                                            <div class="row">
                                                <div class="col-sm-5"> <strong style="">Cheque No:</strong>
                                                    {{ $v_item->etc_no ?? 'N/A' }}
                                                </div>
                                                <div class="col-sm-6"> <strong style="">Date:</strong>
                                                    {{ $v_item->cheque_issue_date ? date('d/m/Y', strtotime($v_item->cheque_issue_date)) : '' }}
                                                </div>
                                                <div class="col-sm-1"> <strong style="">Total:</strong>

                                                </div>
                                            </div>
                                        </td>
                                        <td style="text-align: center; font-size: 14px;">
                                            <b>{{ number_format($v_item->amount ?? $v_item->amount, 2) }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Table for Particulars and Amounts -->
                            {{-- <table class="details-table">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Description</th>
                                        <th>Amount (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detail_array as $index => $v_detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                    
                                                <strong>
                                                    @if ($model->head?->head_name != 'Advance')
                                                        <b>{{ $model->remarks ?? '' }}</b>
                                                    @else
                                                        <b>
                                                            {{ $model->remarks ? $v_item->remarks . ' for' : '' }}
                                                            {{ $model->property->name ?? '' }}
                                                            ({{ $model->floor ? $v_item->floor->floor_name . ',' : '' }}
                                                            {{ $model->unit->unit_name ?? '' }})
                                                            from {{ $model->renter->name ?? 'N/A' }}
                                                        </b>
                                                    @endif
                                                </strong>
                                            </td>
                                            <td>{{ number_format($v_detail->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        @php
                    
                                            $amount = getBangladeshCurrency($model->amount);
                                            //echo $f->format($model->amount);
                                        @endphp
                                        <td colspan="2" class="amount-words">
                    
                                            <strong>In Words:</strong> {{ $amount }} Only
                                        </td>
                                        <td>{{ number_format($model->amount, 2) }}</td>
                                    </tr>
                    
                                </tfoot>
                            </table> --}}



                            <!-- Footer Section -->
                            <div class="footer-section">
                                <div class="footer-box">Prepared by</div>
                                <div class="footer-box">Accountant</div>
                                <div class="footer-box">Checked by</div>
                                <div class="footer-box">Approved by</div>
                                <div class="footer-box">Received by</div>
                            </div>
                        </div>

                        <div class="container mt-5">
                            <!-- Header Section -->
                            <div class="header-section">
                                <div>

                                </div>
                                <div class="company-info" style="margin-left: 70px">
                                    <h1>{{ $company_info->name }}</h1>
                                    @if ($v_item->head?->head_name != 'Advance')
                                        <h6 class="with-margin-address">{{ $company_info->address }}</h6>
                                        <h6 class="with-margin-address">E-Mail: {{ $company_info->email }}, Phone:
                                            {{ $company_info->phone }}
                                        </h6>
                                    @else
                                        @if ($v_item->property)
                                            <h6 class="with-margin-address">
                                                {{ $v_item->property ? $v_item->property->name : '' }}</h6>
                                            <h6 class="with-margin-address">
                                                {{ $v_item->property ? $v_item->property->address : '' }}</h6>
                                        @endif
                                        @if ($v_item->floor)
                                            <h6 class="with-margin-address">
                                                {{ $v_item->floor ? $v_item->floor->floor_name . ',' : '' }}
                                                {{ $v_item->unit ? $v_item->unit->unit_name : '' }} </h6>
                                        @endif

                                        @if ($v_item->property)
                                            <h6 class="with-margin-address">Phone:
                                                {{ $v_item->property->phone }}
                                            </h6>
                                        @endif
                                    @endif

                                </div>
                                <div class="voucher-show-info">
                                    <h5>Voucher No.:</h5>
                                    <div
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center;">
                                        <h3 style="margin: 0; font-size: 15px;"><strong>{{ $v_item->voucher_no }}</strong>
                                        </h3>
                                    </div>

                                    <div class="mt-1"
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center; font-size: 15px;">
                                        <p style="margin: 0;"><strong>Credit Voucher</strong></p>
                                    </div>
                                </div>

                            </div>



                            <div class="voucher-info">
                                <div style="margin-right: 10px"><strong>Date:
                                        {{ date('d/m/Y', strtotime($v_item->payment_date)) }}</strong>
                                </div>
                            </div>

                            <!-- Head of Accounts and Received From Section -->
                            <div class="details-section">
                                <div class="dotted-container"><strong>Head of Accounts:</strong>
                                    <span class="dotted-line-voucher">{{ $v_item->head->head_name ?? '' }}</span>
                                </div>
                                <div class="dotted-container"><strong>Received From:</strong>

                                    <span class="dotted-line-voucher">
                                        {{ $v_item->receive_by ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                            <table style="width: 100%; border-collapse: collapse;  border: 1px solid #000000;">
                                <thead>
                                    <tr style=" text-align: center; color: #000000;">
                                        <th style="border: 1px solid #000000; padding: 10px;">Particulars</th>
                                        <th style="border: 1px solid #000000; padding: 10px; width: 25%;">Amount (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td
                                            style="border: 1px solid #000000; padding: 20px; height: 100px; vertical-align: top;">
                                            <b>{{ $v_item->remarks ?? '' }}</b>
                                        </td>
                                        <td rowspan="2"
                                            style="font-size: 14px; border: 1px solid #000000; padding: 20px; text-align: center; vertical-align: top;">
                                            <b>{{ number_format($v_item->amount ?? $v_item->amount, 2) }}</b>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan=""
                                            style="font-size: 14px; border: 1px solid #000000; padding: 10px; height: 50px;">
                                            <div class="row">
                                                <div class="col-sm-5"> <strong style="">Bank:</strong>
                                                    {{ $v_item->bank->name ?? 'N/A' }}
                                                </div>
                                                <div class="col-sm-6"> <strong style="">Accounts
                                                        no:</strong>
                                                    {{ $v_item->account->account_no ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="" style="font-size: 14px; padding: 10px;">
                                            <div class="row">
                                                <div class="col-sm-5"> <strong style="">Cheque No:</strong>
                                                    {{ $v_item->etc_no ?? 'N/A' }}
                                                </div>
                                                <div class="col-sm-6"> <strong style="">Date:</strong>
                                                    {{ $v_item->cheque_issue_date ? date('d/m/Y', strtotime($v_item->cheque_issue_date)) : '' }}
                                                </div>
                                                <div class="col-sm-1"> <strong style="">Total:</strong>

                                                </div>
                                            </div>
                                        </td>
                                        <td style="text-align: center; font-size: 14px;">
                                            <b>{{ number_format($v_item->amount ?? $v_item->amount, 2) }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Table for Particulars and Amounts -->
                            {{-- <table class="details-table">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Description</th>
                                        <th>Amount (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detail_array as $index => $v_detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                    
                                                <strong>
                                                    @if ($model->head?->head_name != 'Advance')
                                                        <b>{{ $model->remarks ?? '' }}</b>
                                                    @else
                                                        <b>
                                                            {{ $model->remarks ? $v_item->remarks . ' for' : '' }}
                                                            {{ $model->property->name ?? '' }}
                                                            ({{ $model->floor ? $v_item->floor->floor_name . ',' : '' }}
                                                            {{ $model->unit->unit_name ?? '' }})
                                                            from {{ $model->renter->name ?? 'N/A' }}
                                                        </b>
                                                    @endif
                                                </strong>
                                            </td>
                                            <td>{{ number_format($v_detail->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        @php
                    
                                            $amount = getBangladeshCurrency($model->amount);
                                            //echo $f->format($model->amount);
                                        @endphp
                                        <td colspan="2" class="amount-words">
                    
                                            <strong>In Words:</strong> {{ $amount }} Only
                                        </td>
                                        <td>{{ number_format($model->amount, 2) }}</td>
                                    </tr>
                    
                                </tfoot>
                            </table> --}}



                            <!-- Footer Section -->
                            <div class="footer-section">
                                <div class="footer-box">Prepared by</div>
                                <div class="footer-box">Accountant</div>
                                <div class="footer-box">Checked by</div>
                                <div class="footer-box">Approved by</div>
                                <div class="footer-box">Received by</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('script_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
    @if (request()->has('modal_message'))
        <script>
            $(document).ready(function() {
                // Show the success modal
                $('#successModal .modal-body').text("{{ request('modal_message') }}");
                $('#successModal').modal('show');

                // Clear the query parameter from the URL
                const url = new URL(window.location.href);
                url.searchParams.delete('modal_message');
                window.history.replaceState(null, '', url);
            });
        </script>
    @endif

    <script>
        $(document).ready(function() {
            filterHead(); // Call filterHead on page load
        });

        function filterHead() {
            console.log('ho');
            var category_id = document.getElementById('category').value;
            var url = "{{ route('filter-head') }}";

            $.ajax({
                type: "GET",
                url: url,
                data: {
                    category_id
                },
                success: function(data) {
                    var urlParams = new URLSearchParams(window.location.search);
                    var selectedHead = urlParams.get('head'); // Get 'head' from URL

                    $('#head').empty(); // Clears previous options
                    $('#head').append(`<option value="">একটি নির্বাচন করুন</option>`);

                    $.each(data, function(key, value) {
                        var selected = (selectedHead && selectedHead == value.id.toString()) ?
                            'selected' : ''; // Ensure proper comparison
                        $('#head').append(`
                    <option value="${value.id}" ${selected}>${value.head_name}</option>
                `);
                    });

                    $('#head').trigger("chosen:updated");
                }
            });
        }
    </script>
    <script>
        $(".chosen-select").chosen();

        function printDiv(divId) {
            var printContents = document.getElementById(divId).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
    @if (request()->has('modal_message'))
        <script>
            $(document).ready(function() {
                // Show the success modal
                $('#successModal .modal-body').text("{{ request('modal_message') }}");
                $('#successModal').modal('show');

                // Clear the query parameter from the URL
                const url = new URL(window.location.href);
                url.searchParams.delete('modal_message');
                window.history.replaceState(null, '', url);
            });
        </script>
    @endif
    @if (request()->has('modal_message_error'))
        <script>
            $(document).ready(function() {
                // Show the success modal
                $('#errorModal .modal-body').text("{{ request('modal_message_error') }}");
                $('#errorModal').modal('show');

                // Clear the query parameter from the URL
                const url = new URL(window.location.href);
                url.searchParams.delete('modal_message_error');
                window.history.replaceState(null, '', url);
            });
        </script>
    @endif
    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this?")) {
                $.ajax({
                    url: "{{ route('income-delete', ':id') }}".replace(':id', id),
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {

                        if (response.success) {
                            window.location.href =
                                "{{ route('income-list') }}?modal_message=" +
                                encodeURIComponent(response.message);
                        }
                        if (response.error) {
                            window.location.href =
                                "{{ route('income-list') }}?modal_message_error=" +
                                encodeURIComponent(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert("Error deleting item!"); // Show error message
                    }
                });
            }
        }
    </script>
@endpush
