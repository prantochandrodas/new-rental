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
                        <h3 class="card-title">
                            সার্ভিস প্রোভাইডার পেমেন্ট
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        <form action="{{ route('service-provider-payment-store') }}" method="post"
                            enctype="multipart/form-data" id="myForm">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            সার্ভিস প্রোভাইডার পেমেন্ট
                                        </h6>
                                        <div class="col-lg-6 mt-2">
                                            <label for="propertySelect">সার্ভিস প্রোভাইডার </label>
                                            <select class="form-control chosen-select" name="service_provider_id"
                                                id="service_provider_id">
                                                <option value="">
                                                    সার্ভিস প্রোভাইডার নির্বাচন করুন...</option>
                                                @foreach ($supplier_data as $v_property)
                                                    <option value="{{ $v_property->id }}">
                                                        {{ $v_property->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('service_provider_id')
                                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-lg-6 mt-2">
                                            <label for="bills">বিল </label>
                                            <select class="form-control chosen-select" name="bill_id" id="bill_id">
                                                <option value="">
                                                    বিল নির্বাচন করুন...</option>

                                            </select>
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="Fund">ফান্ড <i class="text-danger">*</i></label>
                                            <select name="fund_id" id="fund_id" class="form-control" required
                                                onchange="checkPaymentType();checkType();">
                                                <option value="">একটি নির্বাচন করুন</option>
                                                @foreach ($fund_data as $v_fund)
                                                    <option value="{{ $v_fund->id }}">{{ $v_fund->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="Fund">পেমেন্ট টাইপ <i class="text-danger">*</i></label>
                                            <select name="payment_type" class="form-control" id="payment_type" required>
                                                <option value="">একটি নির্বাচন করুন</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Bank">Bank</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12">
                                            <label for="due_amount">বকেয়া পরিমাণ <i class="text-danger">*</i></label>
                                            <input type="number" id="due_amount" required name="due_amount"
                                                class="form-control" readonly />
                                            {{-- <input type="hidden" id="hidden_amount" required name="total_amount" class="form-control"/> --}}
                                        </div>
                                        <div class="col-lg-12">
                                            <label for="amount">পরিমাণ <i class="text-danger">*</i></label>
                                            <input type="number" id="amount" required name="amount"
                                                class="form-control" />
                                            {{-- <input type="hidden" id="hidden_amount" required name="total_amount" class="form-control"/> --}}
                                        </div>

                                        <div class="col-lg-12 bank">
                                            <label for="back_no">ব্যাংক <i class="text-danger">*</i></label>
                                            <select name="bank_id" id="bank_id"
                                                class="form-control form-select chosen-select" onchange="filterAccount()">
                                                <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-12 bank">
                                            <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i class="text-danger">*</i></label>
                                            <select name="account_id" id="account"
                                                class="form-control form-select chosen-select">
                                                <option value="" selected> নির্বাচন করুন ব্যাংক অ্যাকাউন্ট</option>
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
                                            <label for="cheque_issue_date">চেক ইস্যু তারিখ<i
                                                    class="text-danger">*</i></label>
                                            <input type="date" name="cheque_issue_date" class="form-control" />
                                        </div>


                                        <div class="col-lg-6">
                                            <label for="payment_date">পেমেন্ট তারিখ <i class="text-danger">*</i></label>
                                            <input type="date" name="payment_date" class="form-control" />
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="remarks">বিবরণ <i class="text-danger">*</i></label>
                                            <input type="text" name="remarks" class="form-control" />
                                        </div>
                                        <div class="col-lg-12 pt-3">
                                            <button class="btn btn-success btn-block" type="submit"><i
                                                    class="fa fa-check"></i> 
                                                    সাবমিট</button>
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
        $(document).ready(function() {
            // When Division changes, load Districts
            $('#service_provider_id').on('change', function() {
                var probiderId = $(this).val();
                if (probiderId) {
                    $.ajax({
                        url: '/get-bills/' + probiderId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#bill_id').empty();
                            $('#bill_id').append(
                                '<option value=""> বিল নির্বাচন করুন... </option>'
                            );
                            $.each(data, function(key, value) {
                                $('#bill_id').append('<option value="' +
                                    value.id +
                                    '">' + value.invoice_no + '</option>');
                            });
                        }
                    });
                } else {
                    $('#bill_id').empty();
                }
            });

            $('#bill_id').on('change', function() {
                var billId = $(this).val();
                if (billId) {
                    $.ajax({
                        url: '/get-due-amount/' + billId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#due_amount').val(data.due_amount ||
                            0); // Set due amount or default to 0
                        }
                    });
                } else {
                    $('#due_amount').val(0); // Reset due amount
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
@endpush
