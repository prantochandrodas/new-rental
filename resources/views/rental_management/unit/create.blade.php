@extends('layouts.app')
<style type="text/css">
    fieldset {
        min-width: 0px;
        padding: 15px;
        margin: 7px;
        border: 2px solid #000000;
    }

    legend {
        float: none;
        background-image: linear-gradient(to bottom right, #0e0e0e, #000000);
        padding: 4px;
        width: 50%;
        color: rgb(255, 255, 255);
        border-radius: 7px;
        font-size: 17px;
        font-weight: 700;
        text-align: center;
    }

    label {
        font-weight: 700;
    }

    .line {
        border: 1px solid #000000;
    }


    /* date css End  */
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
                                ইউনিট এন্ট্রি
                            </h3>
                            <button class="btn btn-success" onclick="window.history.back();">
                                <svg style="width: 20px;" fill="#ffffff" viewBox="0 0 24 24" id="left-arrow"
                                    xmlns="http://www.w3.org/2000/svg" class="icon">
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
                        <form action="{{ route('save_unit') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <fieldset>
                                <legend style="color: hsl(0, 0%, 100%);">ইউনিট ইনফর্মেশন</legend>
                                <div class="row">
                                    <div class="col-lg-6 input-parent-div mt-3">
                                        <label class="input-label-div" for="property_id">সম্পত্তি<i
                                                class="text-danger">*</i></label>
                                        <select name="property_id" id="property_id"
                                            class="form-control input-div-height form-select" required>
                                            <option value="">সম্পত্তি নির্বাচন করুন</option>
                                            @foreach ($properties as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6 input-parent-div mt-3">
                                        <label class="input-label-div" for="floor_id">ফ্লোর<i
                                                class="text-danger">*</i></label>
                                        <select name="floor_id" id="floor_id"
                                            class="form-control input-div-height form-select" required>
                                            <option value="">ফ্লোর নির্বাচন করুন</option>
                                            @foreach ($floors as $item)
                                                <option value="{{ $item->id }}">{{ $item->floor_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mt-3 input-parent-div">
                                            <label class="form-label input-label-div"> ইউনিটের নাম<i
                                                    class="text-danger">*</i></label>
                                            <input type="text" class="form-control input-div-height" name="unit_name"
                                                placeholder="ইউনিটের নাম" required>
                                        </div>
                                    </div>


                                    <div class="col-lg-4">
                                        <div class="mb-3 mt-3 input-parent-div">
                                            <div class="form-group">
                                                <label for="size" class="input-label-div">সাইজ<i
                                                        class="text-danger">*</i></label>
                                                <input type="text" class="form-control input-div-height" name="size"
                                                    placeholder="আকার (বর্গফুট)" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mt-3 input-parent-div">
                                            <label class="form-label input-label-div">রেন্ট<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" class="form-control input-div-height" name="rent_amount"
                                                placeholder="ইউনিট ভাড়া" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3 mt-3 input-parent-div">
                                            <label class="form-label input-label-div">মন্তব্য</label>
                                            <textarea type="text" cols="3" class="form-control input-div-height" name="note" placeholder="মন্তব্য"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend style="color: hsl(0, 0%, 100%);"> বিল তথ্য </legend>
                                <div class="row">
                                    <div class="col-lg-3 my-2">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">পানি বিল<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" min="0" step="0.01"
                                                class="form-control input-div-height" name="water_bill"
                                                placeholder="পানি বিল" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 my-2">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">আবর্জনা বিল<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" min="0" step="0.01"
                                                class="form-control input-div-height" name="trash_bill"
                                                placeholder="ময়লার বিল" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 my-2">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">নিরাপত্তা বিল<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" min="0" step="0.01"
                                                class="form-control input-div-height" name="security_bill"
                                                placeholder="নিরাপত্তা বিল" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 my-2">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">সার্ভিস চার্জ<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" class="form-control input-div-height"
                                                name="service_charge" min="0" step="0.01"
                                                placeholder="সার্ভিস চার্জ" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">গ্যাস ব্যবহারের ধরন<i
                                                    class="text-danger">*</i></label>
                                            <select name="gas_bill_type" id="gas_bill_type"
                                                class="form-control input-div-height" require>
                                                <option>গ্যাস ব্যবহারের ধরন নির্বাচন করুন</option>
                                                <option value="1" selected>প্রিপেইড</option>
                                                <option value="2">পোস্টপেইড</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div id="gas_ordanary_bill_container" style="display: none" class="col-lg-6">
                                        <div class="col-lg-12">
                                            <div class="mb-3 input-parent-div">
                                                <label class="form-label input-label-div">গ্যাস বিল<i
                                                        class="text-danger">*</i></label>
                                                <input type="number" min="0" step="0.01"
                                                    class="form-control input-div-height" name="gas_bill"
                                                    placeholder="গ্যাস বিল">
                                            </div>
                                        </div>
                                    </div>
                                    <div id="gas_bill_container" style="display: none" class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3 input-parent-div">
                                                    <label class="form-label input-label-div">গ্যাস মিটার নাম্বার<i
                                                            class="text-danger">*</i></label>
                                                    <input type="text" min="0" step="0.01"
                                                        class="form-control input-div-height" name="gas_meter_no"
                                                        placeholder="গ্যাস মিটার নাম্বার">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3 input-parent-div">
                                                    <label class="form-label input-label-div"> প্রতি ইউনিটের হার<i
                                                            class="text-danger">*</i></label>
                                                    <input type="number" class="form-control input-div-height"
                                                        name="g_rate_per_unit" placeholder="প্রতি ইউনিটের হার">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-lg-6">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">বিদ্যুৎ (মিটার নং)<i
                                                    class="text-danger">*</i></label>
                                            <select name="meter_id" id="meter_id"
                                                class="form-control input-div-height form-select" required>
                                                <option value="">মিটার নম্বর নির্বাচন করুন</option>
                                                @foreach ($meters as $item)
                                                    @php
                                                        $unitExists = App\Models\Unit::where('meter_id', $item->id)
                                                            ->where(['company_id' => Session::get('company_id')])
                                                            ->where('status', 1)
                                                            ->exists();
                                                    @endphp

                                                    @if (!$unitExists)
                                                    @endif
                                                    <option value="{{ $item->id }}"
                                                        data-meter-type="{{ $item->meter_type }}">{{ $item->meter_number }}
                                                        ({{ $item->meter_type }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div id="prePaidMeterContainer" class="col-lg-6" style="display: none;">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">বিদ্যুৎ বিল<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" class="form-control input-div-height"
                                                name="electricity_bill" min="0" step="0.01"
                                                placeholder="বিদ্যুৎ বিল">
                                        </div>
                                    </div>

                                    <div id="postPaidMeterContainer" class="col-lg-6" style="display: none;">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">প্রতি ইউনিটের হার<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" class="form-control input-div-height"
                                                name="e_rate_per_unit" min="0" step="0.01"
                                                placeholder="প্রতি ইউনিটের হার">
                                        </div>
                                    </div>


                                </div>
                                <button type="submit" class="btn btn-success  text-center col-md-12 mb-3"><i
                                        class="fa fa-check"></i>
                                    সংরক্ষণ করুন</button>
                            </fieldset>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script_js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // JavaScript to toggle visibility based on selection
            const billTypeDropdown = document.getElementById('gas_bill_type');
            const billCategoryContainer = document.getElementById('gas_ordanary_bill_container');
            const gasBillMeterContainer = document.getElementById('gas_bill_container');

            if (!billTypeDropdown || !billCategoryContainer) {
                console.error('Element not found: Ensure correct IDs for bill_types and bill_category_container');
                return;
            }

            billTypeDropdown.addEventListener('change', function() {
                console.log(this.value);
                if (this.value === "2") {
                    billCategoryContainer.style.display = 'block'; // Show the bill category dropdown
                    gasBillMeterContainer.style.display = 'none'; // Show the bill category dropdown
                } else if (this.value === "1") {
                    billCategoryContainer.style.display = 'none';
                    gasBillMeterContainer.style.display = 'block';
                }
            });

            // Trigger the change event on page load to set the initial visibility
            billTypeDropdown.dispatchEvent(new Event('change'));
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const meterSelect = document.getElementById('meter_id');
            const postPaidContainer = document.getElementById('postPaidMeterContainer');
            const prePaidMeterContainer = document.getElementById('prePaidMeterContainer');
            const rateInput = document.querySelector('[name="e_rate_per_unit"]');
            // Event listener for when the user changes the select option
            meterSelect.addEventListener('change', function() {
                const selectedOption = meterSelect.options[meterSelect.selectedIndex];
                const meterType = selectedOption.getAttribute('data-meter-type');

                if (meterType === 'postpaid') {
                    postPaidContainer.style.display = 'block';
                    prePaidMeterContainer.style.display = 'none';
                    rateInput.setAttribute('required', 'required');
                } else {
                    prePaidMeterContainer.style.display = 'block';
                    postPaidContainer.style.display = 'none'; // Hide the container
                    rateInput.removeAttribute('required'); // Remove the required attribute
                    rateInput.value = ''; // Clear the value to prevent accidental form submission
                }
            });
        });
    </script>
    <script>
        $(".chosen-select").chosen();

        $(document).ready(function() {
            // When Property is selected
            $('#property_id').on('change', function() {
                let propertyId = $(this).val();
                if (propertyId) {
                    $.ajax({
                        url: '/get-floors-by-property/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#floor_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.floors, function(key, value) {
                                $('#floor_id').append('<option value="' + value.id +
                                    '">' + value.floor_name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#floor_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                    $('#unit_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });

        });
    </script>
@endpush
