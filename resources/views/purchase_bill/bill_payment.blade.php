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
                                বিল পরিশোধ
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
                        <form action="{{ route('purchase-bill.payment') }}" method="get" id="getBillForm">
                            <div class="row pb-3">


                                <div class="col-lg-4  mt-3">
                                    <div class="input-parent-div">
                                        <label class="input-label-div" for="supplier_id">সরবরাহকারী</label>
                                        <select class="form-control input-div-height" name="filter_supplier_id"
                                            id="filter_supplier_id">
                                            <option value="">সরবরাহকারী নির্বাচন করুন</option>
                                            @foreach ($suppliers as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ request('filter_supplier_id') == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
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
                            <form action="{{ route('store_bill_payment') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div>
                                    <h6>বিল বকেয়া</h6>
                                </div>
                                <table class="styled-table" id="due-table">
                                    <thead>
                                        <tr>
                                            <th>ক্র/নং</th>
                                            <th>বিল নম্বর</th>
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
                                                <td>{{ $item->qunick_no }}
                                                    <input type="hidden" name="payment[{{ $item->id }}][bill_id]"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="supplier_id"
                                                        value="{{ $item->supplier_id }}">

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
                                                $total_paid += 0;
                                                $total_current_due += $item->due_amount - 0;
                                            @endphp
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2">মোট</th>
                                            <th id="total-due" class="text-center">{{ $total_due }}</th>
                                            <th id="total-paid" class="text-center">{{ $total_paid }}</th>
                                            <th id="total-current-due" class="text-center">{{ $total_current_due }}</th>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="row mt-3">

                                    <div class="col-lg-6">
                                        <label for="payment_amount">পরিশোধের পরিমান<i class="text-danger">*</i></label>
                                        <input type="number" id="payment_amount" name="payment_amount"
                                            class="form-control" placeholder="পরিশোধের পরিমান লিখুন"
                                            oninput="paymentCalculation({{ $item->id }});">
                                        <input type="hidden" name="total_current_due" value="{{ $total_current_due }}">
                                    </div>

                                    {{-- <div class="col-lg-6">
                                        <label for="Fund">তহবিল <i class="text-danger">*</i></label>
                                        <select name="fund_id" id="fund_id" class="form-control" required
                                            onchange="checkPaymentType();checkType();">
                                            <option value="">Select One</option>
                                            @foreach ($fund_data as $v_fund)
                                                <option value="{{ $v_fund->id }}">{{ $v_fund->name }}</option>
                                            @endforeach
                                        </select>
                                    </div> --}}
                                    <div class="col-lg-6">
                                        <label for="Fund" class="form-label fw-bold text-dark">তহবিল</label>
                                        <select id="fund_id" name="fund_id" class="form-control"
                                            onchange="checkPaymentType();">
                                            <option value="">একটি নির্বাচন করুন</option>
                                            <option value="1">Bank</option>
                                            <option value="2" selected>Cash</option>
                                        </select>
                                        <div class="invalid-feedback fund-id-error"></div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label fw-bold text-dark" for="Fund">পেমেন্টের
                                            ধরন</label>
                                        <select class="form-control" id="payment_type">
                                            <option value="">একটি নির্বাচন করুন</option>
                                            <option value="Cash" selected>Cash</option>
                                            <option value="Cheque">Cheque</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Others">Others</option>
                                        </select>
                                        <div class="invalid-feedback payment-type-error"></div>
                                    </div>
                                    <div class=" col-lg-6 bank ">
                                        <label for="back_no">ব্যাংক <i class="text-danger">*</i></label>
                                        <select id="bank_id" class="form-control  form-select"
                                            onchange="filterAccount()" name="bank_id">
                                            <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                            @foreach ($banks as $bank)
                                                <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback bank_id_error"></div>
                                    </div>

                                    <div class=" col-lg-6 bank ">
                                        <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i class="text-danger">*</i></label>
                                        <select id="account" class="form-control  form-select" name="account_id">
                                            <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন
                                            </option>
                                            @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->account_no }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback account_id_error"></div>
                                    </div>

                                    <div class="col-lg-12 mt-3 cheque" id="cheque1">
                                        <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                                        <input type="text" name="check_no" class="form-control" />
                                        <div class="invalid-feedback cheque_no_error"></div>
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
                                <button class="btn btn-success mt-3">পরিশোধ</button>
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
    $(document).ready(function() {
        $('#getBillForm').on('submit', function(e) {
            // Get the value of the renter_id field
            let renterId = $('#filter_supplier_id').val();


            if (barcode == null) {
                if (!renterId) {
                    // Prevent the form from submitting
                    e.preventDefault();

                    // Show an alert message
                    alert('দয়া করে সরবরাহকারী নির্বাচন করুন।');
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
<script script>
    $(document).ready(function() {
        $('.bank').hide();
        $('.cheque').hide();
        $('.headAdd').hide();
        $('#advance-expense').hide();
        $('#advance-cheque').hide();

        console.log("ready!");
    });

    function checkPaymentType() {
        let fund_id = document.getElementById('fund_id').value;



        if (fund_id === '') {
            $('#fund_id').val('2'); // Cash set হবে
            fund_id = '2';
        }
        if (fund_id == 2) {

            $('.bank').hide().removeAttr('required', true);
            $('.cheque').hide();


        }
        if (fund_id == 1) {
            $('#payment_type').val('Bank').trigger('change');
            $('.bank').show().prop('required', true);


        }

    }
    $(document).ready(function() {

        function toggleCheque() {
            let payment_type = $('#payment_type').val();
            let fund_id = $('#fund_id').val();

            // cheque only when payment_type = Cheque AND fund_id = 1
            if (payment_type === 'Cheque' && fund_id == 1) {
                $('#cheque1').slideDown();
            } else {
                $('#cheque1').slideUp();
            }
        }

        // payment type change
        $('#payment_type').on('change', function() {
            toggleCheque();
        });

        // fund id change
        $('#fund_id').on('change', function() {
            toggleCheque();
        });

    });
</script>

<script>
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
                $('#project').html('<option value="" selected>Select Project..</option>');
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
</script>
<script>
    document.getElementById('getBillForm').addEventListener('submit', function(event) {

        const supplierId = document.getElementById('supplier_id').value;


        // Check if unit is selected
        if (!renterId) {
            alert('দয়া করে সরবরাহকারী নির্বাচন করুন।');
            event.preventDefault(); // Prevent form submission
            return;
        }
    });
</script>
