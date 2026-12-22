@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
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
                        <a class="text-end col-sm-2 btn btn-success" href="{{ route('create-expense') }}">
                            <i class="fa fa-plus" aria-hidden="true"></i> ব্যয় যোগ করুন
                        </a>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                ব্যয়ের লিস্ট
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
                        <form action="{{ route('expense-list') }}" method="get">
                            <div class="row pb-3">
                                <div class="col-lg-3 mb-3 input-parent-div">
                                    <label for="category" class="input-label-div">ব্যয় ধরণ</label>
                                    <select name="category" class="form-control input-div-height" id="category"
                                        onchange="filterHead(this);">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($categories as $v_category)
                                            <option {{ request('category') == $v_category->id ? 'selected' : '' }}
                                                value="{{ $v_category->id }}">{{ $v_category->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 mb-3 input-parent-div">
                                    <label for="head" class="input-label-div">ব্যয়ের হেড</label>
                                    <select name="head" class="form-control input-div-height" id="head">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>

                                <div class="col-lg-3 mb-3 input-parent-div">
                                    <label for="Project" class="input-label-div"> ফান্ড</label>
                                    <select name="fund_id" class="form-control input-div-height">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($fund_data as $item)
                                            <option {{ request('fund_id') == $item->id ? 'selected' : '' }}
                                                value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Start Date -->
                                <div class="col-lg-3 mb-3 ">
                                    <label for="start_date" class="font-weight-bold">শুরুর তারিখ</label>
                                    <input type="date" class="form-control" name="start_date" />
                                </div>

                                <!-- End Date -->
                                <div class="col-lg-3 mb-3 ">
                                    <label for="end_date" class="font-weight-bold">শেষ তারিখ</label>
                                    <input type="date" class="form-control" name="end_date" />
                                </div>

                                <div class="col-lg-3 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>


                            </div>
                        </form>

                        <div class="row">
                            <div class="col-12 text-right">
                                <a href="{{ url('expese-print?category=' . request()->get('category') . '&head=' . request()->get('head') . '&search=' . request()->get('search') . '&fund_id=' . request()->get('fund_id') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                    target="_blank" class="btn btn-warning float-end m-2">
                                    <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                </a>
                            </div>
                        </div>
                        <table class="table table-bordered table-striped">
                            <thead class="bg-info">
                                <tr>
                                    <th>ক্র/নং</th>
                                    <th>তারিখ</th>
                                    <th>মেইন হেড</th>
                                    <th>বিবরণ</th>
                                    @if (session('company_id') == 1)
                                        <th>সম্পত্তি</th>
                                        <th>ইউনিট</th>
                                        <th>ফান্ড</th>
                                    @endif

                                    <th>পরিমাণ</th>
                                    {{-- <th>সংযুক্তি</th>
                                    <th>ভিউ এবং প্রিন্ট</th>
                                    <th>এডিট</th> --}}
                                    <th> অ্যাকশান</th>
                                    <th> স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                    $i = 0;
                                @endphp
                                @foreach ($expense_data as $item)
                                    <tr>
                                        {{-- <td>{{ ++$i }}</td> --}}
                                        <td> @php
                                            $i =
                                                $expense_data instanceof \Illuminate\Pagination\LengthAwarePaginator
                                                    ? $loop->iteration +
                                                        $expense_data->perPage() * ($expense_data->currentPage() - 1)
                                                    : ++$i;
                                        @endphp {{ $i }}
                                        </td>
                                        <td>{{ date('d/m/Y', strtotime($item->payment_date)) }}</td>
                                        <td>
                                            {{ $item->head?->head_name }}
                                        </td>
                                        <td>
                                            {{ $item->remarks }}
                                        </td>
                                        {{-- <td>{{ $item->payment_type }}</td> --}}
                                        @if (session('company_id') == 1)
                                            <td>{{ $item->property->name ?? '' }}</td>
                                            <td>{{ $item->unit->unit_name ?? '' }}</td>
                                            <td>{{ $item->fund->name ?? '' }}</td>
                                        @endif


                                        <td class="text-right">Tk. {{ number_format($item->amount) }}</td>
                                        {{-- <td>

                                        </td>

                                        <td>

                                        </td> --}}
                                        <td class="text-center">
                                            @if ($item->attachment != null)
                                                <a href="{{ asset('attachment/' . $item->attachment) }}" target="_blank"
                                                    class="btn btn-info">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                            @else
                                                <a data-toggle="modal" data-target="#addAttachment-{{ $item['id'] }}"
                                                    class="btn btn-primary" style="color:white;">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            @endif
                                            <a data-toggle="modal" data-target="#view-modal-{{ $item['id'] }}"><i
                                                    class="fa fa-eye pr-2 pl-2" style="color: rgb(78, 151, 78)"></i></a>
                                            <a href="{{ route('print-debit-voucher', $item->id) }}" target="_blank"><i
                                                    class="fa fa-print" style="color: rgb(28, 145, 199)"></i></a>
                                            {{-- @if ($item->created_at->format('Y-m-d') == date('Y-m-d')) --}}
                                            @if ($item->status == 2)
                                                <a href="{{ route('edit-expense', $item->id) }}"><i class="fa fa-edit"
                                                        style="color: rgb(28, 145,199)"></i></a>
                                            @endif
                                            @if ($item->head?->head_name != 'advance_return')
                                                @if (auth()->user()->role == 'SuperAdmin')
                                                    <a href="javascript:void(0);"
                                                        onclick="confirmDelete({{ $item->id }})">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </a>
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
                                        <td colspan="6" class="text-center">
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
                                        </td>

                                    </tr>
                                    @php
                                        $total += $item->amount;
                                    @endphp
                                @endforeach
                                @if (session('company_id') == 1)
                                    <tr>
                                        <th colspan="7">মোট:</th>
                                        <th class="text-right">{{ number_format($total) }}</th>
                                        <th class="text-right"></th>
                                        <th class="text-right"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="7">সর্বমোট:</th>
                                        <th class="text-right"> {{ $total_expense }}</th>
                                        <th class="text-right"></th>
                                        <th class="text-right"></th>
                                    </tr>
                                @endif
                                @if (session('company_id') == 2 || session('company_id') == 3 || session('company_id') == 4)
                                    <tr>
                                        <th colspan="4">মোট:</th>
                                        <th class="text-right"> {{ number_format($total) }}</th>
                                        <th class="text-right"></th>
                                        <th class="text-right"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="4">সর্বমোট:</th>
                                        <th class="text-right"> {{ $total_expense }}</th>
                                        <th class="text-right"></th>
                                        <th class="text-right"></th>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        <div class="row pt-3">
                            <div class="col-lg-12">
                                @if ($expense_data instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                    {{ $expense_data->links() }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($expense_data as $item)
        <div class="modal fade view-modal-{{ $item->id }}" id="modal-{{ $item->id }}" tabindex="-1"
            role="dialog" aria-labelledby="modalLabel-{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content custom-modal">
                    <div class="d-flex justify-content-end">

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="background: white!important;">
                        <div class="container">
                            <h5 class="mb-4 text-center">ব্যয়ের বিবরণ</h5>
                            <ul class="list-group">
                                <li class="list-group-item"><strong>ব্যয়ের ধরন:</strong>
                                    {{ $item->category ? $item->category->category_name : 'No Data' }}</li>
                                <li class="list-group-item"><strong>
                                        ব্যয়ের হেড:</strong>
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
                        <a href="{{ route('expense-payment-status', $item->id) }}" type="button"
                            class="btn btn-success" onclick="approvePayment({{ $item->id }})">অনুমোদন </a>
                        <a href="{{ route('expense-payment-status-cancel', $item->id) }}" type="button"
                            class="btn btn-danger" onclick="cancelPayment({{ $item->id }})">বাতিল </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @foreach ($expense_data as $model)
        @php
            // $detail_array = App\Models\IncomeDetails::where('income_id',$v_data->id)->get();
            $company_info = App\Models\Company::where(
                'id',
                $model->other_company_id ? $model->other_company_id : $model->company_id,
            )->first();
        @endphp
        <div class="modal fade" id="view-modal-{{ $model['id'] }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content custom-modal">
                    <div class="d-flex justify-content-end">
                        <h5 class="modal-title" id="exampleModalLabel"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-voucher">
                            <!-- Header Section -->
                            <div class="header-section">
                                {{-- <div class="logo ml-5">
                                    <img src="{{ asset('upload_images/company_logo/' . $company_info->logo) }}"
                                        alt="Logo">
                                </div> --}}
                                <div>

                                </div>
                                <div class="company-info" style="margin-left: 70px">
                                    <h1>{{ $company_info->name }}</h1>
                                    <h6 class="with-margin-address">{{ $company_info->address }}</h6>
                                    <h6 class="with-margin-address">E-Mail: {{ $company_info->email }}, Phone:
                                        {{ $company_info->phone }} </h6>
                                </div>
                                <div class="voucher-show-info">
                                    <h5>Voucher No.:</h5>
                                    <div
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center;">
                                        <h3 style="margin: 0; font-size: 16px;"><strong>{{ $model->voucher_no }}</strong>
                                        </h3>
                                    </div>
                                    <div class="mt-1"
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center; font-size: 15px;">
                                        <p style="margin: 0;"><strong>Debit Voucher</strong></p>
                                    </div>
                                </div>

                            </div>

                            <div class="voucher-info">



                                <div style="margin-right: 10px"><strong>Date:
                                        {{ date('d/m/Y', strtotime($model->payment_date)) }}</strong></div>
                            </div>

                            <!-- Head of Accounts and Received From Section -->
                            <div class="details-section">
                                <div class="dotted-container"><strong>Head of Accounts:</strong>
                                    <span class="dotted-line-voucher">
                                        @if ($model->head)
                                            {{ $model->head->head_name }}
                                        @endif
                                    </span>
                                </div>
                                <div class="dotted-container"><strong>Paid To:</strong>
                                    <span class="dotted-line-voucher">
                                        @if ($model->expense_by)
                                            {{ $model->employee->name }}
                                        @else
                                            {{ $model->expenser_name }}
                                        @endif
                                    </span>
                                </div>
                                @if ($model->property)
                                    <div class="dotted-container"><strong>Property Name:</strong>
                                        <span class="dotted-line-voucher">
                                            @if ($model->property)
                                                {{ $model->property->name }}
                                            @else
                                                ''
                                            @endif
                                        </span>
                                    </div>
                                @endif
                                @if ($model->unit)
                                    <div class="dotted-container"><strong>Unit Name:</strong>
                                        <span class="dotted-line-voucher">
                                            @if ($model->unit)
                                                {{ $model->unit->unit_name }}
                                            @else
                                                ''
                                            @endif
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Table for Particulars and Amounts -->
                            <table class="details-table">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Description</th>
                                        <th>Amount (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @foreach ($detail_array as $index => $model) --}}
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            {{-- Bring the amount Paid Against:<br> --}}
                                            <strong>{{ $model->remarks }}</strong>
                                        </td>
                                        <td>{{ number_format($model->amount, 2) }}</td>
                                    </tr>
                                    {{-- @endforeach --}}
                                </tbody>
                                <tfoot>
                                    <tr>
                                        @php
                                            // $f = new NumberFormatter('en', NumberFormatter::SPELLOUT);
                                            $amount = getBangladeshCurrency($model->amount);
                                            //echo $f->format($model->amount);
                                        @endphp
                                        <td colspan="2" class="amount-words">
                                            <strong>In Words:</strong> {{ $amount }} Only
                                        </td>
                                        <td>{{ number_format($model->amount, 2) }}</td>
                                    </tr>

                                </tfoot>
                            </table>

                            <!-- Footer Section -->
                            <div class="footer-section">
                                <div class="footer-box">Received By</div>
                                <div class="footer-box">Accountant</div>
                                <div class="footer-box">Director Admin</div>
                                <div class="footer-box">Director Finance</div>
                                <div class="footer-box">Managing Director / Chairman</div>
                            </div>
                        </div>

                        <div class="container-voucher mt-5" style="margin-top: 120px;">
                            <!-- Header Section -->
                            <div class="header-section">
                                {{-- <div class="logo ml-5">
                                    <img src="{{ asset('upload_images/company_logo/' . $company_info->logo) }}"
                                        alt="Logo">
                                </div> --}}
                                <div>

                                </div>
                                <div class="company-info" style="margin-left: 70px">
                                    <h1>{{ $company_info->name }}</h1>
                                    <h6 class="with-margin-address">{{ $company_info->address }}</h6>
                                    <h6 class="with-margin-address">E-Mail: {{ $company_info->email }}, Phone:
                                        {{ $company_info->phone }} </h6>
                                </div>
                                <div class="voucher-show-info">
                                    <h5>Voucher No.:</h5>
                                    <div
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center;">
                                        <h3 style="margin: 0; font-size: 16px;"><strong>{{ $model->voucher_no }}</strong>
                                        </h3>
                                    </div>
                                    <div class="mt-1"
                                        style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center; font-size: 15px;">
                                        <p style="margin: 0;"><strong>Debit Voucher</strong></p>
                                    </div>
                                </div>

                            </div>

                            <div class="voucher-info">


                                <div style="margin-right: 10px;"><strong>Date:
                                        {{ date('d/m/Y', strtotime($model->payment_date)) }}</strong></div>
                            </div>

                            <!-- Head of Accounts and Received From Section -->
                            <div class="details-section">
                                <div class="dotted-container"><strong>Head of Accounts:</strong>
                                    <span class="dotted-line-voucher">
                                        @if ($model->head)
                                            {{ $model->head->head_name }}
                                        @endif
                                    </span>
                                </div>
                                <div class="dotted-container"><strong>Paid To:</strong>
                                    <span class="dotted-line-voucher">
                                        @if ($model->expense_by)
                                            {{ $model->employee->name }}
                                        @else
                                            {{ $model->expenser_name }}
                                        @endif
                                    </span>
                                </div>
                                @if ($model->property)
                                    <div class="dotted-container"><strong>Property Name:</strong>
                                        <span class="dotted-line-voucher">
                                            @if ($model->property)
                                                {{ $model->property->name }}
                                            @else
                                                ''
                                            @endif
                                        </span>
                                    </div>
                                @endif
                                @if ($model->unit)
                                    <div class="dotted-container"><strong>Unit Name:</strong>
                                        <span class="dotted-line-voucher">
                                            @if ($model->unit)
                                                {{ $model->unit->unit_name }}
                                            @else
                                                ''
                                            @endif
                                        </span>
                                    </div>
                                @endif

                            </div>

                            <!-- Table for Particulars and Amounts -->
                            <table class="details-table">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Description</th>
                                        <th>Amount (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @foreach ($detail_array as $index => $model) --}}
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            {{-- Bring the amount Paid Against:<br> --}}
                                            <strong>{{ $model->remarks }}</strong>
                                        </td>
                                        <td>{{ number_format($model->amount, 2) }}</td>
                                    </tr>
                                    {{-- @endforeach --}}
                                </tbody>
                                <tfoot>
                                    <tr>
                                        @php
                                            // $f = new NumberFormatter('en', NumberFormatter::SPELLOUT);
                                            $amount = getBangladeshCurrency($model->amount);
                                            //echo $f->format($model->amount);
                                        @endphp
                                        <td colspan="2" class="amount-words">
                                            <strong>In Words:</strong> {{ $amount }} Only
                                        </td>
                                        <td>{{ number_format($model->amount, 2) }}</td>
                                    </tr>

                                </tfoot>
                            </table>



                            <!-- Footer Section -->
                            <div class="footer-section">
                                <div class="footer-box">Received By</div>
                                <div class="footer-box">Accountant</div>
                                <div class="footer-box">Director Admin</div>
                                <div class="footer-box">Director Finance</div>
                                <div class="footer-box">Managing Director / Chairman</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addAttachment-{{ $model['id'] }}" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content custom-modal ">
                    <div class="d-flex justify-content-between p-3">
                        <h5 class="modal-title" id="exampleModalLabel">সংযুক্তি যোগ করুন</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('add-attachment', $model->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="file" name="attachment" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
@push('script_js')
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
    <script>
        $(".chosen-select").chosen();
        $(document).ready(function() {
            filterHead(); // Call filterHead on page load
        });

        function filterHead() {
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
                    $('#head').find('option').remove();
                    $('#head').html('');
                    $('#head').append(`<option value="">একটি নির্বাচন করুন</option>`);
                    $.each(data, function(key, value) {
                        var selected = (selectedHead && selectedHead == value.id.toString()) ?
                            'selected' : ''; // Ensure proper comparison
                        $('#head').append(`
                    <option value="${value.id}" ${selected}>${value.head_name}</option>
                `);
                    });
                    $('#head').trigger("chosen:updated");
                },
            });
            $(".chosen-select").chosen();


        }
    </script>

    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this?")) {
                $.ajax({
                    url: "{{ route('status-update', ':id') }}".replace(':id', id),
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href =
                                "{{ route('expense-list') }}?modal_message=" +
                                encodeURIComponent(response.message);
                        }
                        if (response.error) {
                            window.location.href =
                                "{{ route('expense-list') }}?modal_message_error=" +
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
