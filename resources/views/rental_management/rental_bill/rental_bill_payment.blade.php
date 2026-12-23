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
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
                                বিল গ্রহণ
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
                        <form action="{{ route('rental-payment') }}" method="get" id="getBillForm">
                            <div class="row pb-3">
                                <div class="col-lg-4 input-parent-div">
                                    <label class="input-label-div" for="property_id">সম্পত্তি<i
                                            class="text-danger">*</i></label>
                                    <select name="property_id" id="property_id"
                                        class="form-control input-div-height form-select">
                                        <option value="">সম্পত্তি নির্বাচন করুন</option>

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

                                <div class="col-lg-4  mt-3">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="renter_id">বাসিন্দা</label>
                                        <select class="form-control input-div-height" name="renter_id" id="filter_renter">
                                            <option value="">বাসিন্দা নির্বাচন করুন</option>

                                        </select>
                                    </div>

                                </div>
                                <div class="col-lg-4 mt-3">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="unit_id"> বারকোড</label>
                                        <input type="text" class="form-control input-div-height" id="barcode"
                                            name="barcode" value="{{ request('barcode') }}" placeholder="বারকোড">
                                    </div>

                                </div>
                                <div class="col-lg-3 mb-3 d-flex align-items-end">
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

    @if ($bill_data !== null)
        <div class="container mt-2">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card card-info card-outline">
                        <!-- /.card-body -->
                        <div class="card-body p-3">
                            <form id="rentPaymentForm" action="{{ route('save_rental_payment') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="form_token"
                                    value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                                <div>
                                    <h6>বাসিন্দার বকেয়া</h6>
                                </div>
                                <table class="styled-table" id="due-table">
                                    <thead>
                                        <tr>
                                            <th>ক্র/নং</th>
                                            <th>বিল নম্বর</th>
                                            <th>মাস</th>
                                            <th>বকেয়া</th>
                                            <th>পরিশোধের পরিমান</th>
                                            <th>বর্তমান বকেয়া</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total_due = 0;
                                            $total_paid = 0;
                                            $total_current_due = 0;
                                        @endphp
                                        {{-- @dd($bill_data) --}}
                                        @foreach ($bill_data as $item)
                                            {{-- @dd($item) --}}
                                            <tr>
                                                <td>{{ $loop->iteration }}
                                                </td>
                                                <td>{{ $item->invoice_no }}
                                                    <input type="hidden" name="payment[{{ $item->id }}][bill_id]"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="renter_id"
                                                        value="{{ $item->renter_id }}">
                                                    <input type="hidden" name="unit_id" value="{{ $item->unit_id }}">
                                                    <input type="hidden" name="payment_month"
                                                        value="{{ now()->format('Y-m') }}">
                                                </td>
                                                <td>
                                                    {{-- {{ new \DateTime($item->month)->format('F Y') ?? '-' }} --}}
                                                    {{ $item->month ? \Carbon\Carbon::parse($item->month)->format('F Y') : '-' }}
                                                    <input type="hidden" name="payment[{{ $item->id }}][month]"
                                                        value="{{ $item->month }}">
                                                </td>

                                                <td class="text-center">
                                                    <input type="text" name="payment[{{ $item->id }}][due_amount]"
                                                        data-id="{{ $item->id }}" class="form-control due_amount"
                                                        id="due_amount-{{ $item->id }}"
                                                        value="{{ $item->due_amount }}" readonly>
                                                </td>
                                                <td class="paid-amount">
                                                    <input type="text" class="form-control"
                                                        name="payment[{{ $item->id }}][paid_amount]"
                                                        id="paid_amount-{{ $item->id }}" value="0" readonly>
                                                </td>

                                                <input type="hidden" class="form-control"
                                                    name="payment[{{ $item->id }}][new_paid_amount]"
                                                    id="new_paid_amount-{{ $item->id }}" value="0" readonly>
                                                <input type="hidden" class="form-control"
                                                    name="payment[{{ $item->id }}][new_advance_amount]"
                                                    id="new_advance_amount-{{ $item->id }}" value="0" readonly>
                                                <td class="current-due">
                                                    <input type="text"
                                                        name="payment[{{ $item->id }}][current_due_amount]"
                                                        id="current_due_amount-{{ $item->id }}" class="form-control"
                                                        value="{{ $item->due_amount }}" readonly>
                                                </td>
                                            </tr>
                                            @php
                                                $total_due += $item->due_amount;
                                                $total_paid += $item->paid_amount ?? 0;
                                                $total_current_due += $item->due_amount - ($item->paid_amount ?? 0);
                                            @endphp
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3">মোট</th>
                                            <th id="total-due" class="text-center">{{ $total_due }}</th>
                                            <th id="total-paid" class="text-center">{{ $total_paid }}</th>
                                            <th id="total-current-due" class="text-center">{{ $total_current_due }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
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
                                        value="{{ $item->renter->advance_left ?? '' }}">
                                    <!-- Hidden input without a name attribute initially -->
                                    <input type="hidden" id="advance_deduction_new_amount-{{ $item->id }}">
                                </div>
                                <div class="row mt-3">
                                    <div class="col-lg-6">
                                        <label for="payment_amount">অগ্রিম কর্তন পরিমান<i
                                                class="text-danger">*</i></label>
                                        <input type="number" id="advance_payment_amount" name="advance_payment_amount"
                                            class="form-control" placeholder="পরিশোধের পরিমান লিখুন"
                                            oninput="paymentCalculation({{ $item->id }});" disabled>
                                        <input type="hidden" name="total_current_due" value="{{ $total_current_due }}">
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="payment_amount">পরিশোধের পরিমান<i class="text-danger">*</i></label>
                                        <input type="number" id="payment_amount" name="payment_amount"
                                            class="form-control" placeholder="পরিশোধের পরিমান লিখুন"
                                            oninput="paymentCalculation({{ $item->id }});">
                                        <input type="hidden" name="total_current_due" value="{{ $total_current_due }}">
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

                                            <option value="Others">Others</option>
                                        </select>
                                    </div>


                                    {{-- <div class="col-lg-6 bank">
                                        <label for="back_no">ব্যাংক <i class="text-danger">*</i></label>
                                        <select name="bank_id" id="bank_id"
                                            class="form-control form-select chosen-select" onchange="filterAccount()">
                                            <option value="" selected>Select Bank</option>
                                            @foreach ($banks as $bank)
                                                <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                            @endforeach
                                        </select>
                                    </div> --}}
                                    <div class="col-lg-6 bank">
                                        <label for="back_no">ব্যাংকের নাম <i class="text-danger">*</i></label>
                                        <input type="text" name="bank_name" class="form-control"
                                            placeholder="Bank Name">
                                    </div>

                                    {{-- <div class="col-lg-6 bank">
                                        <label for="sfjsdlf_no">ব্যাংক হিসাব<i class="text-danger">*</i></label>
                                        <select name="account_id" id="account"
                                            class="form-control form-select chosen-select">
                                            <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->account_no }}</option>
                                            @endforeach
                                        </select>
                                    </div> --}}

                                    <div class="col-lg-6 bank">
                                        <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট নম্বর<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="account_no">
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
                                            <label class="form-label">পেমেন্টের তারিখ<i class="text-danger">*</i></label>
                                            @if (auth()->user()->role == 'SuperAdmin')
                                                <input type="date" class="form-control" name="date"
                                                    value="{{ now()->format('Y-m-d') }}" required>
                                            @else
                                                <input type="date" class="form-control" name="date"
                                                    value="{{ now()->format('Y-m-d') }}" readonly
                                                    onkeydown="return false" onpaste="return false"
                                                    onmousedown="return false">
                                            @endif

                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <label for="Supplier">সংযুক্তি</label>
                                        <input type="file" name="attachment" />
                                    </div>
                                </div>
                                <button type="submit" id="payBtn" class="btn btn-success mt-3">পরিশোধ</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
