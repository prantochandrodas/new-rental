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
                        <form action="{{ route('payment-list.index') }}" method="POST">
                            @csrf
                            <div class="row pb-3">

                                <div class="col-lg-3  my-2">
                                    <label class="" for="party_type">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                    <select class="form-control" name="party_type" id="party_type">
                                        <option value="">ডিস্ট্রিবিউশন পার্টি টাইপ নির্বাচন করুন</option>
                                        @foreach ($distribution_parties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('party_type', request('party_type')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 my-2">
                                    <label class="" for="customer_id">ক্রেতা</label>
                                    <select class="form-control " name="customer_id" id="customer_id">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>


                                <div class="col-lg-3  my-2">
                                    <label class="" for="payment_type">পেমেন্ট ধরণ</label>
                                    <select class="form-control" name="payment_type">
                                        <option value="">পেমেন্ট ধরণ নির্বাচন করুন</option>
                                        <option value="1"
                                            {{ old('payment_type', request('payment_type')) == 1 ? 'selected' : '' }}>
                                            Sales Payment
                                        </option>
                                        <option value="2"
                                            {{ old('payment_type', request('payment_type')) == 2 ? 'selected' : '' }}>
                                            Due Payment
                                        </option>
                                    </select>
                                </div>
                                <div class="col-lg-3  my-2">
                                    <label class="" for="start_date">শুরুর তারিখ</label>
                                    <input value="{{ old('start_date', request('start_date')) }}" type="date"
                                        class="form-control" name="start_date" />

                                </div>
                                <div class="col-lg-3  my-2">
                                    <label class="" for="end_date">শেষ তারিখ</label>
                                    <input value="{{ old('end_date', request('end_date')) }}" type="date"
                                        class="form-control" name="end_date" />
                                </div>


                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                                <div class="col-lg-2 mb-3 d-flex align-items-end">
                                    <a href="{{ url('payment-list-print?customer_id=' . request()->get('customer_id') . '&type=' . request()->get('type') . '&payment_type=' . request()->get('payment_type') . '&status=' . request()->get('status') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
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
                        <div class="row">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">ক্র/নং</th>
                                        <th class="text-center">পেমেন্টের তারিখ</th>
                                        {{-- <th class="text-center">ইনভয়েস</th>
                                        <th class="text-center">বিক্রয় ইনভয়েস</th> --}}
                                        <th class="text-center">ডিস্ট্রিবিউশন পার্টি টাইপ</th>
                                        <th class="text-center">ক্রেতা</th>
                                        <th class="text-center">পেমেন্টের ধরণ</th>
                                        <th class="text-center">পরিশোধ পরিমাণ</th>
                                        <th class="text-center">অ্যাকশন</th>
                                        <th class="text-center">স্ট্যাটাস</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $serial = ($payment_data->currentPage() - 1) * $payment_data->perPage();
                                        $total_paid = 0;
                                    @endphp

                                    {{-- @dd($payment_data) --}}
                                    @foreach ($payment_data as $p)
                                        <tr>
                                            <td class="text-center">{{ ++$serial }}</td>

                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($p->payment_date)->format('d F Y') }}
                                            </td>
                                            {{-- <td class="text-center">{{ $p->inv_no ?? '' }}</td>
                                            <td class="text-center">{{ $p->sale?->invoice_number ?? '' }}</td> --}}

                                            <td class="text-center">{{ $p->distributor?->name ?? '--' }}</td>
                                            <td class="text-center">{{ $p->customer?->name ?? '--' }}</td>

                                            <td class="text-center">
                                                {{ $p->payment_type == 1 ? 'Sales Payment' : 'Due Payment' }}</td>
                                            @php

                                                $total_paid += $p->amount;
                                            @endphp
                                            <td class="text-center">{{ $p->amount ?? '' }}</td>


                                            <td class="text-center">
                                                {{-- <a data-toggle="modal" data-target=".new-modal-{{ $p->id }}"
                                                    style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                    <i class="fas fa-eye"></i>
                                                </a> --}}
                                                <a href="{{ route('money_recipt_print', $p->id) }}"
                                                    style="padding:2px; color:white" class="btn btn-xs btn-primary mr-1"
                                                    target="_blank">
                                                    <i class="fa fa-print"></i>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                @if ($p->status == 1)
                                                    <p class="text-success">Approved</p>
                                                @elseif($p->status == 2 && auth()->user()->role == 'SuperAdmin')
                                                    <a style="cursor: pointer;" data-toggle="modal"
                                                        data-target=".view-modal-{{ $p->id }}"
                                                        class="text-warning">Pending</a>
                                                @elseif($p->status == 2 && auth()->user()->role == 'Admin')
                                                    <a style="cursor: pointer;" class="text-warning">Pending</a>
                                                @elseif($p->status == 3)
                                                    <p class="text-danger">Cancelled</p>
                                                @endif
                                            </td>

                                        </tr>
                                    @endforeach
                                    <tr>
                                        <th colspan="5" class="text-right">মোট:</th>
                                        <th class="text-center">{{ $total_paid }} Tk.</th>
                                        <th colspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="5" class="text-right">সর্বমোট:</th>
                                        <th class="text-center">{{ $totalPayment }} Tk.</th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tbody>

                            </table>
                            <div class="row pt-3">
                                <div class="col-lg-12">
                                    {{ $payment_data->links() }}
                                </div>
                            </div>
                        </div>
                        @foreach ($payment_data as $item)
                            <div class="modal fade view-modal-{{ $item->id }}" id="modal-{{ $item->id }}"
                                tabindex="-1" role="dialog" aria-labelledby="modalLabel-{{ $item->id }}"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                    <div class="modal-content custom-modal">
                                        <div class="d-flex justify-content-end">

                                            <button type="button" class="close p-4" data-dismiss="modal"
                                                aria-label="Close">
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
                                            <a href="{{ route('milk_sale_approve', $item->id) }}" type="button"
                                                class="btn btn-success"
                                                onclick="approvePayment({{ $item->id }})">অনুমোদন </a>
                                            <a href="{{ route('milk_sale_cancel', $item->id) }}" type="button"
                                                class="btn btn-danger" onclick="cancelPayment({{ $item->id }})">বাতিল
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "একটি নির্বাচন করুন",
            allowClear: true,
            width: '100%'
        });
    });
</script>
@push('script_js')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery (required by Select2) -->


    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
@endpush
@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#party_type').on('change', function() {
                let partyType = $(this).val();
                let selectedCustomerId =
                    "{{ old('customer_id', request('customer_id')) }}"; // Preselected value for floor


                if (partyType) {
                    $.ajax({
                        url: '/get-milk-customer/' + partyType,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#customer_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.customers, function(key, value) {
                                let isSelected = selectedCustomerId == value.id ?
                                    'selected' : '';
                                $('#customer_id').append('<option value="' + value.id +
                                    '" ' + isSelected + '>' + value.name +
                                    '</option>');
                            });
                            // Optional: Trigger change if needed
                        }
                    });
                } else {
                    $('#customer_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });
            if ($('#party_type').val()) {
                $('#party_type').trigger('change');
            }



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
