@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                আয় এডিট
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
                        <form action="{{ route('update-income', $income->id) }}" method="post"
                            enctype="multipart/form-data" id="myForm">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6 ">

                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            প্রয়োজনীয় তথ্য
                                        </h6>




                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="category">আয়ের ধরন<i
                                                    class="text-danger">*</i> </label>
                                            <select name="category" id="category-1"
                                                class="form-control input-div-height category"
                                                onchange="filterHead(this); newCategoryAdd(this);" required>
                                                <option value="">আয়ের ধরন নির্বাচন করুন..</option>
                                                <option value="new_category">নতুন আয়ের ধরন যোগ করুন</option>
                                                @foreach ($categories as $t_category)
                                                    <option value="{{ $t_category->id }}"
                                                        @if ($t_category->id == $income->category_id) selected @endif>
                                                        {{ $t_category->category_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="head">আয়ের হেড<i
                                                    class="text-danger">*</i></label>
                                            <select name="head" id="head-1" class="form-control input-div-height"
                                                onchange="newHeadAdd(this);">
                                                <option value="">আয়ের হেড নির্বাচন করুন...</option>
                                                <option value="new_head">নতুন আয়ের হেড যোগ করুন</option>
                                                @foreach ($head as $v_head)
                                                    <option value="{{ $v_head->id }}"
                                                        @if ($v_head->id == $income->head_id) selected @endif>
                                                        {{ $v_head->head_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12" id="categoryAdd-1">

                                        </div>
                                        <div class="col-lg-12" id="headAdd-1">

                                        </div>
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="date">তারিখ <i
                                                    class="text-danger">*</i></label>
                                            <input type="date" name="payment_date" required
                                                class="form-control input-div-height" value="{{ $income->payment_date }}">
                                        </div>
                                        {{-- <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="Code No">কোড নং <i class="text-danger">*</i></label>
                                            <input type="text" class="form-control input-div-height" name="code_no" id="code_no"
                                                placeholder="কোড নম্বর লিখুন" value="{{ $income->code_no }}">
                                            <small style="color:red">Code No. Should Be Unique</small>
                                        </div> --}}
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="Fund">তহবিল <i
                                                    class="text-danger">*</i></label>
                                            <select name="fund_id" id="fund_id" class="form-control input-div-height"
                                                required onchange="checkPaymentType(); checkType();">
                                                <option value="">একটি নির্বাচন করুন</option>
                                                @foreach ($fund_data as $v_fund)
                                                    <option value="{{ $v_fund->id }}"
                                                        @if ($v_fund->id == $income->fund_id) selected @endif>
                                                        {{ $v_fund->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="Fund">পেমেন্টের ধরণ <i
                                                    class="text-danger">*</i></label>
                                            <select name="payment_type" class="form-control input-div-height"
                                                id="payment_type" required>
                                                <option value="Cash" @if ($income->payment_type == 'Cash') selected @endif>
                                                    Cash</option>
                                                <option value="Cheque" @if ($income->payment_type == 'Cheque') selected @endif>
                                                    Cheque</option>
                                                <option value="Bank" @if ($income->payment_type == 'Bank') selected @endif>
                                                    Bank</option>
                                                <option value="Others" @if ($income->payment_type == 'Others') selected @endif>
                                                    Others</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="total_amount">পরিমাণ <i
                                                    class="text-danger">*</i></label>
                                            <input type="text" id="total_amount" required name="total_amount"
                                                class="form-control input-div-height" value="{{ $income->amount }}" />

                                        </div>
                                        <div class="col-lg-12 my-3 input-parent-div">
                                            <label class="input-label-div" for="remarks">বিশদ বিবরণ</label>
                                            <input type="text" name="remarks" class="form-control input-div-height"
                                                value="{{ $income->remarks }}" required />
                                        </div>

                                    </div>
                                </div>
                                <div class="col-lg-6 ">

                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            প্রাপকের তথ্য
                                        </h6>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control input-div-height mt-3 "
                                                name="receiver_name" placeholder="যার কাছ থেকে গ্রহণ করা হয়েছে" required
                                                value="{{ $income->receive_by }} ">
                                        </div>

                                        <div class="col-lg-6">
                                            <input type="text" class="form-control input-div-height mt-3 "
                                                name="contact_no" placeholder="যোগাযোগ নম্বর"
                                                value="{{ $income->mobile_no }} ">

                                        </div>
                                        <div class="col-lg-12">
                                            <input type="text" class="form-control input-div-height mt-3 "
                                                name="address" placeholder="ঠিকানা" value="{{ $income->address }} ">

                                        </div>



                                        <div class="col-lg-12 my-3 bank">
                                            <label class="input-label-div" for="mobile_no">ব্যাংক <i
                                                    class="text-danger">*</i></label>
                                            <select name="bank_id" id="bank_id"
                                                class="form-control input-div-height form-select"
                                                onchange="filterAccount()">
                                                <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}"
                                                        @if ($bank->id == $income->bank_id) selected @endif>
                                                        {{ $bank->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-12 my-3 cheque">
                                            <label class="input-label-div" for="mobile_no">ব্যাংক অ্যাকাউন্ট<i
                                                    class="text-danger">*</i></label>
                                            <select name="account_id" id="account"
                                                class="form-control input-div-height form-select ">
                                                <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন
                                                </option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}"
                                                        @if ($account->id == $income->account_id) selected @endif>
                                                        {{ $account->account_no }}</option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <div class="col-lg-6 cheque" id="">
                                            <label class="input-label-div" for="cheque_no">চেক নম্বর <i
                                                    class="text-danger">*</i></label>
                                            <input type="text" name="cheque_no" class="form-control input-div-height"
                                                value="{{ $income->cheque_no }}" />
                                        </div>


                                        <div class="col-lg-6 cheque" id="">
                                            <label class="input-label-div" for="cheque_issue_date">চেক ইস্যু তারিখ <i
                                                    class="text-danger">*</i></label>
                                            <input type="date" name="cheque_issue_date"
                                                class="form-control input-div-height"
                                                value="{{ $income->cheque_issue_date }}" />
                                        </div>


                                        <div class="col-lg-12 my-2 input-parent-div mobile">
                                            <label class="input-label-div" for="mobile_no">মোবাইল নম্বর<i
                                                    class="text-danger">*</i></label>
                                            <input type="text" name="mobile_no" class="form-control input-div-height"
                                                value="{{ $income->mobile_no }}" />
                                        </div>


                                        <div class="col-lg-12 pt-3">
                                            <button class="btn btn-success btn-block"><i class="fa fa-check"></i>
                                                সংরক্ষণ করুন</button>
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
            $('.bank').hide();
            $('.cheque').hide();
            $('.mobile').hide();
            console.log("ready!");
        });
        var i = 1;

        function addMore() {

            ++i;
            $('#wrapper').append(`
            <div class="col-md-12  mt-3">
                <div class="form-group row pb-3">
                    <div class="col-lg-12">
                        <label for="category">Income Category <i
                                    class="text-danger">*</i></label>
                        <select name="category[]" id="category-` + i + `" class="form-control chosen-select" onchange="filterHead(this);newCategoryAdd(this);" >
                            <option value="">Select Category...</option>
                            <option value="new_category">New Category</option>
                             @foreach ($categories as $t_category)
                                                  
                                                  
                                                   
                                                        <option value="{{ $t_category->id }}"
                                                            @if ($t_category->id == $income->category_id) selected @endif>
                                                            {{ $t_category->category_name }}</option>
                                                  
                                                @endforeach

                        </select>
                        <div id="categoryAdd-` + i + `">

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <label for="head">Income Head <i
                                    class="text-danger">*</i></label>
                        <select name="head[]" id="head-` + i + `" class="form-control chosen-select" onchange="newHeadAdd(this);" >
                            <option value="">Select Head...</option>
                            <option value="new_head">নতুন আয়ের হেড যোগ করুন</option>
                            @foreach ($head as $v_head)
                                <option value="{{ $v_head->id }}">{{ $v_head->head_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-5">
                        <label for="date">Amount</label>
                        <input type="number" name="amount[]" id="amount-` + i + `" class="form-control amount" placeholder="Enter Amount" onkeyup="totalAmount(this)">
                    </div>

                    <button class="remove btn btn-md btn-danger text-center mt-4"><i class="fa fa-minus"></i></button>
                    <div class="col-lg-12" id="headAdd-` + i + `">

                    </div>
                </div>
            </div>`);
            $(".chosen-select").chosen();

            $('#wrapper').on('click', '.remove', function() {
                $(this).parent().remove();
                totalAmount();
            });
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

        window.onload = function() {

            checkPaymentType(); // Trigger the function on page load
        };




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
                        '<option value="" disabled selected>আয়ের হেড নির্বাচন করুন</option><option value="new_head">নতুন আয়ের হেড যোগ করুন</option>'
                    )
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
                        $('#head-' + id).append('<option value="new_head">আয়ের হেড নির্বাচন করুন</option>');
                        // $('#head-' + id).append('<option value="new_head">নতুন আয়ের হেড যোগ করুন</option>');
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
                                        <input type="text" name="category_name" class="form-control" id="" placeholder="আয়ের ধরন লিখুন"/>
                                        <input type="hidden" name="category_type[]" class="form-control" id="" value="Income"/>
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
                                        <input type="text" name="head_name" class="form-control" id="" placeholder="আয়ের হেড লিখুন"/>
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
@endpush
