@extends('layouts.app')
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
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                অপেক্ষমান বিল
                            </h3>
                            <div class="d-flex justify-content-between align-items-center">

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
                        <form action="{{ route('pendding_bills') }}" method="POST">
                            @csrf

                            <div class="row pb-3">

                                <div class="col-lg-3">
                                    <label for="bill_type">বিলের ধরণ</label>
                                    <select class="form-control" name="bill_type" id="filter_property">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @if (session('company_id') == 1 || session('company_id') == 5)
                                            <option value="rent_bill"
                                                {{ old('rent_bill', request('bill_type')) == 'rent_bill' ? 'selected' : '' }}>
                                                Rent Payment Bill</option>
                                        @endif
                                        @if (session('company_id') == 2 || session('company_id') == 5)
                                            <option value="milk_sale_income"
                                                {{ old('milk_sale_income', request('bill_type')) == 'milk_sale_income' ? 'selected' : '' }}>
                                                Milk Sale Payment</option>
                                        @endif
                                        @if (session('company_id') == 2 || session('company_id') == 5)
                                            <option value="cattle_sale_income"
                                                {{ old('cattle_sale_income', request('bill_type')) == 'cattle_sale_income' ? 'selected' : '' }}>
                                                Cattle Sale Payment</option>
                                        @endif
                                        @if (session('company_id') == 2 || session('company_id') == 5)
                                            <option value="inventory_purchase_payments"
                                                {{ old('inventory_purchase_payments', request('bill_type')) == 'inventory_purchase_payments' ? 'selected' : '' }}>
                                                Inventory Purchase Payments</option>
                                        @endif

                                        <option value="income_bill"
                                            {{ old('income_bill', request('bill_type')) == 'income_bill' ? 'selected' : '' }}>
                                            Income Bill</option>
                                        <option value="expense_bill"
                                            {{ old('expense_bill', request('bill_type')) == 'expense_bill' ? 'selected' : '' }}>
                                            Expense Bill</option>
                                        {{-- <option value="other_income"
                                            {{ old('other_income', request('bill_type')) == 'other_income' ? 'selected' : '' }}>
                                            Other Income Bill</option> --}}

                                    </select>
                                </div>


                                <div class="col-lg-3">
                                    <label for="action">অ্যাকশান</label> <br />
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div id="printableArea">
                            <div class="container" style="margin-top: 10px" id="main-table">
                                <div class="row text-center">
                                    <div class="col-sm-12">
                                        {{-- <h2>{{ $company_name }}</h2> --}}
                                        <h5><strong>অপেক্ষমান বিল</strong></h5>
                                        {{-- <h6>{{ $date }}</h6> --}}
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 20px">
                                    <div class="col-sm-12">
                                        <div style="overflow-x:auto;">
                                            <table class="table table-bordered table-striped table-hover"
                                                style="width: 100%;">
                                                <thead class="thead-dark" style="display: table-header-group;">
                                                    <tr>
                                                        <th>ক্র/নং</th>
                                                        <th>প্রতিষ্ঠান</th>
                                                        <th>বিবরণ</th>
                                                        <th>বিলের ধরণ</th>
                                                        <th>বিল নম্বর</th>
                                                        <th>পরিমাণ</th>
                                                        <th>স্ট্যাটাস</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $serialNo = 1; // Initialize a counter for serial numbers
                                                    @endphp

                                                    @if ($inventory_purchase_payments)
                                                        @foreach ($inventory_purchase_payments as $payment)
                                                            <tr>
                                                                <td class="text-center">{{ $serialNo++ }}</td>
                                                                <!-- Centered serial number -->
                                                                <td>{{ \App\Models\Company::find(2)->name ?? '' }}</td>
                                                                <td>Inventory Purchase Payment To -
                                                                    {{ $payment->supplier ? ' ' . $payment->supplier->name : '' }}
                                                                </td>
                                                                <td>Inventory Purchase Payment</td>
                                                                <td>{{ $payment->qunick_no ?? '-' }}</td>
                                                                <td class="text-right">{{ $payment->amount }}
                                                                </td> <!-- Right-aligned and formatted amount -->
                                                                @if (auth()->user()->role == 'SuperAdmin')
                                                                    <td class="text-center">
                                                                        <a class="text-warning show-purchase-payment"
                                                                            style="cursor: pointer;"
                                                                            data-id="{{ $payment->id }}">Pending</a>
                                                                    </td>
                                                                @else
                                                                    <td class="text-center">
                                                                        <span class="text-warning">Pending</span>
                                                                    </td>
                                                                @endif

                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                    @if ($cattel_sale_payments)
                                                        @foreach ($cattel_sale_payments as $income)
                                                            <tr>
                                                                <td class="text-center">{{ $serialNo++ }}</td>
                                                                <!-- Centered serial number -->
                                                                <td>{{ \App\Models\Company::find(2)->name ?? '' }}</td>
                                                                <td>Cattel Sale Payment By -
                                                                    {{ $income->customer ? ' ' . $income->customer->name : '' }}
                                                                </td>
                                                                <td>Cattel Sale Payment</td>
                                                                <td>{{ $income->receipt_no ?? '-' }}</td>
                                                                <td class="text-right">{{ $income->amount }}
                                                                </td> <!-- Right-aligned and formatted amount -->
                                                                @if (auth()->user()->role == 'SuperAdmin')
                                                                    <td class="text-center">
                                                                        <a class="text-warning show-payment"
                                                                            style="cursor: pointer;"
                                                                            data-id="{{ $income->id }}">Pending</a>
                                                                    </td>
                                                                @else
                                                                    <td class="text-center">
                                                                        <span class="text-warning">Pending</span>
                                                                    </td>
                                                                @endif

                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                    @if ($milk_sale_income)
                                                        @foreach ($milk_sale_income as $income)
                                                            <tr>
                                                                <td class="text-center">{{ $serialNo++ }}</td>
                                                                <!-- Centered serial number -->
                                                                <td>{{ $income->company ? $income->company->name : '' }}
                                                                </td>
                                                                <td>{{ $income->distributor ? $income->distributor->name : '' }}
                                                                    {{ $income->customer ? ',' . ' ' . $income->customer->name : '' }}
                                                                </td>
                                                                <td>Milk Sale</td>
                                                                <td>{{ $income->inv_no ?? '-' }}</td>
                                                                <td class="text-right">{{ $income->amount }}
                                                                </td> <!-- Right-aligned and formatted amount -->
                                                                @if (auth()->user()->role == 'SuperAdmin')
                                                                    <td class="text-center">
                                                                        <a class="text-warning" style="cursor: pointer;"
                                                                            data-toggle="modal"
                                                                            data-target=".milk-sale-view-modal-{{ $income->id }}">Pending</a>
                                                                    </td>
                                                                @else
                                                                    <td class="text-center">
                                                                        <span class="text-warning">Pending</span>
                                                                    </td>
                                                                @endif
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                    @if ($incomes)
                                                        @foreach ($incomes as $income)
                                                            <tr>
                                                                <td class="text-center">{{ $serialNo++ }}</td>
                                                                <!-- Centered serial number -->
                                                                <td>{{ $income->company ? $income->company->name : '' }}
                                                                </td>
                                                                <td>{{ $income->head ? $income->head->head_name : '' }}
                                                                </td>
                                                                <td>Others Income</td>
                                                                <td>{{ $income->voucher_no ?? '-' }}</td>
                                                                <td class="text-right">
                                                                    {{ number_format($income->amount, 2) }}
                                                                </td> <!-- Right-aligned and formatted amount -->
                                                                <td class="text-center">
                                                                    @if ($income->status == 1)
                                                                        <p class="text-success">Approved</p>
                                                                    @elseif($income->status == 2 && auth()->user()->role == 'SuperAdmin')
                                                                        <a class="text-warning" style="cursor: pointer;"
                                                                            data-toggle="modal"
                                                                            data-target=".income-view-modal-{{ $income->id }}">Pending</a>
                                                                    @elseif($income->status == 2 && auth()->user()->role == 'Admin')
                                                                        <a class="text-warning"
                                                                            style="cursor: pointer;">Pending</a>
                                                                    @elseif($income->status == 3)
                                                                        <p class="text-danger">Cancelled</p>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif

                                                    @if ($rental_incomes)
                                                        @foreach ($rental_incomes as $income)
                                                            <tr>
                                                                <td class="text-center">{{ $serialNo++ }}</td>
                                                                <!-- Centered serial number -->
                                                                <td>{{ $income->company ? $income->company->name : '' }}
                                                                </td>
                                                                <td>{{ $income->unit->property->name ?? '' }},
                                                                    {{ $income->unit->floor->floor_name ?? '' }},
                                                                    {{ $income->unit->unit_name ?? '' }},
                                                                    {{ $income->renter->name ?? '-' }} rent payment
                                                                </td>
                                                                <td>Rent payment</td>
                                                                <td>{{ $income->receipt_no ?? '-' }}</td>
                                                                <td class="text-right">
                                                                    {{ number_format($income->amount, 2) }}
                                                                </td> <!-- Right-aligned and formatted amount -->
                                                                <td class="text-center">
                                                                    @if ($income->payment_status == 1)
                                                                        <p class="text-success">Approved</p>
                                                                    @elseif($income->payment_status == 2 && auth()->user()->role == 'SuperAdmin')
                                                                        <a class="text-warning" style="cursor: pointer;"
                                                                            data-toggle="modal"
                                                                            data-target=".rent-view-modal-{{ $income->id }}">Pending</a>
                                                                    @elseif($income->payment_status == 2 && auth()->user()->role == 'Admin')
                                                                        <a class="text-warning"
                                                                            style="cursor: pointer;">Pending</a>
                                                                    @elseif($income->payment_status == 3)
                                                                        <p class="text-danger">Cancelled</p>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif

                                                    @if ($expenses)
                                                        @foreach ($expenses as $expense)
                                                            <tr>
                                                                <td class="text-center">{{ $serialNo++ }}</td>
                                                                <!-- Centered serial number -->
                                                                <td>{{ $expense->company ? $expense->company->name : '' }}
                                                                </td>
                                                                <td>{{ $expense->head ? $expense->head->head_name : '' }}
                                                                </td>
                                                                <td>Expense</td>
                                                                <td>{{ $expense->voucher_no ?? '-' }}</td>
                                                                <td class="text-right">
                                                                    {{ number_format($expense->amount, 2) }}
                                                                </td> <!-- Right-aligned and formatted amount -->
                                                                <td class="text-center">
                                                                    @if ($expense->status == 1)
                                                                        <p class="text-success">Approved</p>
                                                                    @elseif($expense->status == 2 && auth()->user()->role == 'SuperAdmin')
                                                                        <a class="text-warning" style="cursor: pointer;"
                                                                            data-toggle="modal"
                                                                            data-target=".expense-view-modal-{{ $expense->id }}">Pending</a>
                                                                    @elseif($expense->status == 2 && auth()->user()->role == 'Admin')
                                                                        <a class="text-warning"
                                                                            style="cursor: pointer;">Pending</a>
                                                                    @elseif($expense->status == 3)
                                                                        <p class="text-danger">Cancelled</p>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="wrapper">

    </div>
    {{-- <div class="row">
        <div class="col-md-12 text-right">
            @php $date = date('d/m/Y'); @endphp
            <button
                class="mt-2 col-sm-1 btn btn-warning "onClick="document.title = '{{ $company_name }}-Daily Ledger-{{ $date }}'; printArea('printableArea');"
                style="margin-right:100px"><i class="fa fa-print" aria-hidden="true"></i> Print</button>
        </div>
    </div> --}}
    <div class="modal fade" id="dataShowModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow"
                style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;"></div>
        </div>
    </div>
    @foreach ($milk_sale_income as $item)
        <div class="modal fade milk-sale-view-modal-{{ $item->id }}" id="modal-{{ $item->id }}" tabindex="-1"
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
                                <li class="col-md-12 list-group-item"><strong>পেমেন্টের তারিখ:</strong>
                                    {{ $item->payment_date ? $item->payment_date : '' }}</li>
                                <li class="col-md-12 list-group-item"><strong>ডিস্ট্রিবিউশন পার্টি
                                        টাইপ:</strong>
                                    {{ $item->distributor ? $item->distributor->name : 'N/A' }}
                                </li>
                                @if ($item->customer)
                                    <li class="col-md-12 list-group-item"><strong>ক্রেতা:</strong>
                                        {{ $item->customer ? $item->customer->name : '' }}</li>
                                @endif
                                @if ($item->sale)
                                    <li class="col-md-12 list-group-item"><strong>বিক্রয়
                                            পরিমাণ:</strong>
                                        {{ $item->sale ? $item->sale->getsaleInfo->quantity . ' ' . 'লিটার' : '' }}
                                    </li>
                                    <li class="col-md-12 list-group-item"><strong>বিক্রয়
                                            মূল্য:</strong>
                                        {{ $item->sale ? $item->sale->total_price : '' }}
                                    </li>
                                @endif
                                <li class="col-md-12 list-group-item"><strong>পরিশোধ পরিমাণ:</strong>
                                    {{ $item->amount ? $item->amount : '' }}</li>
                                @if ($item->adjust_amount)
                                    <li class="col-md-12 list-group-item"><strong>অব্যবহারযোগ্য দুধের
                                            মূল্যছাড়:</strong>
                                        {{ $item->adjust_amount ? $item->adjust_amount : '' }}</li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ route('milk_sale_approve', $item->id) }}" type="button" class="btn btn-success"
                            onclick="approvePayment({{ $item->id }})">অনুমোদন </a>
                        <a href="{{ route('milk_sale_cancel', $item->id) }}" type="button" class="btn btn-danger"
                            onclick="cancelPayment({{ $item->id }})">বাতিল
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @foreach ($rental_incomes as $item)
        <div class="modal fade rent-view-modal-{{ $item->id }}" id="modal-{{ $item->id }}" tabindex="-1"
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
                                <li class="col-md-6 list-group-item"><strong>পেমেন্টের তারিখ:</strong>
                                    {{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</li>


                                @php
                                    $total_amount = $item->amount + $item->advance_deduction;
                                @endphp
                                <li class="col-md-6 list-group-item"><strong>পরিমাণ:</strong> {{ $total_amount }} Tk.</li>
                            </ul>
                            <div class="table-responsive">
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
                                            $billAmount = 0; // Total current due (বর্তমান বকেয়া)
                                        @endphp

                                        @foreach ($item->details as $bill_data)
                                            @php

                                                $billAdvanceAmount = $renterPaymentDetails
                                                    ->where('bill_id', $bill_data->bill_id)
                                                    ->filter(function ($detail) {
                                                        return $detail->rentalPayment &&
                                                            $detail->rentalPayment->payment_status === 1;
                                                    })
                                                    ->sum('advance_deduction');
                                                $billPaymentAmount = $renterPaymentDetails

                                                    ->where('bill_id', $bill_data->bill_id)
                                                    ->filter(function ($detail) {
                                                        return $detail->rentalPayment &&
                                                            $detail->rentalPayment->payment_status === 1;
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
                                                <td>{{ number_format($billAmount, 0) }}</td>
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
                                                বকেয়ার পরিমান : {{ number_format($total_due, 0) }} <br>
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
    @foreach ($expenses as $item)
        <div class="modal fade expense-view-modal-{{ $item->id }}" id="expense-modal-{{ $item->id }}"
            tabindex="-1" role="dialog" aria-labelledby="expense-modalLabel-{{ $item->id }}" aria-hidden="true">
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
                                    {{ $item->category ? $item->head->head_name : 'No Data' }}</li>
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
    @foreach ($incomes as $item)
        <div class="modal fade income-view-modal-{{ $item->id }}" id="income-modal-{{ $item->id }}"
            tabindex="-1" role="dialog" aria-labelledby="income-modalLabel-{{ $item->id }}" aria-hidden="true">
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
                        <a href="{{ route('income-payment-status', $item->id) }}" type="button"
                            class="btn btn-success" onclick="approvePayment({{ $item->id }})">অনুমোদন </a>
                        <a href="{{ route('income-payment-status-cancel', $item->id) }}" type="button"
                            class="btn btn-danger" onclick="cancelPayment({{ $item->id }})">বাতিল </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

<script>
    function viewLedger() {
        $('#main-table').hide();
        $('.btn-warning').hide();
        var fund_id = document.getElementById('fund_id').value;
        var start_date = document.getElementById('start_date').value;
        var end_date = document.getElementById('end_date').value;
        var url = "{{ route('ledger-list') }}"

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                start_date,
                end_date,
                fund_id
            },
            success: function(data) {
                $('#wrapper').html(data);
            }
        });
    }
</script>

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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).ready(function() {

                // Kon type-er modal khola ache seta mone rakhbe
                var currentType = null;

                var config = {
                    purchase: {
                        detailsUrl: '{{ url('purchase-bill-payment/details') }}/',
                        statusUrl: function(id) {
                            return '{{ url('purchase-bill-payment') }}/' + id + '/status';
                        }
                    },
                    cattle: {
                        detailsUrl: '{{ url('cattel-sale-payment/details') }}/',
                        statusUrl: function(id) {
                            return '{{ url('cattel-sale-payment') }}/' + id + '/status';
                        }
                    }
                };

                function openPaymentModal(type, id) {
                    currentType = type;
                    $.ajax({
                        url: config[type].detailsUrl + id,
                        type: 'GET',
                        success: function(response) {
                            $('#modalShow').html(response);
                            $('#dataShowModal').modal('show');
                        }
                    });
                }

                // Inventory purchase payment - Pending click
                $(document).on('click', '.show-purchase-payment', function() {
                    openPaymentModal('purchase', $(this).data('id'));
                });

                // Cattle sale payment - Pending click
                $(document).on('click', '.show-cattle-payment', function() {
                    openPaymentModal('cattle', $(this).data('id'));
                });

                // Approve / Reject (modal-er bhitorer button)
                $(document).on('click', '.payment-action', function() {
                    var id = $(this).data('id');
                    var status = $(this).data('status');
                    var isApprove = status == 1;

                    Swal.fire({
                        title: isApprove ? 'পেমেন্ট অনুমোদন করবেন?' :
                            'পেমেন্ট বাতিল করবেন?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: isApprove ? '#28a745' : '#dc3545',
                        confirmButtonText: isApprove ? 'অনুমোদন' : 'বাতিল',
                        cancelButtonText: 'ফিরে যান'
                    }).then(function(result) {
                        if (!result.isConfirmed) return;

                        $.ajax({
                            url: config[currentType].statusUrl(id),
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                status: status
                            },
                            success: function(res) {
                                $('#dataShowModal').modal('hide');
                                Swal.fire({
                                    icon: 'success',
                                    title: res.message,
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true
                                }).then(function() {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                var msg = (xhr.responseJSON && xhr.responseJSON
                                        .message) ?
                                    xhr.responseJSON.message :
                                    'Something went wrong!';
                                Swal.fire({
                                    icon: 'error',
                                    title: msg
                                });
                            }
                        });
                    });
                });
            });
            // Pending click -> cattel sale payment modal
            $(document).on('click', '.show-payment', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '{{ url('cattel-sale-payment/details') }}/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataShowModal').modal('show');
                    }
                });
            });

            // Approve / Reject
            $(document).on('click', '.payment-action', function() {
                var id = $(this).data('id');
                var status = $(this).data('status');
                var isApprove = status == 1;

                Swal.fire({
                    title: isApprove ? 'পেমেন্ট অনুমোদন করবেন?' : 'পেমেন্ট বাতিল করবেন?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: isApprove ? '#28a745' : '#dc3545',
                    confirmButtonText: isApprove ? 'অনুমোদন' : 'বাতিল',
                    cancelButtonText: 'ফিরে যান'
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: '{{ url('cattel-sale-payment') }}/' + id + '/status',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: status
                        },
                        success: function(res) {
                            $('#dataShowModal').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: res.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true
                            }).then(function() {
                                location.reload(); // pending list refresh
                            });
                        },
                        error: function(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                                xhr.responseJSON.message : 'Something went wrong!';
                            Swal.fire({
                                icon: 'error',
                                title: msg
                            });
                        }
                    });
                });
            });
        });
    </script>
@endpush
