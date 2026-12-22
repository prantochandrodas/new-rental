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

    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                বিল লিস্ট
                            </h3>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('rental_bill_generate') }}" class="btn btn-success mr-3">
                                    বিল তৈরি করুন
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
                        <form action="{{ route('rental_bill_list') }}" method="POST">
                            @csrf
                            <div class="row pb-3">

                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="property_id">সম্পত্তি</label>
                                    <select class="form-control input-div-height" name="property_id" id="filter_property">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('property_id', request('property_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="floor_id">ফ্লোর</label>
                                    <select class="form-control input-div-height" name="floor_id" id="filter_floor">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="unit_id">ইউনিট</label>
                                    <select class="form-control input-div-height" name="unit_id" id="filter_unit">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>

                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="filter_renter_id">বাসিন্দা</label>
                                    <select class="form-control input-div-height" name="filter_renter_id"
                                        id="filter_renter">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                {{-- <div class="col-lg-3">
                                    <label class="input-label-div" for="type"> বিল টাইপ</label>
                                    <select class="form-control input-div-height" name="type">
                                        <option value="">বিল টাইপ নির্বাচন করুন</option>
                                        <option value="Monthly Rent">Monthly Rent</option>
                                        <option value="Electricity Bill">Electricity Bill</option>
                                    </select>
                                </div> --}}
                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="status">পেমেন্ট স্ট্যাটাস</label>
                                    <select class="form-control input-div-height" name="status">
                                        <option value="">পেমেন্ট স্ট্যাটাস নির্বাচন করুন</option>
                                        <option value="1"
                                            {{ old('status', request('status')) == '1' ? 'selected' : '' }}>Unpaid</option>
                                        <option value="2"
                                            {{ old('status', request('status')) == '2' ? 'selected' : '' }}>Paid</option>
                                        <option value="3"
                                            {{ old('status', request('status')) == '3' ? 'selected' : '' }}>Partial Paid
                                        </option>
                                    </select>
                                </div>
                                {{-- <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="month">মাস</label>
                                    <input type="month" class="form-control input-div-height" name="month"
                                        value="{{ old('month', request('month')) }}" />
                                </div>
                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="start_date">শুরুর তারিখ</label>
                                    <input value="{{ old('start_date', request('start_date')) }}" type="date"
                                        class="form-control input-div-height" name="start_date" />

                                </div>
                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="end_date">শেষ তারিখ</label>
                                    <input value="{{ old('end_date', request('end_date')) }}" type="date"
                                        class="form-control input-div-height" name="end_date" />
                                </div> --}}
                                <div class="col-lg-2  my-2">
                                    <label class="" for="month">মাস</label>
                                    <input type="month" class="form-control " name="month"
                                        value="{{ old('month', request('month')) }}" />
                                </div>
                                <div class="col-lg-2  my-2">
                                    <label class="" for="start_date">শুরুর তারিখ</label>
                                    <input value="{{ old('start_date', request('start_date')) }}" type="date"
                                        class="form-control " name="start_date" />

                                </div>
                                <div class="col-lg-2  my-2">
                                    <label class="" for="end_date">শেষ তারিখ</label>
                                    <input value="{{ old('end_date', request('end_date')) }}" type="date"
                                        class="form-control " name="end_date" />
                                </div>
                                <div class="col-lg-2 input-parent-div my-2">
                                    <label class="input-label-div" for="unit_id"> বারকোড</label>
                                    <input type="text" class="form-control input-div-height" id="barcode"
                                        name="barcode" value="{{ request('barcode') }}" placeholder="বারকোড">
                                </div>

                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                                <div class="col-lg-2 mb-3 d-flex align-items-end">
                                    <a href="{{ url('rental-print?property_id=' . request()->get('property_id') . '&unit_id=' . request()->get('unit_id') . '&floor_id=' . request()->get('floor_id') . '&renter_id=' . request()->get('renter_id') . '&type=' . request()->get('type') . '&status=' . request()->get('status') . '&month=' . request()->get('month') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                        target="_blank" class="btn btn-warning float-end ">
                                        <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="row">
                            <div class="col-12 text-right">

                            </div>
                        </div>

                        <table class="table table-bordered table-striped">
                            <thead class="bg-info">
                                <tr>
                                    {{-- @if (auth()->user()->role == 'SuperAdmin')
                                        <th class="text-center">#</th>
                                    @endif --}}
                                    <th class="text-center">ক্র.নং</th>
                                    {{-- <th class="text-center">Bar Code</th> --}}
                                    <th class="text-center"> সম্পত্তি</th>
                                    <th class="text-center"> ইউনিট</th>
                                    <th class="text-center"> বাসিন্দা</th>
                                    <th class="text-center"> মাস</th>
                                    <th class="text-center">বকেয়া পরিমাণ</th>
                                    <th class="text-center">মোট পরিমাণ</th>
                                    <th class="text-center">সংগৃহীত পরিমাণ</th>
                                    <th class="text-center">পেমেন্ট স্ট্যাটাস</th>
                                    <th class="text-center">অ্যাকশান</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $serial = ($bill_data->currentPage() - 1) * $bill_data->perPage();
                                @endphp
                                @foreach ($bill_data as $item)
                                    @php
                                        $dueDate = \Carbon\Carbon::parse($item->due_date);
                                        $today = \Carbon\Carbon::today();
                                        $isOverdue = $dueDate->lessThan($today);
                                        // dd($isOverdue);
                                        $advanceDetuctionAmount = $renterPaymentDetails
                                            ->where('bill_id', $item->id)
                                            ->filter(function ($detail) {
                                                return $detail->rentalPayment &&
                                                    in_array($detail->rentalPayment->payment_status, [1, 2]);
                                            })
                                            ->sum('advance_deduction');

                                        $paymentAmount = $renterPaymentDetails

                                            ->where('bill_id', $item->id)
                                            ->filter(function ($detail) {
                                                return $detail->rentalPayment &&
                                                    in_array($detail->rentalPayment->payment_status, [1, 2]);
                                            })
                                            ->sum('paid_amount');
                                        $dueAmount = $item->total_amount - ($advanceDetuctionAmount + $paymentAmount);
                                        $collectedAmount = $advanceDetuctionAmount + $paymentAmount;

                                    @endphp

                                    <tr @if ($isOverdue && $item->status != 2) style="background-color: #f8d7da;" @endif>

                                        <td class="text-center">{{ ++$serial }}</td>
                                        <td class="text-center">{{ $item->unit->property->name ?? '' }}</td>
                                        <td class="text-center">{{ $item->unit->unit_name ?? '' }},
                                            {{ $item->unit->floor->floor_name ?? '' }}</td>
                                        <td class="text-center">{{ $item->renter->name ?? '-' }}</td>
                                        <td class="text-center">
                                            {{ $item->month ? \Carbon\Carbon::parse($item->month)->format('F Y') : '-' }}
                                        </td>
                                        <td class="text-center">{{ $dueAmount ?? '-' }} Tk</td>
                                        <td class="text-center">{{ $item->total_amount ?? '-' }} Tk</td>
                                        <td class="text-center"> {{ $collectedAmount ?? 0 }} Tk</td>
                                        <td class="text-center">
                                            @if ($item->status == 1)
                                                <span
                                                    style="background-color: #ea5455; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Unpaid</span>
                                            @elseif ($item->status == 2)
                                                <span
                                                    style="background-color: #28c76f; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Paid</span>
                                            @else
                                                <span
                                                    style="background-color: #ffc107; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Partial
                                                    Paid</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-modal-{{ $item->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('print_rental_invoice', $item->id) }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-primary mr-1"
                                                target="_blank">
                                                <i class="fa fa-print"></i>
                                            </a>
                                            @if ($item->status == 1)
                                                <a href="{{ route('rental_bill_generate') }}?property_id={{ $item->property_id }}&floor_id={{ $item->floor_id }}&unit_id={{ $item->unit_id }}&month={{ $item->month }}"
                                                    class="btn btn-xs btn-info"><i class="fa fa-edit"></i></a>
                                            @endif
                                            @if ($item->status == 1 || $item->status == 3)
                                                {{-- <a data-toggle="modal" data-target=".payment-modal-{{ $item->id }}"
                                                    style="padding:2px; color:rgb(255, 255, 255)"
                                                    class="btn btn-xs btn-info mr-1">
                                                    <i class="fa fa-credit-card"></i>
                                                </a> --}}
                                            @endif
                                            @if ($item->status == 1 || $item->status == 3)
                                                @if ($item->unit)
                                                    <!-- Check if unit exists -->
                                                    <a href="{{ route('rental-payment', [
                                                        'property_id' => $item->unit->property_id ?? '',
                                                        'floor_id' => $item->unit->floor_id ?? '',
                                                        'unit_id' => $item->unit_id ?? '',
                                                        'renter_id' => $item->renter_id ?? '',
                                                    ]) }}"
                                                        style="padding:2px; color:rgb(255, 255, 255)"
                                                        class="btn btn-xs btn-info mr-1">
                                                        <i class="fa fa-credit-card"></i>
                                                    </a>
                                                @endif
                                            @endif
                                            @if (auth()->user()->role == 'SuperAdmin')
                                                <a href="{{ route('renter-bill-delete', $item->id) }}" class="delete-btn"
                                                    data-id="{{ $item->id }}">
                                                    <i style="font-size:20px; padding:0px 5px"
                                                        class="fa fa-trash text-danger"></i>
                                                </a>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    @if (auth()->user()->role == 'SuperAdmin')
                                        <td class="text-center"></td>
                                    @endif
                                    <td class="text-center" colspan="4"><strong>মোট</strong></td>
                                    <td class="text-center"><strong>{{ $bill_data->sum('due_amount') ?? 0 }} Tk</strong>
                                    </td>
                                    <td class="text-center"><strong>{{ $bill_data->sum('total_amount') ?? 0 }} Tk</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong>{{ $bill_data->sum(function ($item) use ($renterPaymentDetails) {
                                            $advanceDetuctionAmount = $renterPaymentDetails->where('bill_id', $item->id)->filter(function ($detail) {
                                                    return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                                                })->sum('advance_deduction');
                                        
                                            $paymentAmount = $renterPaymentDetails->where('bill_id', $item->id)->filter(function ($detail) {
                                                    return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                                                })->sum('paid_amount');
                                        
                                            return $advanceDetuctionAmount + $paymentAmount;
                                        }) ?? 0 }}
                                            Tk</strong>
                                    </td>
                                    <td class="text-center"></td>
                                    <td class="text-center"></td>
                                </tr>
                                <tr>
                                    @if (auth()->user()->role == 'SuperAdmin')
                                        <td class="text-center"></td>
                                    @endif
                                    <td class="text-center" colspan="4"><strong>সর্বমোট</strong></td>
                                    <td class="text-center"><strong>{{ $all_bill_data->sum('due_amount') ?? 0 }}
                                            Tk</strong>
                                    </td>
                                    <td class="text-center"><strong>{{ $all_bill_data->sum('total_amount') ?? 0 }}
                                            Tk</strong>
                                    </td>
                                    <td class="text-center">
                                        <strong>{{ $totalAmount }}
                                            Tk</strong>
                                    </td>
                                    <td class="text-center"></td>
                                    <td class="text-center"></td>
                                </tr>
                            </tfoot>
                        </table>


                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{ $bill_data->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment modal start --}}
    {{-- @foreach ($bill_data as $item)
        <div class="modal fade payment-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>পেমেন্ট করুন</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="container mt-2">
                            <div class="col-lg-12">

                                <div class="mb-3">
                                    <label class="form-label">বাসিন্দা :
                                        {{ $item->renter->name ?? '' }}
                                        ({{ $item->unit->unit_name ?? '' }}, {{ $item->unit->floor->floor_name ?? '' }},
                                        {{ $item->unit->property->name ?? '' }})
                                    </label>
                                </div>
                                @php
                                    $payments = App\Models\RentalPayment::where('bill_id', $item->id)
                                        ->where('payment_status', 1)
                                        ->get();
                                    $total_paid = $payments->sum('amount');
                                    $advanceAmount = $payments->sum('advance_deduction');
                                    $payable_amount = $item->total_amount - $total_paid - $advanceAmount;
                                @endphp
                                <div class="mb-2">
                                    <label class="form-label">মোট পরিমাণ: <span
                                            style="color: red;">{{ $item->total_amount ?? '' }} Tk.</span></label>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">পরিশোধযোগ্য পরিমাণ: <span
                                            style="color: red;">{{ $payable_amount ?? '' }} Tk.</span></label>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">বকেয়া পরিমাণ: <span
                                            style="color: red;">{{ $item->due_amount ?? '' }} Tk.</span></label>
                                </div>
                                @if ($item->rent_amount == null || $item->electricity_bill == null || $item->water_bill == null || $item->gas_bill == null || $item->security_bill == null || $item->garbage_bill == null || $item->service_charge == null)
                                    <label class="form-label"><span style="color: red;">
                                            @php
                                                $missingItems = '';
                                            @endphp

                                            @if ($item->rent_amount == null)
                                                @php $missingItems .= 'Rent, '; @endphp
                                            @endif

                                            @if ($item->electricity_bill == null && $item->unit->meter->meter_type != 'prepaid')
                                                @php $missingItems .= 'Electricity Bill, '; @endphp
                                            @endif

                                            @if ($item->water_bill == null)
                                                @php $missingItems .= 'Water Bill, '; @endphp
                                            @endif

                                            @if ($item->gas_bill == null)
                                                @php $missingItems .= 'Gas Bill, '; @endphp
                                            @endif

                                            @if ($item->security_bill == null)
                                                @php $missingItems .= 'Security Bill, '; @endphp
                                            @endif

                                            @if ($item->garbage_bill == null)
                                                @php $missingItems .= 'Garbage Bill, '; @endphp
                                            @endif

                                            @if ($item->service_charge == null)
                                                @php $missingItems .= 'Service Charge, '; @endphp
                                            @endif

                                            @if (!empty($missingItems))
                                                <p>Please collect {{ rtrim($missingItems, ', ') }} for make payment</p>
                                            @endif


                                        </span></label>
                                @endif
                                <div class="mb-2">
                                    <label class="form-label">Due Amount: <span
                                            style="color: red;">{{ $item->due_amount ?? '' }} Tk.</span></label>
                                </div>
                            </div>
                            <hr>
                            <form action="{{ route('save_bill_payment') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <input type="hidden" name="bill_id" value="{{ $item->id }}">
                                    <input type="hidden" name="renter_id" value="{{ $item->renter_id }}">
                                    <input type="hidden" name="unit_id" value="{{ $item->unit_id }}">
                                    <div class="mt-3 ml-2 col-lg-11">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="advance_deduction_check-{{ $item->id }}"
                                                onchange="advanceDeductionCheck({{ $item->id }});"
                                                name="advance_deduction">
                                            <label class="form-check-label"><b>অগ্রিম কর্তন</b></label>
                                        </div>
                                        <div style="height: 2px; background-color: rgb(65, 62, 62); margin: 20px 0;"></div>
                                        <input type="hidden" id="advanve_left_amount-{{ $item->id }}"
                                            value="{{ optional($item->renter)->advance_left ?? '' }}">
                                    </div>
                                    <div class="col-lg-12" id="advance_deduction_amount_div-{{ $item->id }}"
                                        style="display: none;">
                                        <div class="mb-3">
                                            <label class="form-label">অগ্রিম কর্তনের পরিমাণ</label>
                                            <input type="number" class="form-control"
                                                id="advance_deduction_amount-{{ $item->id }}"
                                                name="advance_deduction" max="{{ $item->renter->advance_left }}"
                                                placeholder="অগ্রিম কর্তনের পরিমাণ">
                                            <small id="advance_error_message" class="text-danger"
                                                style="display: none;"></small>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">মাস<i class="text-danger">*</i></label>
                                            <input type="month" class="form-control" name="month"
                                                value="{{ $item->month }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="Fund">তহবিল <i class="text-danger">*</i></label>
                                        <select name="fund_id" id="fund_id" class="form-control" required
                                            onchange="checkPaymentType();checkType();">
                                            <option value="">Select One</option>
                                            @foreach ($fund_data as $v_fund)
                                                <option value="{{ $v_fund->id }}">{{ $v_fund->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="Fund">পেমেন্টের ধরণ <i class="text-danger">*</i></label>
                                        <select name="payment_type" class="form-control" id="payment_type" required>
                                            <option value="">Select One</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>


                                    <div class="col-lg-12 bank">
                                        <label for="back_no">ব্যাংক <i class="text-danger">*</i></label>
                                        <select name="bank_id" id="bank_id"
                                            class="form-control form-select chosen-select" onchange="filterAccount()">
                                            <option value="" selected>Select Bank</option>
                                            @foreach ($banks as $bank)
                                                <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-lg-12 bank">
                                        <label for="sfjsdlf_no">ব্যাংক হিসাব<i class="text-danger">*</i></label>
                                        <select name="account_id" id="account"
                                            class="form-control form-select chosen-select">
                                            <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->account_no }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6 cheque" id="cheque1">
                                        <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                                        <input type="text" name="cheque_no" class="form-control" />
                                    </div>
                                    <div class="col-lg-6 cheque" id="cheque2">
                                        <label for="cheque_issue_date">চেক ইস্যুর তারিখ <i
                                                class="text-danger">*</i></label>
                                        <input type="date" name="cheque_issue_date" class="form-control" />
                                    </div>





                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">পরিমাণ<i class="text-danger">*</i></label>
                                            <input type="number" step="0.01" class="form-control" name="amount"
                                                placeholder="পরিমাণ" required max="{{ $item->due_amount }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">পেমেন্টের তারিখ<i class="text-danger">*</i></label>
                                            <input type="date" class="form-control" name="date" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <label for="Supplier">সংযুক্তি</label>
                                        <input type="file" name="attachment" />
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success text-center col-md-12 mb-3"
                                    @if (is_null($item->rent_amount) || (is_null($item->electricity_bill) && $item->unit->meter->meter_type != 'prepaid') || is_null($item->water_bill) || is_null($item->gas_bill) || is_null($item->security_bill) || is_null($item->garbage_bill) || is_null($item->service_charge)) disabled @endif>
                                    <i class="fa fa-check"></i> সংরক্ষণ করুন
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach --}}
    {{-- Payment modal end --}}


    {{-- Payment Details modal start --}}
    @foreach ($bill_data as $item)
        <div class="modal fade payment-details-modal-{{ $item->id }}" id="exampleModal" tabindex="-1"
            role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5> Payment Details</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div id="print_body">
                            <style>
                                @media print {
                                    @page {
                                        margin: 20px;
                                    }

                                    body {
                                        margin: 20px;
                                        padding: 20px;
                                    }

                                    header,
                                    footer,
                                    #print_btn {
                                        display: none !important;
                                    }

                                    .table {
                                        border-collapse: collapse;
                                        width: 100%;
                                    }

                                    .table th,
                                    .table td {
                                        border: 1px solid #000;
                                        padding: 8px;
                                        text-align: center;
                                    }
                                }
                            </style>
                            <div class="container mt-2">
                                <div class="col-lg-12">

                                    <div class="mb-2">
                                        <label class="form-label">Renter: {{ $item->renter->name ?? '' }}
                                            ({{ $item->unit->unit_name ?? '' }},
                                            {{ $item->unit->floor->floor_name ?? '' }},
                                            {{ $item->unit->property->name ?? '' }})
                                        </label>
                                    </div>
                                    @if ($item->type == 'Electricity Bill')
                                        <div class="mb-2">
                                            <label class="form-label">Meter No: <span
                                                    style="color: red;">{{ $item->unit->meter->meter_number ?? '' }}</span></label>
                                        </div>
                                    @endif
                                    <div class="mb-2">
                                        <label class="form-label">Month:
                                            {{ \Carbon\Carbon::parse($item->month)->format('F Y') }}</label>
                                    </div>
                                    @if ($item->advance_deduction)
                                        <div class="mb-2">
                                            <label class="form-label" style="color: #c41212">Deducted From Advance
                                                Amount!</label>
                                        </div>
                                    @endif

                                </div>
                                <hr>
                                <div class="row">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Payment Fund</th>
                                                <th class="text-center">Payment Type</th>
                                                <th class="text-center">Payment Date</th>
                                                <th class="text-center">Bank Name</th>
                                                <th class="text-center">Bank Account Number</th>
                                                <th class="text-center">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $payment_details = App\Models\RentalPayment::where('bill_id', $item->id)
                                                    ->with('fund', 'bank', 'account')
                                                    ->get();
                                                $total_amount = $payment_details->sum('amount');
                                            @endphp
                                            @foreach ($payment_details as $p)
                                                <tr>
                                                    <td class="text-center">
                                                        {{ $p->fund ? $p->fund->name : 'No Fund Assigned' }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $p->payment_type ? $p->payment_type : 'N/A' }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ \Carbon\Carbon::parse($p->date)->format('d F Y') }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $p->bank ? $p->bank->name : 'N/A' }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $p->account ? $p->account->account_no : 'N/A' }}
                                                    </td>

                                                    <td class="text-center">{{ $p->amount }} Tk.</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="text-center"><strong>Total</strong></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-center"><strong>{{ $total_amount }} Tk.</strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <br>
                            <div align="right">
                                <button id="print_btn"
                                    style="height:30px; border-radius:10px; background-color:rgb(0, 0, 0); color:#fff; margin-bottom:10px;"
                                    onclick="printShow()">Print</button>
                            </div>
                        </div>
                    </div>

                    <script>
                        function printShow() {
                            document.getElementById('print_btn').style.display = 'none';

                            // Get today's date
                            var today = new Date();
                            var options = {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            };
                            var formattedDate = today.toLocaleDateString('en-US', options);

                            // Get the print contents and include today's date
                            var printContents = document.getElementById('print_body').innerHTML;
                            var dateHtml = '<div style="text-align: right; margin-bottom: 20px;"><strong>Date: ' + formattedDate +
                                '</strong></div>';
                            var printWindow = window.open('', '_blank');

                            printWindow.document.write('<html><head><title>Print</title>');
                            printWindow.document.write(
                                '<style>@media print { @page { margin: 20px; } body { margin: 20px; padding: 20px; } header, footer, #print_btn { display: none !important; } .table { border-collapse: collapse; width: 100%; } .table th, .table td { border: 1px solid #000; padding: 8px; text-align: center; } }</style>'
                            );
                            printWindow.document.write('</head><body>');

                            // Include the date in the print contents
                            printWindow.document.write(dateHtml);
                            printWindow.document.write(printContents);
                            printWindow.document.write('</body></html>');

                            printWindow.document.close();
                            printWindow.print();

                            printWindow.onafterprint = function() {
                                printWindow.close();
                            };

                            document.getElementById('print_btn').style.display = 'block';
                        }
                    </script>

                </div>
            </div>
        </div>
    @endforeach
    {{-- Payment Details modal end --}}


    {{-- View modal start --}}
    @foreach ($bill_data as $item)
        <div class="modal fade view-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content custom-modal">
                    <div class="d-flex justify-content-end">
                        <h5 class="modal-title" id="exampleModalLabel"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container mt-5">
                            <div class="row">
                                <!-- Logo and Company Info -->
                                <div class="col-sm-5">
                                    <img src="{{ asset('upload_images/company_logo/' . $item->company->logo) }}"
                                        alt="Company Logo" height="auto" width="300px">
                                </div>
                                <div class="col-sm-7 text-end">
                                    <h1>{{ $item->company->name }}</h1>
                                    <p>
                                        {{ $item->company->phone }}<br>
                                        {{ $item->company->email }}<br>
                                        {{ $item->company->address }}
                                    </p>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <!-- Invoice To Information -->
                                <div class="col-sm-6">
                                    <h5>INVOICE TO:</h5>
                                    <p><strong>{{ $item->renter->name }}</strong></p>
                                    <p>{{ $item->renter->phone }}<br>{{ $item->renter->present_address }}</p>
                                </div>
                                <!-- Invoice Details -->
                                <div class="col-sm-6 text-end">
                                    <p>Status:
                                        <span
                                            class="{{ $item->status == '2' ? 'badge badge-success' : ($item->status == '1' ? 'badge badge-danger' : ($item->status == '3' ? 'badge badge-warning' : 'badge badge-warning')) }}">
                                            {{ $item->status == '2' ? 'Paid' : ($item->status == '1' ? 'Unpaid' : ($item->status == '3' ? 'Partial Paid' : 'Unknown')) }}
                                        </span>
                                    </p>
                                    <p>Invoice No: #{{ $item->invoice_no }}</p>
                                    <p>Invoice Month: {{ \Carbon\Carbon::parse($item->month)->format('F Y') }}</p>
                                    {{-- <p>End Date: {{ \Carbon\Carbon::parse($item->end_date)->format('M d, Y') }}</p> --}}
                                </div>
                            </div>
                            <!-- Table for invoice items -->
                            <div class="row mt-4">
                                <table class="table table-bordered">
                                    <thead>
                                        {{-- <tr>
                                            <th>Type</th>
                                            @if ($item->type == 'Electricity Bill')
                                                <th>Meter No. </th>
                                            @endif
                                            <th>Amount</th>
                                        </tr> --}}
                                    </thead>
                                    <tbody>
                                        @if ($item->rent_amount > 0)
                                            <tr>
                                                <td>Monthly Rent</td>
                                                {{-- <td>{{ $item->note }}</td> --}}
                                                <td>{{ number_format($item->rent_amount, 2) }} Tk</td>
                                            </tr>
                                        @endif
                                        @if ($item->electricity_bill > 0)
                                            <tr>
                                                <td>Electricity Bill</td>
                                                {{-- <td>{{ $item->note }}</td> --}}
                                                <td>{{ number_format($item->electricity_bill, 2) }} Tk</td>
                                            </tr>
                                        @endif
                                        @if ($item->gas_bill > 0)
                                            <tr>
                                                <td>Gas Bill</td>
                                                {{-- <td>{{ $item->note }}</td> --}}
                                                <td>{{ number_format($item->gas_bill, 2) }} Tk</td>
                                            </tr>
                                        @endif

                                        @if ($item->water_bill > 0)
                                            <tr>
                                                <td>Water Bill</td>
                                                {{-- <td>{{ $item->note }}</td> --}}
                                                <td>{{ number_format($item->water_bill, 2) }} Tk</td>
                                            </tr>
                                        @endif

                                        @if ($item->garbage_bill > 0)
                                            <tr>
                                                <td>Trash Bill</td>
                                                {{-- <td>{{ $item->note }}</td> --}}
                                                <td>{{ number_format($item->garbage_bill, 2) }} Tk</td>
                                            </tr>
                                        @endif

                                        @if ($item->security_bill > 0)
                                            <tr>
                                                <td>Security Bill</td>
                                                {{-- <td>{{ $item->note }}</td> --}}
                                                <td>{{ number_format($item->security_bill, 2) }} Tk</td>
                                            </tr>
                                        @endif

                                        @if ($item->service_charge > 0)
                                            <tr>
                                                <td>Service Charge</td>
                                                {{-- <td>{{ $item->note }}</td> --}}
                                                <td>{{ number_format($item->service_charge, 2) }} Tk</td>
                                            </tr>
                                        @endif


                                    </tbody>
                                </table>
                            </div>
                            <!-- Total and Due Amount -->
                            <div class="row mt-4">
                                <div class="col-sm-6">
                                    <h5>Total: {{ number_format($item->total_amount, 2) }} Tk</h5>
                                </div>
                                <div class="col-sm-6 text-end">
                                    <h5>Due Amount: {{ number_format($item->due_amount, 2) }} Tk</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- View modal end --}}
