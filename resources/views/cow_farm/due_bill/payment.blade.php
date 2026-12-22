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
                                বকেয়া বিল পেমেন্ট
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
                        <div class="shadow" style="width: 550px; margin:0px auto; padding:14px;">
                            <h5>বকেয়া বিল পেমেন্ট</h5>
                            <form action="{{ route('due-bill-payment-store') }}" method="POST">
                                @csrf
                                <div class="row pb-3">
                                    <div class="col-lg-6  my-2">
                                        <label class="" for="party_type">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                        <select class="form-control" name="party_type" id="party_type">
                                            <option value="">ডিস্ট্রিবিউশন পার্টি টাইপ নির্বাচন করুন</option>
                                            <option value="4"
                                                {{ old('party_type', request('party_type')) == 4 ? 'selected' : '' }}>Credit
                                                Sale Shop
                                            </option>
                                            <option value="5"
                                                {{ old('party_type', request('party_type')) == 5 ? 'selected' : '' }}>Credit
                                                Whole Sale
                                            </option>
                                            <option value="6"
                                                {{ old('party_type', request('party_type')) == 6 ? 'selected' : '' }}>Daily
                                                Home
                                                Delivery
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 my-2">
                                        <label class="" for="customer_id">ক্রেতা</label>
                                        <select class="form-control " name="customer_id" id="customer_id">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                    <div class="col-lg-6 my-2">
                                        <label class="" for="due_amount">বকেয়া পরিমাণ</label>
                                        <input type="number" class="form-control" value="0" name="due_amount"
                                            id="due_amount" readonly />
                                        <input type="hidden" class="form-control" name="hiddin_due" id="hiddin_due"
                                            readonly />
                                    </div>
                                    <div class="col-lg-6 my-2">
                                        <label class="" for="pay_amount">পেমেন্ট পরিমাণ</label>
                                        <input type="number" class="form-control" name="pay_amount" id="pay_amount"
                                            placeholder="পেমেন্ট পরিমাণ" />
                                    </div>
                                    <div class="col-lg-6 my-2">
                                        <label class="" for="discount_amount">অব্যবহারযোগ্য দুধের মূল্যছাড়</label>
                                        <input type="number" class="form-control" name="discount_amount"
                                            id="discount_amount" id="discount_amount"
                                            placeholder="অব্যবহারযোগ্য দুধের মূল্যছাড়" />
                                    </div>
                                    @php
                                        $defaultStartDate = now()->toDateString();
                                        $selectedDate =
                                            old('payment_date', request('payment_date')) ?: $defaultStartDate;

                                    @endphp

                                    <div class="col-lg-6 my-2">
                                        <label for="payment_date"> তারিখ</label>
                                        <input value="{{ $selectedDate }}" type="date" class="form-control"
                                            name="payment_date" />
                                    </div>




                                    <div class="col-md-4 d-flex align-items-center">
                                        <button type="submit" id="submit_button" class="btn btn-primary">
                                            <i class="fas fa-filter"></i> সংরক্ষণ করুন
                                        </button>
                                    </div>
                                    {{-- <div class="col-lg-1 mb-3 d-flex align-items-end">
                                        <button class="btn btn-success btn-block">
                                            <i class="fa fa-search"></i> সার্চ
                                        </button>
                                    </div> --}}

                                </div>
                            </form>
                        </div>
                        <div class="row" style="margin: 30px">
                            <form class="col-lg-12" action="{{ route('due-bill-payment-index') }}" method="POST">
                                @csrf
                                <input type="hidden" name="print" value="1">
                                <div class="row pb-3">
                                    <div class="col-lg-4  my-2">
                                        <label class="" for="fillter_party_type">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                        <select class="form-control" name="fillter_party_type" id="fillter_party_type">
                                            <option value="">ডিস্ট্রিবিউশন পার্টি টাইপ নির্বাচন করুন</option>
                                            <option value="4"
                                                {{ old('fillter_party_type', request('fillter_party_type')) == 4 ? 'selected' : '' }}>
                                                Credit
                                                Sale Shop
                                            </option>
                                            <option value="5"
                                                {{ old('fillter_party_type', request('fillter_party_type')) == 5 ? 'selected' : '' }}>
                                                Credit
                                                Whole Sale
                                            </option>
                                            <option value="6"
                                                {{ old('fillter_party_type', request('fillter_party_type')) == 6 ? 'selected' : '' }}>
                                                Daily
                                                Home
                                                Delivery
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-lg-4 my-2">
                                        <label class="" for="filter_customer_id">ক্রেতা</label>
                                        <select class="form-control " name="filter_customer_id" id="filter_customer_id">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                    @php
                                        $defaultStartDate = now()->startOfMonth()->toDateString();
                                        $selectedDate = old('start_date', request('start_date')) ?: $defaultStartDate;
                                        $selectedLastDate =
                                            old('end_date', request('end_date')) ?: now()->toDateString();
                                    @endphp


                                    <div class="col-lg-2 mb-3 d-flex align-items-end">
                                        <button class="btn btn-success btn-block">
                                            <i class="fa fa-search"></i> ফিল্টার
                                        </button>

                                    </div>
                                    <div class="col-lg-2 mb-3 d-flex align-items-end">
                                        <a href="{{ url('due-list-print?filter_customer_id=' . request()->get('filter_customer_id') . '&fillter_party_type=' . request()->get('fillter_party_type')) }}"
                                            target="_blank" class="btn btn-warning float-end ">
                                            <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                        </a>
                                    </div>

                                </div>
                            </form>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">ক্র/নং</th>
                                        <th class="text-center">ক্রেতা</th>
                                        <th class="text-center">ডিস্ট্রিবিউশন পার্টি টাইপ</th>
                                        <th class="text-center">বকেয়া পরিমাণ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $serial = ($due_payment_data->currentPage() - 1) * $due_payment_data->perPage();
                                        $total_paid = 0;
                                    @endphp

                                    {{-- @dd($due_payment_data) --}}
                                    @foreach ($due_payment_data as $p)
                                        @php
                                            $total_paid += $p->due_amount;
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ ++$serial }}</td>
                                            <td class="text-center">{{ $p->name ?? '' }}</td>
                                            <td class="text-center">{{ $p->distributionParty?->name ?? '' }}</td>
                                            <td class="text-center">{{ $p->due_amount ?? '--' }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <th colspan="3" class="text-right">মোট:</th>
                                        <th class="text-center">{{ $total_paid }} Tk.</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-right">সর্বমোট:</th>
                                        <th class="text-center">{{ $total_due_payment }} Tk.</th>
                                    </tr>
                                </tbody>

                            </table>
                            <div class="row pt-3">
                                <div class="col-lg-12">
                                    {{ $due_payment_data->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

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
                        url: '/get-milk-customer-due/' + partyType,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#customer_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.customers, function(key, value) {
                                let isSelected = selectedCustomerId == value.id ?
                                    'selected' : '';
                                $('#customer_id').append('<option value="' + value.id +
                                    '" data-due="' + value.due_amount + '" ' +
                                    isSelected + '>' + value.name + '</option>');
                            });
                            // Optional: Trigger change if needed
                        }
                    });
                } else {
                    $('#customer_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });
            $('#fillter_party_type').on('change', function() {
                let partyType = $(this).val();
                let selectedCustomerId =
                    "{{ old('filter_customer_id', request('filter_customer_id')) }}"; // Preselected value for floor
                if (partyType) {
                    $.ajax({
                        url: '/get-milk-customer-due/' + partyType,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#filter_customer_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.customers, function(key, value) {
                                let isSelected = selectedCustomerId == value.id ?
                                    'selected' : '';
                                $('#filter_customer_id').append('<option value="' +
                                    value.id +
                                    '" data-due="' + value.due_amount + '" ' +
                                    isSelected + '>' + value.name + '</option>');
                            });
                            // Optional: Trigger change if needed
                        }
                    });
                } else {
                    $('#filter_customer_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });
            if ($('#fillter_party_type').val()) {
                $('#fillter_party_type').trigger('change');
            }
            $('#customer_id').on('change', function() {
                let dueAmount = $(this).find(':selected').data('due');
                $('#due_amount').val(dueAmount || '');
                $('#hiddin_due').val(dueAmount || '');

            });


            $('#pay_amount, #discount_amount').on('input', function() {
                let dueAmount = parseFloat($('#hiddin_due').val()) || 0;
                let payAmount = parseFloat($('#pay_amount').val()) || 0;
                let discount = parseFloat($('#discount_amount').val()) || 0;

                let submitButton = $('#submit_button'); // Assuming your submit button has this ID
                let adjustedDue = dueAmount - discount; // Adjust due amount with discount

                if (payAmount > adjustedDue + 0.01) { // Fix floating-point precision issue
                    alert('পেমেন্ট পরিমাণ বকেয়া পরিমাণের চেয়ে বেশি হতে পারে না!');
                    $('#pay_amount').val(adjustedDue);
                    return;
                } else {
                    submitButton.prop('disabled', false); // Enable button if valid
                }

                // Update due amount dynamically
                let remainingAmount = adjustedDue - payAmount;
                $('#due_amount').val(remainingAmount);
            });
            if ($('#party_type').val()) {
                $('#party_type').trigger('change');
            }



        });
    </script>
@endpush
