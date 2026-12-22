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
                                বিল প্রিন্ট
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
                        <div style="width: 70%; margin:0px auto;">
                            <form action="{{ route('rental_bill_print') }}" method="POST">
                                @csrf
                                <div class="row pb-3">

                                    <div class="col-lg-12 input-parent-div my-2">
                                        <label class="input-label-div" for="bill_type">বিলের ধরণ</label>
                                        <select required class="form-control input-div-height" name="bill_type"
                                            id="bill_type" onchange="checkBillType()">
                                            <option value="">বিলের ধরণ নির্বাচন করুন</option>
                                            <option value="1"
                                                {{ old('bill_type', request('bill_type')) == '1' ? 'selected' : '' }}>Rent
                                                Bill
                                            </option>
                                            <option value="2"
                                                {{ old('bill_type', request('bill_type')) == '2' ? 'selected' : '' }}>Money
                                                Recipt
                                            </option>

                                        </select>
                                    </div>
                                    <div class="col-lg-12 input-parent-div my-2 bill">
                                        <label class="input-label-div" for="bill_no"> বিল নম্বর</label>
                                        <input type="text" class="form-control input-div-height" id="bill_no"
                                            name="bill_no" value="{{ request('bill_no') }}" placeholder="বিল নম্বর">
                                    </div>
                                    <div class="col-lg-12 input-parent-div my-2 money_recept">
                                        <label class="input-label-div" for="voucher_no"> ভাউচার নম্বর</label>
                                        <input type="text" class="form-control input-div-height" id="voucher_no"
                                            name="voucher_no" value="{{ request('voucher_no') }}"
                                            placeholder="ভাউচার নম্বর">
                                    </div>


                                    <div class="col-lg-2 mb-3 d-flex align-items-end">
                                        {{-- <a href="{{ url('rental-print?property_id=' . request()->get('property_id') . '&unit_id=' . request()->get('unit_id') . '&floor_id=' . request()->get('floor_id') . '&renter_id=' . request()->get('renter_id') . '&type=' . request()->get('type') . '&status=' . request()->get('status') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                            target="_blank" class="btn btn-warning float-end ">
                                            <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                        </a> --}}
                                        <button type="submit" class="btn btn-warning float-end">
                                            <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script_js')
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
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
        $(document).ready(function() {
            $('.bill').hide();
            $('.money_recept').hide();
        });

        function checkBillType() {
            var bill_type = document.getElementById('bill_type').value;
            if (bill_type == 2) {
                $('.bill').hide().removeAttr('required', true);
                $('.money_recept').show().prop('required', true);

            }
            if (bill_type == 1) {
                $('.money_recept').hide().removeAttr('required', true);
                $('.bill').show().prop('required', true);

            }

        }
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
                            // console.log(data);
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