<script>
    document.getElementById('rentPaymentForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('payBtn');

        if (btn.disabled) {
            e.preventDefault();
            return;
        }

        const paid = parseFloat(document.getElementById('payment_amount').value) || 0;
        const advance = parseFloat(document.getElementById('advance_payment_amount').value) || 0;

        let totalDue = 0;
        document.querySelectorAll('.due_amount').forEach(el => totalDue += parseFloat(el.value) || 0);

        if (paid < 0 || advance < 0 || paid + advance <= 0) {
            e.preventDefault();
            alert('সঠিক পরিশোধের পরিমান লিখুন।');
            return;
        }

        if (paid + advance > totalDue + 0.001) {
            e.preventDefault();
            alert('পরিশোধের পরিমান মোট বকেয়ার চেয়ে বেশি হতে পারবে না।');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
    });

    window.addEventListener('pageshow', function(e) {
        if (e.persisted) window.location.reload();
    });
</script>
<script>
    $(document).ready(function() {
        $('#getBillForm').on('submit', function(e) {
            // Get the value of the renter_id field
            let renterId = $('#filter_renter').val();
            let barcode = $('#barcode').val();
            // Check if renter_id is empty

            if (barcode == null) {
                if (!renterId) {
                    // Prevent the form from submitting
                    e.preventDefault();

                    // Show an alert message
                    alert('দয়া করে বাসিন্দা নির্বাচন করুন।');
                }
            }

        });
    });
