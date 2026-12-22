@extends('layouts.app')
<style>
    .form-control {
        border: 0.8px solid rgb(180, 179, 179) !important;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                ব্যয় এডিট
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
                        <form action="{{ route('update-expense', $expense->id) }}" method="post"
                            enctype="multipart/form-data" id="myForm">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6 ">
                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            প্রয়োজনীয় তথ্য
                                        </h6>
                                        @if (session('company_id') == 1)
                                            <div class="col-lg-12 my-2">
                                                <label>ব্যয়ের ধরন:</label>
                                                <div class="form-check row">
                                                    <input class="form-check-input col-sm-1" type="radio"
                                                        name="expense_type" id="general" value="general"
                                                        onclick="toggleFields()"
                                                        @if (isset($expense) && $expense->expense_type === 'general') checked @endif>
                                                    <label class="form-check-label col-sm-2 ml-1"
                                                        for="general">General</label>

                                                    <input class="form-check-input col-sm-1" type="radio"
                                                        name="expense_type" id="property" value="property"
                                                        onclick="toggleFields()"
                                                        @if (isset($expense) && $expense->expense_type === 'property') checked @endif>
                                                    <label class="form-check-label col-sm-2 ml-1"
                                                        for="property">Property</label>
                                                </div>
                                            </div>
                                            <div id="propertyFields" class="col-lg-12 my-2">
                                                <div class="row">
                                                    <div class="col-lg-6 input-parent-div" style="padding: 0">
                                                        <label class="input-label-div" for="propertySelect">সম্পত্তি</label>
                                                        <select class="form-control input-div-height " name="property_id"
                                                            id="propertySelect">
                                                            <option value="">
                                                                সম্পত্তি নির্বাচন করুন...</option>
                                                            @foreach ($properties as $v_property)
                                                                <option value="{{ $v_property->id }}"
                                                                    @if ($v_property->id == $expense->property_id) selected @endif>
                                                                    {{ $v_property->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <span class="error property_id_error text-danger"></span>
                                                    </div>

                                                    <div class="col-lg-6 input-parent-div" style="padding-right: 0">
                                                        <label class="input-label-div" for="unit">ইউনিট</label>
                                                        <select class="form-control input-div-height " name="unit_id"
                                                            id="unit">
                                                            <option value="">ইউনিট নির্বাচন করুন...</option>
                                                            {{-- @foreach ($units as $v_unit)
                                                            <option value="{{ $v_unit->id }}"
                                                                @if ($v_unit->id == $expense->unit_id) selected @endif>
                                                                {{ $v_unit->unit_name }}
                                                            </option>
                                                        @endforeach --}}
                                                        </select>
                                                        <span class="error unit_id_error text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <input type="hidden" name="expense_type" value="general">
                                        @endif






                                        <div class="col-lg-6 input-parent-div my-2">
                                            <label class="input-label-div" for="category">ব্যয়ের ধরন</label>
                                            <select class="form-control input-div-height " name="category" id="category"
                                                onchange="filterHead(this);  newCategoryAdd()">
                                                <option value="">ব্যয়ের ধরন নির্বাচন করুন..</option>
                                                <option value="new_category">নতুন ব্যয়ের ধরন</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        @if ($category->id == $expense->category_id) selected @endif>
                                                        {{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                        {{-- @dd($expense->code_no) --}}
                                        <div class="col-lg-6 input-parent-div my-2">
                                            <label class="input-label-div" for="head">ব্যয়ের হেড</label>
                                            <select class="  form-control input-div-height head" name="head"
                                                id="head" onchange="newHeadAdd()">
                                                @foreach ($head as $v_head)
                                                    <option value="{{ $v_head->id }}"
                                                        @if ($v_head->id == $expense->head_id) selected @endif>
                                                        {{ $v_head->head_name }}</option>
                                                @endforeach


                                            </select>
                                        </div>

                                        <div class="categoryAdd col-lg-12">

                                        </div>
                                        <div class="headAdd col-lg-12">

                                        </div>

                                        <div class="col-lg-6 input-parent-div my-2">
                                            <label class="input-label-div" for="date">খরচের পরিমাণ</label>
                                            <input type="number" name="amount" id="amount"
                                                class="form-control input-div-height amount" placeholder="Enter Amount"
                                                onkeyup="totalAmount(this)" value="{{ $expense->amount }}">
                                        </div>



                                        {{-- <div class="col-lg-1 mt-4">
                                        <button type="button" class="btn btn-success btn-md add-btn" onclick="addMore()">+</button>
                                    </div> --}}
                                        <div class="mt-3" id="wrapper">

                                        </div>
                                        <div class="col-lg-6 input-parent-div my-2">
                                            <label class="input-label-div" for="date">তারিখ</label>
                                            <input type="date" name="payment_date" required
                                                class="form-control input-div-height"
                                                value="{{ $expense->payment_date }}">
                                        </div>
                                        {{-- <div class="col-lg-6 input-parent-div">
                                            <label class="input-label-div" for="Code No">কোড নং</label>
                                            <input type="text" class="form-control input-div-height" name="code_no" id="code_no"
                                                placeholder="Enter an Exp. Code No." value="{{$expense->code_no}}">
                                            <small style="color:red">Code No. Should Be Unique</small>
                                        </div> --}}

                                        <div class="col-lg-6 input-parent-div my-2">
                                            <label class="input-label-div" for="Fund">ফান্ড</label>
                                            <select name="fund_id" id="fund_id" class="form-control input-div-height"
                                                required onchange="checkPaymentType();checkType()">
                                                @foreach ($fund_data as $v_fund)
                                                    <option value="{{ $v_fund->id }}"
                                                        @if ($v_fund->id == $expense->fund_id) selected @endif>
                                                        {{ $v_fund->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-6 input-parent-div my-2">
                                            <label class="input-label-div" for="Fund">পেমেন্টের ধরন</label>
                                            <select name="payment_type" class="form-control input-div-height"
                                                id="payment_type" required>
                                                <option value="Cash" @if ($expense->payment_type == 'Cash') selected @endif>
                                                    Cash</option>
                                                <option value="Cheque" @if ($expense->payment_type == 'Cheque') selected @endif>
                                                    Cheque</option>
                                                <option value="Bank" @if ($expense->payment_type == 'Bank') selected @endif>
                                                    Bank</option>
                                                <option value="Others" @if ($expense->payment_type == 'Others') selected @endif>
                                                    Others</option>
                                            </select>
                                        </div>
                                        {{-- <div class="col-lg-12">
                                        <label class="input-label-div" for="total_amount">Expense amount </label>
                                        <input type="text" id="total_amount" required name="total_amount" class="form-control input-div-height"/>
                                        <input type="hidden" id="hidden_amount" required name="total_amount" class="form-control input-div-height"/>
                                    </div> --}}
                                        <div class="col-lg-12 my-2">
                                            <label class="input-label-div" for="remarks">বিবরণ</label>
                                            <input type="text" name="remarks" class="form-control input-div-height"
                                                value="{{ $expense->remarks }}" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 ">

                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            ব্যয় ঐচ্ছিক তথ্য
                                        </h6>
                                        {{-- <div class="col-lg-12">
                                            <label for="Supplier">Expenser </label>
                                            <select name="employee" id="expenser_id"
                                                class="form-select form-control chosen-select"
                                                onchange="hideExpenserName();">
                                                <option value="0" selected>Select Expenser Name</option>
                                                @foreach ($employee as $v_employee)
                                                    <option value="{{ $v_employee->id }}">{{ $v_employee->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div> --}}
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control mt-3 expenser" name="expenser_name"
                                                placeholder="Type Expernser Name" value="{{ $expense->expenser_name }}">
                                        </div>
                                        {{-- <div class="col-lg-6">
                                            <input type="text" class="form-control mt-3 expenser"
                                                name="expenser_mobile_no" placeholder="Type Expernser Mobile No.">
                                        </div> --}}

                                        {{-- <div class="col-lg-6">
                                            <input type="text" class="form-control mt-3 expenser" name="department"
                                                placeholder="Type Department">
                                        </div> --}}
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control mt-3 expenser" name="designation"
                                                placeholder="Type Designation" value="{{ $expense->designation }}">

                                        </div>
                                        <div class="col-lg-12 mobile">
                                            <label for="mobile_no">মোবাইল নম্বর.</label>
                                            <input type="text" name="mobile_no" class="form-control "
                                                value="{{ $expense->mobile_no }}" />
                                        </div>

                                        <div class="col-md-10 mt-3 bank">
                                            <h6 class="text-center text-bold">ব্যাংক তথ্য</h6>
                                        </div>

                                        <hr>
                                        @php $bankInfo = App\Models\ExpenseBankInfo::where('master_id',$expense->id)->get(); @endphp


                                        <div class="col-lg-12 input-parent-div bank my-2">
                                            <label class="input-label-div" for="bank_id">ব্যাংক <i
                                                    class="text-danger">*</i></label>
                                            <select name="bank_id" id="bank_id"
                                                class="form-control input-div-height form-select"
                                                onchange="filterAccount()">
                                                <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}"
                                                        @if ($bank->id == $expense->bank_id) selected @endif>
                                                        {{ $bank->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-12 input-parent-div cheque my-2">
                                            <label class="input-label-div" for="mobile_no">ব্যাংক অ্যাকাউন্ট<i
                                                    class="text-danger">*</i></label>
                                            <select name="account_id" id="account"
                                                class="form-control input-div-height">
                                                <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন
                                                    করুন
                                                </option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}"
                                                        @if ($account->id == $expense->account_id) selected @endif>
                                                        {{ $account->account_no }}</option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <div class="col-lg-6 input-parent-div cheque my-2" id="">
                                            <label class="input-label-div" for="cheque_no">চেক নম্বর <i
                                                    class="text-danger">*</i></label>
                                            <input type="text" name="cheque_no" class="form-control input-div-height"
                                                value="{{ $expense->cheque_no }}" />
                                        </div>


                                        <div class="col-lg-6 input-parent-div cheque my-2" id="">
                                            <label class="input-label-div" for="cheque_issue_date">চেক ইস্যু তারিখ <i
                                                    class="text-danger">*</i></label>
                                            <input type="date" name="cheque_issue_date"
                                                class="form-control input-div-height"
                                                value="{{ $expense->cheque_issue_date }}" />
                                        </div>


                                        <div class="col-lg-12 input-parent-div my-2 mobile">
                                            <label class="input-label-div" for="mobile_no">মোবাইল নম্বর<i
                                                    class="text-danger">*</i></label>
                                            <input type="text" name="mobile_no" class="form-control input-div-height"
                                                value="{{ $expense->mobile_no }}" />
                                        </div>
                                        <div class="col-lg-12 mt-3">
                                            <label for="Supplier">সংযুক্তি</label>
                                            <input type="file" name="attachment" />
                                        </div>
                                        <div class="col-lg-12 pt-3">
                                            <button class="btn btn-success btn-block" id="submit"><i
                                                    class="fa fa-check"></i> আপডেট</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>

    <script>
        $(".chosen-select").chosen();

        $(document).ready(function() {
            $('#propertySelect').on('change', function() {
                var propertyId = $(this).val();
                console.log(propertyId);
                if (propertyId) {
                    $.ajax({
                        url: '/get-unit/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#unit').empty();
                            $('#unit').append(
                                '<option value="">ইউনিট নির্বাচন করুন</option>'
                            );
                            $.each(data, function(key, value) {
                                $('#unit').append('<option value="' +
                                    value.id +
                                    '">' + value.unit_name + '</option>');
                            });
                            $('#unit').trigger("chosen:updated");
                        }
                    });
                } else {
                    $('#unit').empty();
                }
            });


            $('.bank').hide();
            $('.cheque').hide();
            $('.mobile').hide();
            $('.headAdd').hide();
            $('#advance-expense').hide();

            console.log("ready!");
        });
        var i = 1;

        function addMore() {
            ++i;
            var category_id = document.getElementById('category').value;
            if (category_id != 0) {
                var url = "{{ route('filter-head') }}";
                $.ajax({
                    type: "GET",
                    url: url,
                    data: {
                        category_id
                    },
                    success: function(data) {
                        var html = ``;
                        html += `
                        <div class="col-md-12">
                            <div class="form-group row pb-3">
                                <div class="col-lg-6">
                                    <label for="head">Expense Head</label>;
                                    <select name="head[]" class="form-control chosen-select">
                                        <option value="">Select Head...</option>`;
                        $.each(data, function(key, value) {
                            html += `<option value="${value.id}">${value.head_name}</option>`;
                        });
                        html += `</select>
                                        </div>
                                        <div class="col-lg-6">
                                        <label for="date">Amount</label>
                                        <input type="number" name="amount[]" class="form-control amount" id="amount-` +
                            i + `" placeholder="Enter Amount" onkeyup="totalAmount(this)">
                                    </div>
                                <button class="remove btn btn-md btn-danger text-center mt-4"><i class="fa fa-minus"></i></button>
                            </div>
                        </div>`;

                        $('#wrapper').append(html);
                        // Event delegation for dynamically added "remove" buttons
                        $('#wrapper').on('click', '.remove', function() {
                            $(this).parent().remove();
                            totalAmount();
                        });
                    },
                });
            } else {
                alert('Please select a category first.');
            }
        }

        function hideExpenserName() {
            var expenser = document.getElementById('expenser_id').value;
            console.log(expenser);
            $('.expenser').show();
            if (expenser == "0") {
                $('.expenser').show();
            } else {
                $('.expenser').hide();
            }

            $(".chosen-select").chosen();
        }

        function showAdvanceExpense() {
            $('#advance-expense').hide();
            var advance = document.getElementById('advance');
            var current = document.getElementById('current');
            if (advance.checked) {
                $('#advance-expense').show();
            } else {
                $('#advance-expense').hide();
            }

            $(".chosen-select").chosen();
        }

        function advanceAmountShow() {
            var advance_id = document.getElementById('advance-id').value;
            var url = "{{ route('advance-expense-amount') }}";
            $.ajax({
                type: "GET",
                url: url,
                data: {
                    advance_id
                },
                success: function(data) {
                    document.getElementById('amount').value = data
                },
            });

            $(".chosen-select").chosen();
        }

        function checkType() {
            var fundSelect = document.getElementById("fund_id");
            var paymentTypeSelect = document.getElementById("payment_type");
            var selectedFundId = fundSelect.value;
            var paymentTypeOption = paymentTypeSelect.querySelector("option[value='Bank']");

            if (selectedFundId === "1") {
                paymentTypeOption.selected = true;
            }

            $(".chosen-select").chosen();
        }


        var j = 1;

        function addNewBank() {
            ++j
            $('.bankWrapper').append(`
        <div class="col-md-12  mt-3 append-` + j + `">
            <div style="border-bottom: 1px solid black; margin-bottom:15px;"></div>
            <div class="form-group row pb-3">
                <div class="col-lg-6 bank" >
                    <label for="bank_name">Bank </label>
                    <select name="bank_id[]" id="bank_id-` + j + `" class="form-control chosen-select" onchange="filterAccount(this)" >
                        <option value="">Select One</option>
                        @foreach ($banks as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-6 bank">
                    <label for="account_no">Bank AC No.</label>
                    <select name="account_id[]" id="account-` + j + `" class="form-control chosen-select" onchange="accountHolderName(this)">
                        <option value="">Select A Bank</option>
                        @foreach ($bank_accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->account_no }}</option>
                        @endforeach
                    </select>  
                </div>
                <div class="col-lg-6 bank" >
                    <label for="account_holder_name">Account Holder Name</label>
                    <input type="text" name="account_holder_name[]" class="form-control" id="account_holder_name_` +
                j + `"/>
                    </div>
                <div class="col-lg-6 bank">
                    <label for="payment_note">Payment Note</label>
                    <input type="text" name="payment_note[]" class="form-control"/>
                </div>
                <div class="col-lg-12 bank" id="">
                    <label for="bank_amount">Amount</label>
                    <input type="text" name="bank_amount[]" class="form-control"/>
                </div>
                <div class="col-lg-6 bank" id="cheque1">
                    <label for="cheque_no">Cheque Number</label>
                    <input type="text" name="cheque_no[]" class="form-control"/>
                </div>
                <div class="col-lg-6 bank mb-3" id="cheque2">
                    <label for="cheque_issue_date">Cheque Issue Date</label>
                    <input type="date" name="cheque_issue_date[]" class="form-control"/>
                </div>
            </div>
            <span class="remove btn btn-danger text-center" style="width: fit-content; margin-bottom:12px"><i class="fa fa-times"></i></span>
        </div>

    `);
            $('.append-' + j).on('click', '.remove', function() {
                $(this).parent().remove();
            });

            $(".chosen-select").chosen();
        }


        function accountHolderName(e) {
            var text = e.id;
            var id = text.replace('account-', '');
            var account_id = document.getElementById('account-' + id).value;
            var url = "{{ route('account-holder') }}";
            $.ajax({
                type: "GET",
                url: url,
                data: {
                    account_id
                },
                success: function(data) {
                    document.getElementById('account_holder_name_' + id).value = data
                },
            });
        }

        window.onload = function() {
            toggleFields();
            checkPaymentType(); // Trigger the function on page load
        };

        function checkPaymentType() {

            var fund_id = document.getElementById('fund_id').value;
            console.log(fund_id);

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


        function filterHead() {
            var category_id = document.getElementById('category').value;
            if (category_id == 'new_category') {
                console.log(category_id);
                $('#head').empty().append(
                        '<option value="" disabled selected>Choose Head</option><option value="new_head">নতুন হেড</option>')
                    .trigger("chosen:updated");
            } else {
                var url = "{{ route('filter-head') }}";
                $.ajax({
                    type: "GET",
                    url: url,
                    data: {
                        category_id
                    },
                    success: function(data) {
                        $('#head').find('option').remove();
                        $('#head').html('');
                        $('#head').append(
                            `<option value="" disabled selected>Choose Head</option> <option value="new_head">নতুন হেড</option>`
                        );
                        $.each(data, function(key, value) {
                            $('#head').append(`
                        <option value="` + value.id + `">` + value.head_name +
                                `</option>`);
                        });
                        $('#head').trigger("chosen:updated");
                    },
                });
                $(".chosen-select").chosen();
            }

        }


        function toggleFields() {
            const expenseType = document.querySelector('input[name="expense_type"]:checked').value;
            const propertyFields = document.getElementById('propertyFields');

            if (expenseType === 'general') {
                // Hide property-related fields
                propertyFields.style.display = 'none';
                clearErrorMessages(); // Clear errors if switching to 'General'
            } else {
                // Show property-related fields
                propertyFields.style.display = 'block';
            }
        }


        function clearErrorMessages() {
            document.querySelectorAll('.error').forEach(el => el.textContent = "");
        }

        function filterAccount(e) {
            var text = e.id;
            var id = text.replace('bank_id-', '');
            var bank_id = document.getElementById('bank_id-' + id).value;
            var url = "{{ route('filter-account') }}";
            $.ajax({
                type: "GET",
                url: url,
                data: {
                    bank_id
                },
                success: function(data) {
                    $('#account-' + id).find('option').remove();
                    $('#account-' + id).html('<option value="">Select One</option>');
                    $.each(data, function(key, value) {
                        $('#account-' + id).append('<option value="' + value.id + '">' + value
                            .account_no +
                            '</option>');
                    });

                    $('#account-' + id).trigger("chosen:updated");

                },
            });

            $(".chosen-select").chosen();
        }

        function generateExpenseCode() {
            var category_id = document.getElementById('category').value;
            if (category_id) {
                var lastExpenseId = {{ $lastExpenseId ?? 0 }}; // Set lastExpenseId to 0 if it's not available
                var nextExpenseId = lastExpenseId + 1; // Increment last expense ID or start from 1 if no previous expenses
                var expenseCode = 'EXP-' + nextExpenseId;
                document.getElementById('code_no').value = expenseCode;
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


        function newCategoryAdd() {
            var category = document.getElementById('category').value;
            if (category == 'new_category') {
                ++j
                $('.categoryAdd').append(`
                    <div class="col-lg-12">
                            <div class="form-group row pb-3 mt-3">
                                    <div class="col-lg-11">
                                        <input type="text" name="category_name" class="form-control" id="" placeholder="ব্যয়ের ধরন লিখুন"/>
                                        <input type="hidden" name="category_type[]" class="form-control" id="" value="Expense"/>
                                    </div>
                                <button class="remove btn btn-danger btn-sm " style=""><i class="fa fa-times"></i></button>
                            </div>
                    </div>
            `);

                $('.categoryAdd').on('click', '.remove', function() {
                    $(this).parent().remove();
                });
            } else {
                $('.categoryAdd').hide();
            }

        }

        function newHeadAdd() {
            var head = document.getElementById('head').value;
            if (head == 'new_head') {
                $('.headAdd').empty().show().append(`
                    <div class="col-lg-12">
                            <div class="form-group row pb-3 mt-3">
                                    <div class="col-lg-11">
                                        <input type="text" name="head_name" class="form-control" id="" placeholder="ব্যয়ের হেড লিখুন"/>
                                    </div>
                                <button class="remove btn btn-danger btn-sm  " style=""><i class="fa fa-times"></i></button>
                            </div>
                    </div>
            `);

                $('.headAdd').on('click', '.remove', function() {
                    $(this).parent().remove();
                });
            } else {
                $('.headAdd').hide();
            }

        }
    </script>
@endpush
