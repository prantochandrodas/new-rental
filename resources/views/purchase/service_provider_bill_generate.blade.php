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
                            সার্ভিস প্রোভাইডার বিল জেনারেট
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        <form action="{{ route('service-provider-bill-store') }}" method="post"
                            enctype="multipart/form-data" id="myForm">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            সার্ভিস প্রোভাইডার বিল জেনারেট
                                        </h6>


                                        <div id="propertyFields" class="col-lg-12">
                                            <div class="row">
                                                <div class="col-lg-6" style="padding: 0">
                                                    <label for="propertySelect">সম্পত্তি</label>
                                                    <select class="form-control chosen-select" name="property_id"
                                                        id="propertySelect">
                                                        <option value="">
                                                            সম্পত্তি নির্বাচন করুন...</option>
                                                        @foreach ($properties as $v_property)
                                                            <option value="{{ $v_property->id }}">
                                                                {{ $v_property->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('property_id')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6" style="padding-right: 0">
                                                    <label for="unit">ইউনিট</label>
                                                    <select class="form-control chosen-select" name="unit_id"
                                                        id="unit">
                                                        <option value="">ইউনিট নির্বাচন করুন...</option>
                                                    </select>
                                                    @error('unit_id')
                                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div>


                                        <div class="col-lg-6 mt-2" style="padding: 0">
                                            <label for="propertySelect">সার্ভিস প্রোভাইডার </label>
                                            <select class="form-control chosen-select" name="service_provider_id">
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
                                            <label for="service_name">সার্ভিসের নাম </label>
                                            <input type="text" class="form-control" name="service_name" id="service_name"
                                                placeholder="সার্ভিসের নাম">
                                            @error('service_name')
                                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-lg-6 mt-2">
                                            <label for="service_price">সার্ভিসের মূল্য </label>
                                            <input type="number" class="form-control" name="service_price"
                                                id="service_price" placeholder="সার্ভিসের মূল্য">
                                            @error('service_price')
                                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-lg-6 mt-2">
                                            <label for="bill_date">বিলের তারিখ</label>
                                            <input type="date" class="form-control" name="bill_date" id="bill_date">
                                            @error('bill_date')
                                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-lg-12 pt-3">
                                            <button class="btn btn-success btn-block" type="submit"><i
                                                    class="fa fa-check"></i> জেনারেট</button>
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
        function toggleFields() {
            const expenseType = document.querySelector('input[name="expense_type"]:checked').value;
            const propertyFields = document.getElementById('propertyFields');

            if (expenseType === 'general') {
                // Hide property-related fields
                propertyFields.style.display = 'none';
                clearErrorMessages(); // Clear errors if switching to 'General'
            } else {
                // Show property-related fields
                propertyFields.style.display = 'flex';
            }
        }

        // Form submission validation
        document.getElementById('myForm').addEventListener('submit', function(e) {
            let valid = true;

            // Clear previous errors
            clearErrorMessages();

            const expenseType = document.querySelector('input[name="expense_type"]:checked').value;

            // If Property is selected, check for required fields
            if (expenseType === 'property') {
                const propertySelect = document.getElementById('propertySelect');
                const unitSelect = document.getElementById('unit');

                // Validate property and unit fields
                if (!propertySelect.value) {
                    showError('property_id_error', 'Property selection is required.');
                    valid = false;
                }

                if (!unitSelect.value) {
                    showError('unit_id_error', 'Unit selection is required.');
                    valid = false;
                }
            }

            // If form is invalid, prevent submission
            if (!valid) {
                e.preventDefault();
            }
        });

        function showError(errorClass, message) {
            const errorElement = document.querySelector(`.${errorClass}`);
            if (errorElement) {
                errorElement.textContent = message;
            }
        }

        function clearErrorMessages() {
            document.querySelectorAll('.error').forEach(el => el.textContent = "");
        }

        // Initialize the form fields visibility
        window.addEventListener('DOMContentLoaded', function() {
            toggleFields(); // Call to set visibility on page load
        });
    </script>


    <script>
        $(".chosen-select").chosen();

        $(document).ready(function() {
            // When Division changes, load Districts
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
                                '<option value="">Select Unit</option>'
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
        });


        $(document).ready(function() {
            $('.bank').hide();
            $('.cheque').hide();
            $('.mobile').hide();
            $('.headAdd').hide();
            $('#advance-expense').hide();
            $('#advance-cheque').hide();

            console.log("ready!");
        });
        var i = 1;
    </script>
@endpush