@endsection
@push('script_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Handle delete button click
            $('.delete-btn').on('click', function(e) {
                e.preventDefault(); // Prevent the default link action
                let deleteUrl = $(this).attr('href'); // Get the URL from the link

                // Show confirmation dialog
                if (confirm('Are you sure you want to delete this?')) {
                    // If "Yes", redirect to the delete route
                    window.location.href = deleteUrl;
                } else {
                    // If "No", do nothing
                    return false;
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('advance_deduction_check').addEventListener('change', function() {
                var advanceDeductionDiv = document.getElementById('advance_deduction_amount_div');
                var advanceDeductionInput = document.getElementById('advance_deduction_amount');


                console.log('Checkbox toggled:', this.checked);
                var originalTotalAmount = parseFloat(document.getElementById('advanve_left_amount')
                    .value) || 0;

                if (this.checked) {
                    advanceDeductionDiv.style.display = 'block';
                    advanceDeductionInput.value = originalTotalAmount;


                } else {

                    advanceDeductionDiv.style.display = 'none';

                }
            });
        });

        function advanceDeductionCheck(i) {

            var advanceDeductionDiv = document.getElementById('advance_deduction_amount_div-' + i);
            var advanceDeductionInput = document.getElementById('advance_deduction_amount-' + i);
            var advance_deduction_check = $('#advance_deduction_check-' + i);
            // console.log('Checkbox toggled:', advance_deduction_check);
            var originalTotalAmount = parseFloat(document.getElementById('advanve_left_amount-' + i)
                .value) || 0;
            if (advance_deduction_check.is(':checked')) {
                advanceDeductionDiv.style.display = 'block';
                advanceDeductionInput.value = originalTotalAmount;
            } else {
                advanceDeductionDiv.style.display = 'none';
            }

        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var advanceDeductionInput = document.getElementById('advance_deduction_amount');
            var advanceErrorMessage = document.getElementById('advance_error_message');

            advanceDeductionInput.addEventListener('input', function() {
                var advanceLeft = parseFloat(this.getAttribute('max'));
                var currentValue = parseFloat(this.value);

                if (currentValue > advanceLeft) {
                    advanceErrorMessage.textContent = 'Advance Deduction Amount cannot exceed ' +
                        advanceLeft;
                    advanceErrorMessage.style.display = 'block';
                    this.value = advanceLeft;
                } else {
                    advanceErrorMessage.style.display = 'none';
                }
            });
        });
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
                let selectedRenterId = "{{ old('filter_renter_id', request('filter_renter_id')) }}";

                if (unitId) {
                    $.ajax({
                        url: '/get-renter/' + unitId + '/' + floorId + '/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#filter_renter').empty().append(
                                '<option value="">বাসিন্দা নির্বাচন করুন</option>');
                            $.each(data.renter, function(key, value) {

                                console.log(selectedRenterId);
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
                    $('#filter_renter').empty().append('<option value="">বাসিন্দা নির্বাচন করুন</option>');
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
