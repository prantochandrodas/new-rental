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
                                ভাড়া বিল জেনারেট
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
                        <form action="{{ route('rental_bill_generate') }}" method="get">
                            <div class="row pb-3">
                                <div class="col-lg-4 input-parent-div">
                                    <label class="input-label-div" for="property_id">সম্পত্তি<i
                                            class="text-danger">*</i></label>
                                    <select name="property_id" id="property_id"
                                        class="form-control input-div-height form-select" required>
                                        <option value="">সম্পত্তি নির্বাচন করুন</option>
                                        <option value="all">সকল সম্পত্তি</option>
                                        @foreach ($properties as $item)
                                            <option {{ request('property_id') == $item->id ? 'selected' : '' }}
                                                value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-4 input-parent-div">
                                    <label class="input-label-div" for="floor_id">ফ্লোর<i class="text-danger">*</i></label>
                                    <select name="floor_id" id="floor_id"
                                        class="form-control input-div-height form-select">
                                        <option value="">ফ্লোর নির্বাচন করুন</option>
                                    </select>
                                </div>

                                <div class="col-lg-4 input-parent-div">
                                    <label class="input-label-div" for="unit_id"> ইউনিট<i class="text-danger">*</i></label>
                                    <select name="unit_id" id="unit_id" class="form-control input-div-height form-select">
                                        <option value="">ইউনিট নির্বাচন করুন</option>
                                    </select>
                                </div>


                                {{-- <div class="col-lg-4 pr-3 pt-3 pb-3">
                                    <label for="bill_type"> বিল টাইপ<i class="text-danger">*</i></label>
                                    <select name="bill_type" id="bill_types" class="form-control form-select">
                                        <option value="">বিলের টাইপ নির্বাচন করুন</option>
                                        <option value="1" selected {{ request('bill_type') == '1' ? 'selected' : '' }}>
                                            ইউটিলিটি বিল</option> <!-- Default selected -->
                                        <option value="2" {{ request('bill_type') == '2' ? 'selected' : '' }}>সার্ভিস
                                            চার্জ</option>
                                    </select>
                                </div> --}}

                                {{-- <div class="col-lg-4 pr-3 pt-3 pb-3" id="bill_category_container" style="display: block;">
                                    <!-- Initially visible -->
                                    <label for="bill_category">বিলের প্রকার<i class="text-danger">*</i></label>
                                    <select name="bill_category" id="bill_category" class="form-control form-select">
                                        <option value="">বিলের প্রকার</option>
                                        <option value="electricity_bill"
                                            {{ request('bill_category') == 'electricity_bill' ? 'selected' : '' }}>বিদ্যুৎ
                                            বিল</option>
                                        <option value="water_bill"
                                            {{ request('bill_category') == 'water_bill' ? 'selected' : '' }}>পানির বিল
                                        </option>
                                        <option value="gas_bill"
                                            {{ request('bill_category') == 'gas_bill' ? 'selected' : '' }}>গ্যাসের বিল
                                        </option>
                                        <option value="garbage_bill"
                                            {{ request('bill_category') == 'garbage_bill' ? 'selected' : '' }}>ময়লার বিল
                                        </option>
                                        <option value="security_bill"
                                            {{ request('bill_category') == 'security_bill' ? 'selected' : '' }}>নিরাপত্তা
                                            বিল</option>
                                    </select>
                                </div> --}}

                                {{--                                
                                <div class="col-lg-4 pr-3 pt-3 pb-3" id="gas_bill_container" style="display: none;">
                                    <label for="gas_bill_type">গ্যাস বিলের ধরন<i class="text-danger">*</i></label>
                                    <select name="gas_bill_type" id="gas_bill_type" class="form-control form-select"
                                        >
                                        <option>গ্যাস ব্যবহারের ধরন নির্বাচন করুন</option>
                                            <option {{ request('gas_bill_type') == 'prepaid' ? 'selected' : '' }} value="prepaid" selected>প্রিপেইড</option>
                                            <option {{ request('gas_bill_type') == 'postpaid' ? 'selected' : '' }} value="postpaid">পোস্টপেইড</option>

                                    </select>
                                </div> --}}

                                <div class="col-lg-3 p-3">
                                    <label for="month">মাস</label>
                                    <input type="month" class="form-control" name="month"
                                        value="{{ request('month') ? request('month') : date('Y-m') }}" />
                                </div>

                                <div class="col-lg-2 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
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
    @if (isset($renter) && count($renter) > 0)
        <div class="container mt-2">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card card-info card-outline">
                        <!-- /.card-body -->
                        <div class="card-body p-3">
                            <form action="{{ route('save_other_bill') }}" method="post" enctype="multipart/form-data"
                                id="other_bill_form">
                                @csrf
                                <table class="table table-bordered table-striped table-responsive">
                                    <thead class="bg-info">
                                        <tr>
                                            <th>
                                                <p style="width: 300px; text-align: center">সম্পত্তি, ফ্লোর, ইউনিট</p>
                                            </th>

                                            <th>
                                                <p style="width: 150px; text-align: center">নাম</p>
                                            </th>
                                            <th>
                                                <p style="width: 70px; text-align: center">মাস</p>
                                            </th>

                                            <th>
                                                <p style="width: 70px; text-align: center">ভাড়া</p>
                                            </th>
                                            <th>
                                                <p style="width: 150px; text-align: center">বিলের তারিখ
                                                </p>
                                            </th>
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">বিদ্যুৎ মিটার নং </p>
                                            </th> --}}
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">বিদ্যুৎ লাস্ট রিডিং তারিখ</p>
                                            </th> --}}
                                            <th>
                                                <p style="width: 150px; text-align: center">সর্বোশেষ রিডিং</p>
                                            </th>
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">বিদ্যুৎ কারেন্ট রিডিং তারিখ</p>
                                            </th> --}}
                                            <th>
                                                <p style="width: 150px; text-align: center">বর্তমান রিডিং</p>
                                            </th>
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">বিদ্যুৎ ইউনিট হার</p>
                                            </th> --}}
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">বিদ্যুৎ ব্যবহারের পরিমাণ</p>
                                            </th> --}}
                                            <th>
                                                <p style="width: 70px; text-align: center">বিদ্যুৎ বিল</p>
                                            </th>
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">গ্যাস মিটার নং </p>
                                            </th> --}}
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">গ্যাস লাস্ট রিডিং তারিখ</p>
                                            </th> --}}
                                            <th>
                                                <p style="width: 150px; text-align: center">সর্বোশেষ রিডিং</p>
                                            </th>
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">গ্যাস কারেন্ট রিডিং তারিখ </p>
                                            </th> --}}
                                            <th>
                                                <p style="width: 150px; text-align: center">বর্তমান রিডিং</p>
                                            </th>
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">গ্যাস ইউনিট হার</p>
                                            </th> --}}
                                            {{-- <th>
                                                <p style="width: 150px; text-align: center">গ্যাস ব্যবহারের পরিমাণ</p>
                                            </th> --}}
                                            <th>
                                                <p style="width: 70px; text-align: center">গ্যাস বিল</p>
                                            </th>

                                            <th>
                                                <p style="width: 70px; text-align: center">সার্ভিস</p>
                                            </th>
                                            <th>
                                                <p style="width: 70px; text-align: center">পানির বিল</p>
                                            </th>
                                            <th>
                                                <p style="width: 70px; text-align: center">ময়লার</p>
                                            </th>
                                            <th>
                                                <p style="width: 70px; text-align: center">নিরাপত্তা</p>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 0; @endphp
                                        {{-- @dd($renter) --}}
                                        @foreach ($renter as $item)
                                            @if ($item->bill && $item->bill->status && optional($item->bill)->month == request('month') && $item->bill->status != 1)
                                                <tr style="background-color: #85da66;">
                                                    <td>
                                                        <p style="width: 300px; text-align: center;">
                                                            {{ $item->property ? $item->property->name : '' }},
                                                            {{ $item->floor ? $item->floor->floor_name : '' }},
                                                            {{ $item->unit ? $item->unit->unit_name : '' }}</p>
                                                    </td>

                                                    <td>
                                                        <p style="width: 150px; text-align: center">
                                                            {{ $item->name ? $item->name : '' }}</p>
                                                    </td>
                                                    <td>
                                                        <p style="width: 70px; text-align: center">
                                                            {{ $month ? $month : '' }}
                                                        </p>
                                                    </td>

                                                    <td> <input type="number" class="form-control" name="rent_amount[]"
                                                            value="{{ optional($item->bill)->rent_amount !== null ? optional($item->bill)->rent_amount : ($item->unit ? $item->unit->rent_amount : '') }}"
                                                            readonly>
                                                    </td>
                                                    <td>

                                                        <input type="date" class="form-control" name="bill_date[]"
                                                            value="{{ optional($item->bill)->bill_date !== null ? optional($item->bill)->bill_date : now()->format('Y-m-d') }}"
                                                            readonly>
                                                    </td>
                                                    {{-- <td><input type="text" class="form-control" name="meter_number[]"
                                                            style="width: 150px"
                                                            value="{{ $item->unit->meter ? $item->unit->meter->meter_number : '' }}"
                                                            disabled>
                                                    </td> --}}
                                                    {{-- electricity last_reading_date  --}}
                                                    {{-- <td>
                                                        <input type="date" class="form-control"
                                                            name="last_reading_date[]"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->last_reading_date && optional($item->bill)->month == request('month') ? optional($item->bill)->last_reading_date : '' }}"
                                                            readonly>
                                                    </td> --}}
                                                    {{-- electricity last_reading  --}}

                                                    <td>
                                                        <input type="number" class="form-control" name="last_reading[]"
                                                            style="width: 150px" oninput="calculateAmount(this)"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->last_reading && optional($item->bill)->month == request('month') ? optional($item->bill)->last_reading : '' }}"
                                                            readonly>
                                                    </td>
                                                    {{-- electricity current_reading_date  --}}
                                                    {{-- <td><input type="date" class="form-control"
                                                            name="current_reading_date[]"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->current_reading_date && optional($item->bill)->month == request('month') ? optional($item->bill)->current_reading_date : '' }}"
                                                            readonly>
                                                    </td> --}}
                                                    {{-- electricity current_reading  --}}
                                                    <td><input type="number" class="form-control"
                                                            name="current_reading[]" style="width: 150px"
                                                            oninput="calculateAmount(this)"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->current_reading && optional($item->bill)->month == request('month') ? optional($item->bill)->current_reading : '' }}"
                                                            readonly>
                                                    </td>

                                                    {{-- electricity unit_rate  --}}
                                                    {{-- <td></td> --}}
                                                    <input type="hidden" class="form-control" name="unit_rate[]"
                                                        style="width: 150px"
                                                        value="{{ $item->unit ? $item->unit->e_rate_per_unit : '' }}"
                                                        readonly>

                                                    {{-- electricity usage_amount  --}}
                                                    {{-- <td></td> --}}
                                                    <input type="hidden" class="form-control" name="usage_amount[]"
                                                        value="{{ optional($item->bill)->current_reading && optional($item->bill)->last_reading && optional($item->bill)->month == request('month') ? optional($item->bill)->current_reading - optional($item->bill)->last_reading : '' }}"
                                                        readonly>

                                                    @if ($item->unit->e_rate_per_unit === null)
                                                        {{-- electricity total_ele_bill_amount  --}}
                                                        <td>
                                                            <input type="number" class="form-control" readonly
                                                                name="total_ele_bill_amount[]" style="width: 70px"
                                                                value="{{ optional($item->bill)->electricity_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->electricity_bill : ($item->unit ? $item->unit->electricity_bill : '') }}">
                                                        </td>
                                                    @elseif ($item->unit->e_rate_per_unit !== null)
                                                        {{-- electricity total_ele_bill_amount  --}}
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                name="total_ele_bill_amount[]" readonly
                                                                style="width: 70px"
                                                                value="{{ optional($item->bill)->electricity_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->electricity_bill : ($item->unit ? $item->unit->electricity_bill : '') }}">
                                                        </td>
                                                    @endif

                                                    {{-- end electricity  --}}

                                                    {{-- gas  --}}
                                                    {{-- <td><input type="text" class="form-control"
                                                            name="gas_meter_number[]" style="width: 150px"
                                                            value="{{ $item->unit->gas_meter_no ? $item->unit->gas_meter_no : '' }}"
                                                            readonly>
                                                    </td> --}}

                                                    {{-- <td><input type="date" class="form-control" style="width: 150px"
                                                            name="gas_last_reading_date[]"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->gas_last_reading_date && optional($item->bill)->month == request('month') ? optional($item->bill)->gas_last_reading_date : '' }}"
                                                            readonly>
                                                    </td> --}}

                                                    <td><input type="number" style="width: 150px" class="form-control"
                                                            name="gas_last_reading[]" oninput="calculateGasAmount(this)"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->gas_last_reading && optional($item->bill)->month == request('month') ? optional($item->bill)->gas_last_reading : '' }}"
                                                            readonly>
                                                    </td>

                                                    {{-- <td><input type="date" style="width: 150px" class="form-control"
                                                            name="gas_current_reading_date[]"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->gas_current_reading_date && optional($item->bill)->month == request('month') ? optional($item->bill)->gas_current_reading_date : '' }}"
                                                            readonly>
                                                    </td> --}}

                                                    <td><input type="number" style="width: 150px" class="form-control"
                                                            name="gas_current_reading[]"
                                                            oninput="calculateGasAmount(this)"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->gas_current_reading && optional($item->bill)->month == request('month') ? optional($item->bill)->gas_current_reading : '' }}"
                                                            readonly>
                                                    </td>
                                                    <input type="hidden" style="width: 150px" class="form-control"
                                                        name="gas_unit_rate[]"
                                                        value="{{ $item->unit ? $item->unit->g_rate_per_unit : '' }}"
                                                        disabled readonly>
                                                    {{-- <td></td> --}}
                                                    <input type="hidden" style="width: 150px" class="form-control"
                                                        name="gas_usage_amount[]" readonly
                                                        value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->gas_current_reading - optional($item->bill)->gas_last_reading : '' }}"
                                                        readonly>
                                                    {{-- <td>
                                                    </td> --}}
                                                    @if ($item->unit->g_rate_per_unit === null)
                                                        <td><input type="number" style="width: 70px"
                                                                class="form-control" name="total_gas_bill_amount[]"
                                                                value="{{ optional($item->bill)->gas_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->gas_bill : ($item->unit ? $item->unit->gas_bill : '') }}"
                                                                readonly></td>
                                                    @elseif ($item->unit->e_rate_per_unit !== null)
                                                        <td><input type="number" style="width: 70px"
                                                                class="form-control" name="total_gas_bill_amount[]"
                                                                readonly
                                                                value="{{ optional($item->bill)->gas_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->gas_bill : ($item->unit ? $item->unit->gas_bill : '') }}">
                                                        </td>
                                                    @endif






                                                    {{-- end gas  --}}
                                                    <td> <input type="number" class="form-control"
                                                            name="service_charge[]"
                                                            value="{{ optional($item->bill)->service_charge !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->service_charge : ($item->unit ? $item->unit->service_charge : '') }}"
                                                            style="width: 70px" readonly>
                                                    </td>
                                                    <td> <input type="number" class="form-control" name="water_bill[]"
                                                            value="{{ optional($item->bill)->water_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->water_bill : ($item->unit ? $item->unit->water_bill : '') }}"
                                                            style="width: 70px" readonly>
                                                    </td>
                                                    <td> <input type="number" class="form-control" name="garbage_bill[]"
                                                            value="{{ optional($item->bill)->garbage_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->garbage_bill : ($item->unit ? $item->unit->trash_bill : '') }}"
                                                            style="width: 70px" readonly>
                                                    </td>
                                                    <td> <input type="number" class="form-control"
                                                            name="security_bill[]"
                                                            value="{{ optional($item->bill)->security_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->security_bill : ($item->unit ? $item->unit->security_bill : '') }}"
                                                            style="width: 70px" readonly>
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td>
                                                        <p style="width: 300px; text-align: center;">
                                                            {{ $item->property ? $item->property->name : '' }},
                                                            {{ $item->floor ? $item->floor->floor_name : '' }},
                                                            {{ $item->unit ? $item->unit->unit_name : '' }}</p>
                                                    </td>

                                                    <td>
                                                        <p style="width: 150px; text-align: center">
                                                            {{ $item->name ? $item->name : '' }}</p>
                                                    </td>
                                                    <td>
                                                        <p style="width: 70px; text-align: center">
                                                            {{ $month ? $month : '' }}
                                                        </p>
                                                    </td>
                                                    <td> <input type="number" class="form-control" name="rent_amount[]"
                                                            value="{{ optional($item->bill)->rent_amount !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->rent_amount : ($item->unit ? $item->unit->rent_amount : '') }}">
                                                        <div class="invalid-feedback rent_amount_error"></div>
                                                    </td>

                                                    <td>
                                                        @if (auth()->user()->role == 'SuperAdmin')
                                                            <input type="date" class="form-control" name="bill_date[]"
                                                                value="{{ optional($item->bill)->bill_date !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->bill_date : now()->format('Y-m-d') }}">
                                                            <div class="invalid-feedback bill_date_error"></div>
                                                        @else
                                                            <input type="date" class="form-control" name="bill_date[]"
                                                                value="{{ optional($item->bill)->bill_date !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->bill_date : now()->format('Y-m-d') }}"
                                                                readonly onkeydown="return false" onpaste="return false"
                                                                onmousedown="return false">
                                                            <div class="invalid-feedback bill_date_error"></div>
                                                        @endif

                                                    </td>
                                                    {{-- electricity meter_number  --}}

                                                    {{-- <td><input type="text" class="form-control" name="meter_number[]"
                                                            style="width: 150px"
                                                            value="{{ $item->unit->meter ? $item->unit->meter->meter_number : '' }}"
                                                            disabled>
                                                    </td> --}}
                                                    {{-- electricity last_reading_date  --}}
                                                    {{-- <td>
                                                        <input type="date" class="form-control"
                                                            name="last_reading_date[]"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->last_reading_date : '' }}">
                                                        <span class="error text-danger">
                                                            @error('last_reading_date.' . $loop->index)
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                    </td> --}}
                                                    {{-- electricity last_reading  --}}

                                                    <td>
                                                        <input type="number" class="form-control" name="last_reading[]"
                                                            style="width: 150px" oninput="calculateAmount(this)"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->last_reading : '' }}">
                                                    </td>
                                                    {{-- electricity current_reading_date  --}}
                                                    {{-- <td><input type="date" class="form-control"
                                                            name="current_reading_date[]"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->current_reading_date : '' }}">
                                                    </td> --}}
                                                    {{-- electricity current_reading  --}}
                                                    <td><input type="number" class="form-control"
                                                            name="current_reading[]" style="width: 150px"
                                                            oninput="calculateAmount(this)"
                                                            {{ $item->unit->e_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->current_reading : '' }}">
                                                    </td>

                                                    {{-- electricity unit_rate  --}}
                                                    {{-- <td></td> --}}
                                                    <input type="hidden" class="form-control" name="unit_rate[]"
                                                        style="width: 150px"
                                                        value="{{ $item->unit ? $item->unit->e_rate_per_unit : '' }}"
                                                        disabled>

                                                    {{-- electricity usage_amount  --}}
                                                    {{-- <td></td> --}}
                                                    <input type="hidden" class="form-control" name="usage_amount[]"
                                                        value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->current_reading - optional($item->bill)->last_reading : '' }}"
                                                        readonly>

                                                    @if ($item->unit->e_rate_per_unit === null)
                                                        {{-- electricity total_ele_bill_amount  --}}
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                name="total_ele_bill_amount[]" style="width: 70px"
                                                                value="{{ optional($item->bill)->month == request('month') && $item->bill->electricity_bill !== null
                                                                    ? optional($item->bill)->electricity_bill
                                                                    : $item->unit->electricity_bill }}">
                                                        </td>
                                                    @elseif ($item->unit->e_rate_per_unit !== null)
                                                        {{-- electricity total_ele_bill_amount  --}}
                                                        <td><input type="number" class="form-control"
                                                                name="total_ele_bill_amount[]" readonly
                                                                style="width: 70px"
                                                                value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->electricity_bill : '' }}">
                                                        </td>
                                                    @endif

                                                    {{-- end electricity  --}}

                                                    {{-- gas  --}}
                                                    {{-- <td><input type="text" class="form-control"
                                                            name="gas_meter_number[]" style="width: 150px"
                                                            value="{{ $item->unit->gas_meter_no ? $item->unit->gas_meter_no : '' }}"
                                                            readonly>
                                                    </td> --}}

                                                    {{-- <td><input type="date" class="form-control" style="width: 150px"
                                                            name="gas_last_reading_date[]"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->gas_last_reading_date : '' }}">
                                                    </td> --}}

                                                    <td><input type="number" style="width: 150px" class="form-control"
                                                            name="gas_last_reading[]" oninput="calculateGasAmount(this)"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->gas_last_reading : '' }}">
                                                    </td>

                                                    {{-- <td><input type="date" style="width: 150px" class="form-control"
                                                            name="gas_current_reading_date[]"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->gas_current_reading_date : '' }}">
                                                    </td> --}}

                                                    <td><input type="number" style="width: 150px" class="form-control"
                                                            name="gas_current_reading[]"
                                                            oninput="calculateGasAmount(this)"
                                                            {{ $item->unit->g_rate_per_unit === null ? 'disabled' : '' }}
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->gas_current_reading : '' }}">
                                                    </td>
                                                    <input type="hidden" style="width: 150px" class="form-control"
                                                        name="gas_unit_rate[]"
                                                        value="{{ $item->unit ? $item->unit->g_rate_per_unit : '' }}"
                                                        disabled>
                                                    {{-- <td></td> --}}
                                                    <input type="hidden" style="width: 150px" class="form-control"
                                                        name="gas_usage_amount[]" readonly
                                                        value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->gas_current_reading - optional($item->bill)->gas_last_reading : '' }}">
                                                    {{-- <td>
                                                    </td> --}}
                                                    @if ($item->unit->g_rate_per_unit === null)
                                                        <td>
                                                            <input type="number" style="width: 70px"
                                                                class="form-control" name="total_gas_bill_amount[]"
                                                                value="{{ optional($item->bill)->gas_bill !== null && optional($item->bill)->month == request('month')
                                                                    ? $item->bill->gas_bill
                                                                    : optional($item->unit)->gas_bill ?? '' }}">
                                                        </td>
                                                    @elseif ($item->unit->e_rate_per_unit !== null)
                                                        <td><input type="number" style="width: 70px"
                                                                class="form-control" name="total_gas_bill_amount[]"
                                                                readonly
                                                                value="{{ optional($item->bill)->gas_bill !== null && optional($item->bill)->month == request('month')
                                                                    ? $item->bill->gas_bill
                                                                    : optional($item->unit)->gas_bill ?? '' }}">
                                                        </td>
                                                    @endif






                                                    {{-- end gas  --}}
                                                    <td> <input type="number" class="form-control"
                                                            name="service_charge[]"
                                                            value="{{ optional($item->bill)->service_charge !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->service_charge : ($item->unit ? $item->unit->service_charge : '') }}"
                                                            style="width: 70px">
                                                    </td>
                                                    <td> <input type="number" class="form-control" name="water_bill[]"
                                                            value="{{ optional($item->bill)->water_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->water_bill : ($item->unit ? $item->unit->water_bill : '') }}"
                                                            style="width: 70px">
                                                    </td>
                                                    <td> <input type="number" class="form-control" name="garbage_bill[]"
                                                            value="{{ optional($item->bill)->garbage_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->garbage_bill : ($item->unit ? $item->unit->trash_bill : '') }}"
                                                            style="width: 70px">
                                                    </td>
                                                    <td> <input type="number" class="form-control"
                                                            name="security_bill[]"
                                                            value="{{ optional($item->bill)->security_bill !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->security_bill : ($item->unit ? $item->unit->security_bill : '') }}"
                                                            style="width: 70px">
                                                    </td>
                                            @endif





                                            <input type="hidden" name="renter_id[]" value="{{ $item->id }}">
                                            <input type="hidden" name="unit_id[]" value="{{ $item->unit_id }}">
                                            <input type="hidden" name="property_id[]" value="{{ $item->property_id }}">
                                            <input type="hidden" name="floor_id[]" value="{{ $item->floor_id }}">
                                            <input type="hidden" name="month[]" value="{{ $month }}">
                                            <input type="hidden" name="bill_type" value="{{ request('bill_type') }}">
                                            <input type="hidden" name="bill_category"
                                                value="{{ request('bill_category') }}">

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <button type="submit" class="btn btn-success">তৈরি করুন</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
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
@endpush
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