</script>
<script>
    function paymentCalculation(itemId) {
        let paymentAmountField = $('#payment_amount');
        let advancepaymentAmountField = $('#advance_payment_amount');
        // let paymentAmount = $('#payment_amount').val();
        let paymentAmount = paymentAmountField.val();
        let advancePaymentAmount = advancepaymentAmountField.val();

        if (paymentAmount === '') {
            paymentAmount = 0;
        } else {
            paymentAmount = parseFloat(paymentAmount);
        }

        if (advancePaymentAmount === '') {
            advancePaymentAmount = 0;
        } else {
            advancePaymentAmount = parseFloat(advancePaymentAmount);
        }





        let isAdvanceDeductionChecked = $(`#advance_deduction_check-${itemId}`).is(':checked');
        let maxPaymentAmount = 0;

        if (isAdvanceDeductionChecked) {
            // Get the max payment amount only when the checkbox is checked
            maxPaymentAmount = parseFloat(document.getElementById('advanve_left_amount-' + itemId).value) || 0;

            if (advancePaymentAmount > maxPaymentAmount) {
                advancepaymentAmountField.val(maxPaymentAmount);
                advancePaymentAmount = maxPaymentAmount;
                alert('পেমেন্টের পরিমাণ অগ্রিম বাকি পরিমাণের চেয়ে বেশি হতে পারবে না।');
            }
        }
        let dueAmounts = [];
        let totalPaid = 0;
        let totalCurrentDue = 0;
        // Loop through all input fields with the class 'due_amount'
        $('.due_amount').each(function() {
            const due_amount = parseFloat($(this).val()) || 0;
            const id = $(this).data('id');

            let paid = 0;
            let newPaymentAmount = 0;
            let newAdvanceAmount = 0;



            // First handle advance payment
            if (advancePaymentAmount > 0) {
                let remainingDue = due_amount - paid;

                if (remainingDue > 0) {
                    if (remainingDue > advancePaymentAmount) {
                        paid += advancePaymentAmount;
                        newAdvanceAmount = advancePaymentAmount; // advance থেকে দেওয়া হলো
                        advancePaymentAmount = 0;
                    } else {
                        paid += remainingDue;
                        newAdvanceAmount = remainingDue; // advance থেকে দেওয়া হলো
                        advancePaymentAmount -= remainingDue;
                    }
                }
            }

            // Then handle normal payment
            if (paymentAmount > 0) {
                let remainingDue = due_amount - paid;

                if (remainingDue > 0) {
                    if (remainingDue > paymentAmount) {
                        paid += paymentAmount;
                        newPaymentAmount = paymentAmount;
                        paymentAmount = 0;
                    } else {
                        paid += remainingDue;
                        newPaymentAmount = remainingDue;
                        paymentAmount -= remainingDue;
                    }
                }
            }


            // Update fields
            $('#paid_amount-' + id).val(paid);
            $('#new_advance_amount-' + id).val(newAdvanceAmount);
            $('#new_paid_amount-' + id).val(newPaymentAmount);

            $('#current_due_amount-' + id).val(due_amount - paid);

            totalPaid += parseFloat(paid);
            totalCurrentDue += parseFloat(due_amount - paid);
        });





        // Update the totals in the table footer without decimals
        document.getElementById('total-paid').textContent = totalPaid.toLocaleString();
        document.getElementById('total-current-due').textContent = totalCurrentDue.toLocaleString();
    }





    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('payment_amount').addEventListener('input', function() {
            paymentCalculation()
        });
    });

    function advanceDeductionCheck(i) {
        var advanceDeductionDiv = document.getElementById('advance_deduction_amount_div-' + i);
        var advanceDeductionInput = document.getElementById('advance_deduction_new_amount-' + i);
        var advance_deduction_check = $('#advance_deduction_check-' + i);
        var originalTotalAmount = parseFloat(document.getElementById('advanve_left_amount-' + i).value) || 0;

        // Get the payment_amount input field
        var paymentAmountField = document.getElementById('advance_payment_amount');
        console.log(paymentAmountField);

        if (advance_deduction_check.is(':checked')) {
            // Add name attribute and set value when checked
            advanceDeductionInput.name = 'advance_deduction_new_amount';
            advanceDeductionInput.value = originalTotalAmount;
            paymentAmountField.value = originalTotalAmount; // Update payment amount
            paymentAmountField.removeAttribute('disabled'); // Enable input
        } else {
            // Remove name attribute when unchecked
            advanceDeductionInput.removeAttribute('name');
            paymentAmountField.value = ''; // Clear the payment amount
            paymentAmountField.setAttribute('disabled', 'disabled'); // Disable input
        }

        paymentCalculation();
    }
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
        var paymentTypeOption = paymentTypeSelect.querySelector("option[value='Cheque']");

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
<script>
    document.getElementById('getBillForm').addEventListener('submit', function(event) {
        const propertyId = document.getElementById('property_id').value;
        const floorId = document.getElementById('floor_id').value;
        const unitId = document.getElementById('unit_id').value;
        const renterId = document.getElementById('filter_renter').value;


        // Check if unit is selected
        if (!renterId) {
            alert('দয়া করে বাসিন্দা নির্বাচন করুন।');
            event.preventDefault(); // Prevent form submission
            return;
        }
    });
