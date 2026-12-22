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
                                আয় যোগ করুন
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
                        <h3 class="card-title">

                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        {{-- <form action="{{ route('income-store') }}" method="post" enctype="multipart/form-data"
                            id="myForm"> --}}
                        <form id="rentalBillForm" enctype="multipart/form-data">
                            {{-- @csrf --}}
                            <div class="row">
                                <div class="col-lg-6 ">

                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            প্রয়োজনীয় তথ্য
                                        </h6>

                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label for="category" class="input-label-div">আয়ের ধরন<i
                                                    class="text-danger">*</i> </label>
                                            <select name="category" id="category-1"
                                                class="input-div-height form-control category"
                                                onchange="filterHead(this); newCategoryAdd(this);">
                                                <option value="">আয়ের ধরন নির্বাচন করুন..</option>
                                                <option value="new_category">নতুন আয়ের ধরন যোগ করুন</option>
                                                @foreach ($categories as $t_category)
                                                    <option value="{{ $t_category->id }}">
                                                        {{ $t_category->category_name }}</option>
                                                @endforeach

                                            </select>
                                            <div class="invalid-feedback category_error"></div>
                                        </div>
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="head">আয়ের হেড<i
                                                    class="text-danger">*</i></label>
                                            <select name="head" id="head-1" class="form-control input-div-height"
                                                onchange="newHeadAdd(this);">
                                                <option value="">আয়ের হেড নির্বাচন করুন...</option>
                                                <option value="new_head">নতুন আয়ের হেড যোগ করুন</option>
                                                {{-- @foreach ($head as $v_head)
                                                    <option value="{{ $v_head->id }}">{{ $v_head->head_name }}</option>
                                                @endforeach --}}
                                            </select>
                                            <div class="invalid-feedback head_error"></div>
                                        </div>
                                        {{-- <div class="col-lg-6">
                                        <label class="input-label-div" for="date">Amount <i
                                    class="text-danger">*</i></label>
                                        <input type="number" name="amount[]" id="amount-1"  class="form-control input-div-height amount" placeholder="Enter Amount" onkeyup="totalAmount(this); ">
                                    </div> --}}
                                        {{-- <div class="col-lg-1 mt-4">
                                        <button type="button" class="btn btn-success btn-md add-btn" onclick="addMore()">+</button>
                                    </div> --}}
                                        <div class="col-md-12" id="categoryAdd-1">

                                        </div>
                                        <div class="col-lg-12" id="headAdd-1">

                                        </div>
                                        <div class="" id="wrapper">

                                        </div>
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="date">তারিখ <i
                                                    class="text-danger">*</i></label>
                                            @if (auth()->user()->role == 'SuperAdmin')
                                                <input type="date" name="payment_date"
                                                    class="form-control input-div-height" id="payment_date" />
                                            @else
                                                <input type="date" name="payment_date"
                                                    class="form-control input-div-height" id="payment_date" readonly
                                                    onkeydown="return false" onpaste="return false"
                                                    onmousedown="return false" />
                                            @endif
                                            <div class="invalid-feedback payment_date_error"></div>
                                        </div>
                                        {{-- <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="Code No">কোড নং <i class="text-danger">*</i></label>
                                            <input type="text" class="form-control input-div-height" name="code_no" id="code_no"
                                                placeholder="কোড নম্বর লিখুন">
                                            <small style="color:red">Code No. Should Be Unique</small>
                                        </div> --}}
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="Fund">তহবিল <i
                                                    class="text-danger">*</i></label>
                                            <select name="fund_id" id="fund_id" class="form-control input-div-height"
                                                onchange="checkPaymentType();checkType();">
                                                <option value="">একটি নির্বাচন করুন</option>
                                                @foreach ($fund_data as $v_fund)
                                                    <option value="{{ $v_fund->id }}"
                                                        {{ $v_fund->id == 2 ? 'selected' : '' }}>{{ $v_fund->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback fund_id_error"></div>
                                        </div>
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="Fund">পেমেন্টের ধরণ <i
                                                    class="text-danger">*</i></label>
                                            <select name="payment_type" class="form-control input-div-height"
                                                id="payment_type">
                                                <option value="">একটি নির্বাচন করুন</option>
                                                <option value="Cash" selected>Cash</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Bank">Bank</option>
                                                <option value="Others">Others</option>
                                            </select>
                                            <div class="invalid-feedback payment_type_error"></div>
                                        </div>
                                        <div class="col-lg-6 my-3 input-parent-div">
                                            <label class="input-label-div" for="total_amount">পরিমাণ <i
                                                    class="text-danger">*</i></label>
                                            <input type="text" id="total_amount" name="total_amount"
                                                class="form-control input-div-height" />
                                            <div class="invalid-feedback total_amount_error"></div>
                                            {{-- <input type="hidden" id="hidden_amount" required name="total_amount" class="form-control input-div-height"/> --}}
                                        </div>
                                        <div class="col-lg-12 my-3 input-parent-div">
                                            <label class="input-label-div" for="remarks">বিশদ বিবরণ</label>
                                            <input type="text" name="remarks" class="form-control input-div-height" />
                                            <div class="invalid-feedback remarks_error"></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-lg-6 ">

                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            প্রাপকের তথ্য
                                        </h6>
                                        {{-- <div class="col-lg-12">
                                        <label for="Supplier">Receive By <i
                                    class="text-danger">*</i> </label>
                                        <select name="employee" id="" class="form-select form-control chosen-select" required>
                                            <option value="" selected>Select Receiver Name</option>
                                            @foreach ($employee as $v_employee)
                                                <option value="{{$v_employee->id}}">{{$v_employee->name}}</option>
                                            @endforeach
                                        </select>
                                    </div> --}}

                                        <div class="col-lg-6">
                                            <input type="text" class="form-control mt-3 " name="receiver_name"
                                                placeholder="যার কাছ থেকে গ্রহণ করা হয়েছে">
                                            <div class="invalid-feedback receiver_name_error"></div>

                                        </div>
                                        {{-- <div class="col-lg-6">
                                        <input type="text" class="form-control mt-3 " name="designation"
                                            placeholder="Type Designation">

                                    </div> --}}
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control mt-3 " name="contact_no"
                                                placeholder="যোগাযোগ নম্বর">
                                            <div class="invalid-feedback contact_no_error"></div>
                                        </div>
                                        <div class="col-lg-12">
                                            <input type="text" class="form-control mt-3 " name="address"
                                                placeholder="ঠিকানা">
                                            <div class="invalid-feedback address_error"></div>
                                        </div>
                                        <div class="col-lg-12 bank my-2 input-parent-div">
                                            <label class="input-label-div" for="back_no">ব্যাংক <i
                                                    class="text-danger">*</i></label>
                                            <select name="bank_id" id="bank_id"
                                                class="form-control input-div-height form-select"
                                                onchange="filterAccount()">
                                                <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback bank_id_error"></div>
                                        </div>

                                        <div class="col-lg-12 bank  my-2 input-parent-div">
                                            <label class="input-label-div" for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i
                                                    class="text-danger">*</i></label>
                                            <select name="account_id" id="account"
                                                class="form-control input-div-height form-select">
                                                <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন
                                                </option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->account_no }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback account_id_error"></div>
                                        </div>
                                        <div class="col-lg-12 mobile  my-2 input-parent-div">
                                            <label class="input-label-div" for="mobile_no">মোবাইল নম্বর<i
                                                    class="text-danger">*</i></label>
                                            <input type="text" name="mobile_no"
                                                class="form-control input-div-height " />
                                            <div class="invalid-feedback mobile_no_error"></div>
                                        </div>
                                        <div class="col-lg-6 cheque  my-2 input-parent-div" id="cheque1">
                                            <label class="input-label-div" for="cheque_no">চেক নম্বর <i
                                                    class="text-danger">*</i></label>
                                            <input type="text" name="cheque_no"
                                                class="form-control input-div-height" />
                                            <div class="invalid-feedback cheque_no_error"></div>
                                        </div>
                                        <div class="col-lg-6 cheque  my-2 input-parent-div" id="cheque2">
                                            <label class="input-label-div" for="cheque_issue_date">চেক ইস্যু তারিখ <i
                                                    class="text-danger">*</i></label>
                                            <input type="date" name="cheque_issue_date"
                                                class="form-control input-div-height" />
                                            <div class="invalid-feedback cheque_issue_date_error"></div>
                                        </div>

                                        <div class="col-lg-6  my-2">
                                            <label for="Supplier">সংযুক্তি</label>
                                            <input type="file" name="attachment" />
                                            <div class="invalid-feedback attachment_error"></div>
                                        </div>
                                        <div class="col-lg-12 pt-3">
                                            <button class="btn btn-success btn-block"><i class="fa fa-check"></i> সংরক্ষণ
                                                করুন</button>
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
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('payment_date');
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0]; // Format: yyyy-mm-dd
            dateInput.value = formattedDate;
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#rentalBillForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                // Clear previous validation feedback
                $('input').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                $.ajax({
                    url: "{{ route('income-store') }}", // Your Laravel route
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            console.log(response);
                            window.location.href =
                                "{{ route('income-list') }}?modal_message=" +
                                encodeURIComponent(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            // Loop through validation errors
                            for (let field in errors) {
                                let inputElement = $(`[name="${field}"]`);
                                let errorElement = inputElement.next('.invalid-feedback');

                                // Show the validation error
                                inputElement.addClass('is-invalid');
                                errorElement.text(errors[field][0]);

                                // Listen for changes to remove the error when corrected
                                inputElement.on('input', function() {
                                    $(this).removeClass('is-invalid');
                                    errorElement.text('');
                                });
                            }
                        } else {
                            alert('Something went wrong. Please try again.');
                        }
                    }
                });
            });
        });
    </script>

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
                        <label for="category">Account Main Head <i
                                    class="text-danger">*</i></label>
                        <select name="category" id="category-` + i + `" class="form-control chosen-select" onchange="filterHead(this);newCategoryAdd(this);" >
                            <option value="">Choose Main Head...</option>
                            <option value="new_category">New Main Head</option>
                           @foreach ($categories as $t_category)
                                                    <option value="{{ $t_category->id }}"
                                                       >
                                                        {{ $t_category->category_name }}</option>
                                                @endforeach

                        </select>
                        <div id="categoryAdd-` + i + `">

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <label for="head">Account Sub Head <i
                                    class="text-danger">*</i></label>
                        <select name="head" id="head-` + i + `" class="form-control chosen-select" onchange="newHeadAdd(this);" >
                            <option value="">Select Sub Head...</option>
                            <option value="new_head">New Sub Head</option>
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
                        $('#head-' + id).append('<option value="new_head">আয়ের হেড নির্বাচন করুন</option>');
                        $('#head-' + id).append('<option value="new_head">নতুন আয়ের হেড</option>');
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