<script>
    function calculateGasAmount(inputElement) {
        // Get the row index dynamically
        var row = inputElement.closest('tr');

        // Get values from the input fields in the same row
        var lastReading = parseFloat(row.querySelector('[name="gas_last_reading[]"]').value) || 0;
        var currentReading = parseFloat(row.querySelector('[name="gas_current_reading[]"]').value) || 0;
        var ratePerUnit = parseFloat(row.querySelector('[name="gas_unit_rate[]"]').value) || 0;


        console.log(lastReading, currentReading)
        // Calculate usage amount
        var usageAmount = currentReading - lastReading;
        if (usageAmount < 0) {
            usageAmount = 0;
        }

        // Calculate total amount
        var totalAmount = usageAmount * ratePerUnit;

        // Update the usage amount and total amount in the corresponding fields
        row.querySelector('[name="gas_usage_amount[]"]').value = usageAmount.toFixed(2);
        row.querySelector('[name="total_gas_bill_amount[]"]').value = totalAmount.toFixed(2);
    }
</script>



<script>
    function calculateAmount(inputElement) {
        // Get the row index dynamically
        var row = inputElement.closest('tr');

        // Get values from the input fields in the same row
        var lastReading = parseFloat(row.querySelector('[name="last_reading[]"]').value) || 0;
        var currentReading = parseFloat(row.querySelector('[name="current_reading[]"]').value) || 0;
        var ratePerUnit = parseFloat(row.querySelector('[name="unit_rate[]"]').value) || 0;

        // Calculate usage amount
        var usageAmount = currentReading - lastReading;
        if (usageAmount < 0) {
            usageAmount = 0;
        }

        // Calculate total amount
        var totalAmount = usageAmount * ratePerUnit;

        // Update the usage amount and total amount in the corresponding fields
        row.querySelector('[name="usage_amount[]"]').value = usageAmount.toFixed(2);
        row.querySelector('[name="total_ele_bill_amount[]"]').value = totalAmount.toFixed(2);
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const billCategory = document.getElementById('bill_category');
        const gasBillContainer = document.getElementById('gas_bill_container');

        // Function to toggle gas bill container
        function toggleGasBillContainer() {
            if (billCategory.value === 'gas_bill') {
                gasBillContainer.style.display = 'block';
            } else {
                gasBillContainer.style.display = 'none';
            }
        }

        // Initial check
        toggleGasBillContainer();

        // Add event listener to the bill category select field
        billCategory.addEventListener('change', toggleGasBillContainer);
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // JavaScript to toggle visibility based on selection
        const billTypeDropdown = document.getElementById('bill_types');
        const billCategoryContainer = document.getElementById('bill_category_container');

        if (!billTypeDropdown || !billCategoryContainer) {
            console.error('Element not found: Ensure correct IDs for bill_types and bill_category_container');
            return;
        }

        billTypeDropdown.addEventListener('change', function() {
            console.log(this.value);
            if (this.value === "1") {
                billCategoryContainer.style.display = 'block'; // Show the bill category dropdown
            } else {
                billCategoryContainer.style.display = 'none'; // Hide the bill category dropdown
            }
        });

        // Trigger the change event on page load to set the initial visibility
        billTypeDropdown.dispatchEvent(new Event('change'));
    });