</script>


<script>
    $(document).ready(function() {

        // Function to get query parameter from URL
        // function getQueryParam(name) {
        //     const urlParams = new URLSearchParams(window.location.search);
        //     return urlParams.get(name);
        // }

        // // Check if 'property_id' exists in the URL
        // let propertyId = getQueryParam('property_id');
        // let floorId = getQueryParam('floor_id');
        // let unitId = getQueryParam('unit_id');

        // if (propertyId) {
        //     // Trigger the Ajax request if property_id exists in the URL
        //     $.ajax({
        //         url: '/get-floors-by-property/' + propertyId,
        //         type: 'GET',
        //         dataType: 'json',
        //         success: function(data) {
        //             $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
        //             $.each(data.floors, function(key, value) {
        //                 $('#floor_id').append('<option value="' + value.id + '">' + value
        //                     .floor_name + '</option>');
        //             });


        //             if (floorId) {
        //                 $('#floor_id').val(floorId); // Select the floor if it matches
        //             }


        //             // if (unitId) {
        //             //     $('#unit_id').val(unitId); // Select the unit if available
        //             // } else {
        //             //     $('#unit_id').empty().append('<option value="">Select Unit</option>');
        //             // }
        //         },
        //         error: function(xhr, status, error) {
        //             console.error("Error:", error); // Log error if request fails
        //         }
        //     });
        // } else {
        //     // If property_id is not in the URL, reset the dropdowns
        //     $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
        //     $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        // }


        $('#property_id').on('change', function() {
            let propertyId = $(this).val();
            let selectedFloorId =
                "{{ old('floor_id', request('floor_id')) }}"; // Preselected value for floor
            console.log(selectedFloorId);
            if (propertyId) {
                $.ajax({
                    url: '/get-floors-by-property/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#floor_id').empty().append(
                            '<option value="">একটি নির্বাচন করুন</option>');
                        $.each(data.floors, function(key, value) {
                            let isSelected = selectedFloorId == value.id ?
                                'selected' : '';
                            $('#floor_id').append('<option value="' + value.id +
                                '" ' + isSelected + '>' + value.floor_name +
                                '</option>');
                        });
                        $('#floor_id').trigger(
                            'change'); // Optional: Trigger change if needed
                    }
                });
            } else {
                $('#floor_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                $('#unit_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
            }
        });

        if ($('#property_id').val()) {
            $('#property_id').trigger('change');
        }

        $('#floor_id').on('change', function() {
            let floorId = $(this).val();
            let propertyId = $('#property_id').val();
            let selectedUnitId = "{{ old('unit_id', request('unit_id')) }}";
            if (floorId) {
                $.ajax({
                    url: '/get-units-floor-wise/' + floorId + '/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append(
                            '<option value="">একটি নির্বাচন করুন</option>');
                        $.each(data.units, function(key, value) {
                            let isSelected = selectedUnitId == value.id ?
                                'selected' : '';
                            $('#unit_id').append('<option value="' + value.id +
                                '" ' + isSelected + '>' + value.unit_name +
                                '</option>');
                            $('#unit_id').trigger('change');

                        });
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
            }
        });


        $('#unit_id').on('change', function() {

            let unitId = $(this).val();


            let propertyId = $('#property_id').val();
            let floorId = $('#floor_id').val();
            console.log(floorId);
            let selectedRenterId = "{{ old('renter_id', request('renter_id')) }}";
            // console.log(selectedRenterId);
            if (unitId) {
                $.ajax({
                    url: '/get-renter/' + unitId + '/' + floorId + '/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        $('#filter_renter').empty().append(
                            '<option value="">বাসিন্দা নির্বাচন করুন</option>');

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
                $('#filter_renter').empty().append('<option value="">বাসিন্দা নির্বাচন করুন</option>');
            }
        });
        // if (floorId) {
        //     $.ajax({
        //         url: '/get-units-floor-wise/' + floorId + '/' + propertyId,
        //         type: 'GET',
        //         dataType: 'json',
        //         success: function(data) {
        //             $('#unit_id').empty().append(
        //                 '<option value="">ইউনিট নির্বাচন করুন</option>');
        //             $.each(data.units, function(key, value) {
        //                 $('#unit_id').append('<option value="' + value.id +
        //                     '">' + value.unit_name + '</option>');
        //             });
        //             if (unitId) {
        //                 $('#unit_id').val(unitId);
        //             }

        //         }
        //     });
        // } else {
        //     $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        // }

        // Trigger change event if property_id is found in the URL
        // $('#property_id').on('change', function() {
        //     let propertyId = $(this).val();
        //     if (propertyId) {
        //         $.ajax({
        //             url: '/get-floors-by-property/' + propertyId,
        //             type: 'GET',
        //             dataType: 'json',
        //             success: function(data) {
        //                 $('#floor_id').empty().append(
        //                     '<option value="">ফ্লোর নির্বাচন করুন</option>');
        //                 $.each(data.floors, function(key, value) {
        //                     $('#floor_id').append('<option value="' + value.id +
        //                         '">' + value.floor_name + '</option>');
        //                 });
        //             }
        //         });
        //     } else {
        //         $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
        //         $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        //     }
        // });



        // $('#floor_id').on('change', function() {
        //     let floorId = $(this).val();
        //     let propertyId = $('#property_id').val();
        //     if (floorId) {
        //         $.ajax({
        //             url: '/get-units-floor-wise/' + floorId + '/' + propertyId,
        //             type: 'GET',
        //             dataType: 'json',
        //             success: function(data) {
        //                 $('#unit_id').empty().append(
        //                     '<option value="">ইউনিট নির্বাচন করুন</option>');
        //                 $.each(data.units, function(key, value) {
        //                     $('#unit_id').append('<option value="' + value.id +
        //                         '">' + value.unit_name + '</option>');
        //                 });
        //             }
        //         });
        //     } else {
        //         $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        //     }
        // });


        // $('#unit_id').on('change', function() {
        //     let unitId = $(this).val();
        //     let propertyId = $('#property_id').val();
        //     let floorId = $('#floor_id').val();
        //     if (unitId) {
        //         $.ajax({
        //             url: '/get-renter/' + unitId + '/' + floorId + '/' + propertyId,
        //             type: 'GET',
        //             dataType: 'json',
        //             success: function(data) {
        //                 $('#filter_renter').empty().append(
        //                     '<option value="">বাসিন্দা নির্বাচন করুন</option>');
        //                 $.each(data.renter, function(key, value) {
        //                     $('#filter_renter').append('<option value="' + value
        //                         .id +
        //                         '">' + value.name + '</option>');
        //                 });
        //             }
        //         });
        //     } else {
        //         $('#filter_renter').empty().append('<option value="">বাসিন্দা নির্বাচন করুন</option>');
        //     }
        // });
    });
</script>