</script>

<script>
    $(document).ready(function() {

        // Function to get query parameter from URL
        function getQueryParam(name) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(name);
        }

        // Check if 'property_id' exists in the URL
        let propertyId = getQueryParam('property_id');
        let floorId = getQueryParam('floor_id');
        let unitId = getQueryParam('unit_id');

        if (propertyId) {
            // Trigger the Ajax request if property_id exists in the URL
            $.ajax({
                url: '/get-floors-by-property/' + propertyId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
                    $.each(data.floors, function(key, value) {
                        $('#floor_id').append('<option value="' + value.id + '">' + value
                            .floor_name + '</option>');
                    });


                    if (floorId) {
                        $('#floor_id').val(floorId); // Select the floor if it matches
                    }


                    // if (unitId) {
                    //     $('#unit_id').val(unitId); // Select the unit if available
                    // } else {
                    //     $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
                    // }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error); // Log error if request fails
                }
            });
        } else {
            // If property_id is not in the URL, reset the dropdowns
            $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
            $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        }

        if (floorId) {
            $.ajax({
                url: '/get-units-floor-wise/' + floorId + '/' + propertyId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#unit_id').empty().append(
                        '<option value="">ইউনিট নির্বাচন করুন</option>');
                    $.each(data.units, function(key, value) {
                        $('#unit_id').append('<option value="' + value.id +
                            '">' + value.unit_name + '</option>');
                    });
                    if (unitId) {
                        $('#unit_id').val(unitId);
                    }

                }
            });
        } else {
            $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        }

        // Trigger change event if property_id is found in the URL
        $('#property_id').on('change', function() {
            let propertyId = $(this).val();
            if (propertyId) {
                $.ajax({
                    url: '/get-floors-by-property/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#floor_id').empty().append(
                            '<option value="">ফ্লোর নির্বাচন করুন</option>');
                        $.each(data.floors, function(key, value) {
                            $('#floor_id').append('<option value="' + value.id +
                                '">' + value.floor_name + '</option>');
                        });
                    }
                });
            } else {
                $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
                $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
            }
        });



        $('#floor_id').on('change', function() {
            let floorId = $(this).val();
            let propertyId = $('#property_id').val();
            if (floorId) {
                $.ajax({
                    url: '/get-units-floor-wise/' + floorId + '/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append(
                            '<option value="">ইউনিট নির্বাচন করুন</option>');
                        $.each(data.units, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id +
                                '">' + value.unit_name + '</option>');
                        });
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
            }
        });
    });
</script>
