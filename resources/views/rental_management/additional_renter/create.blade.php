@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                নতুন ভাড়াটিয়া সংযোজন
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
                    <div class="card-body">
                        <form action="{{ route('additional_save_renter') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">

                                <!-- Resident Information Section -->
                                <div class="section-heading mb-4">
                                    <h4 class="text-center font-weight-bold">বাসিন্দার তথ্য</h4>
                                    <hr class="w-25 mx-auto">
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="input-label-div" for="property_id">প্রোপাটিঃ-<i
                                                class="text-danger">*</i></label>
                                        <select name="property_id" id="property_id"
                                            class="form-control input-div-height form-select" required>
                                            <option value="">প্রোপাটি নির্বাচন করুন</option>
                                            @foreach ($properties as $item)
                                                <option value="{{ $item->id }}" data-address="{{ $item->address }}">
                                                    {{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="input-label-div" for="floor_id">ফ্লোর<i
                                                class="text-danger">*</i></label>
                                        <select name="floor_id" id="floor_id"
                                            class="form-control input-div-height form-select" required>
                                            <option value="">ফ্লোর নির্বাচন করুন</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="input-label-div" for="unit_id">ইউনিট<i
                                                class="text-danger">*</i></label>
                                        <select name="unit_id" id="unit_id"
                                            class="form-control input-div-height form-select" required>
                                            <option value="">ইউনিট নির্বাচন করুন</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">বাসিন্দার নাম<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="name"
                                            placeholder="বাসিন্দার নাম" required>
                                    </div>

                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">ছবি সংযুক্তি<i
                                                class="text-danger">*</i></label>
                                        <input type="file" class="form-control input-div-height" name="renter_picture"
                                            required>
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">পিতা <i class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="father_name"
                                            placeholder="বাসিন্দার পিতার নাম" required>
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">মাতা<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="mother_name"
                                            placeholder="বাসিন্দার মাতার নাম" required>
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">NID নম্বর<i
                                                class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height" name="nid_no"
                                            placeholder="NID নম্বর" required>
                                    </div>



                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">পেশা<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="renter_occupation"
                                            placeholder="পেশা" required>
                                    </div>

                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="input-label-div" for="nid">NID সংযুক্তি<i
                                                class="text-danger">*</i></label>
                                        <input type="file" name="nid" class="form-control input-div-height" />
                                    </div>

                                    <div class="col-lg-12 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">কর্মস্থলের ঠিকানা<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height"
                                            name="renter_work_place" placeholder="কর্মস্থলের ঠিকানা" required>
                                    </div>

                                    <div class="col-lg-12 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">বর্তমান ঠিকানা<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height"
                                            name="present_address" id="present_address" placeholder="বর্তমান ঠিকানা"
                                            disabled required>
                                        <!-- Hidden input to hold the address value -->
                                        <input type="hidden" name="hidden_present_address" id="hidden_present_address">
                                    </div>
                                    <div class="col-lg-12 mb-2">
                                        <label class="form-label">স্থায়ী ঠিকানাঃ-

                                    </div>
                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="input-label-div" for="village">গ্রাম <i
                                                class="text-danger">*</i></label>
                                        <input type="text" name="village" placeholder="গ্রাম"
                                            class="form-control input-div-height" />
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">ওয়ার্ড<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="ward"
                                            placeholder="ওয়ার্ড">
                                    </div>
                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="input-label-div" for="union_or_city_corporation">ইউনিয়ন/সিটি
                                            কর্পোরেশন<i class="text-danger">*</i></label>
                                        <input type="text" name="union_or_city_corporation"
                                            class="form-control input-div-height" placeholder="ইউনিয়ন/সিটি কর্পোরেশন" />
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">থানা<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="police_station"
                                            placeholder="থানা">
                                    </div>
                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">পোস্ট অফিস <i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="post_office"
                                            placeholder="পোস্ট অফিস">
                                    </div>
                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">জেলা <i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="district"
                                            placeholder="জেলা">
                                    </div>
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">নির্ধারিত অগ্রিম<i
                                                class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height" name="advance"
                                            placeholder="নির্ধারিত অগ্রিম" required>
                                    </div>
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">অগ্রিম পরিশোধ<i
                                                class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height"
                                            name="paid_advance_amount" placeholder="অগ্রিম পরিশোধ" required>
                                    </div>
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">ভাড়া শুরুর তারিখ<i
                                                class="text-danger">*</i></label>
                                        <input type="date" class="form-control input-div-height"
                                            name="rent_start_date" required>
                                    </div>



                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">১। ফোন নম্বরঃ<i
                                                class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height" name="phone"
                                            placeholder="ফোন নম্বর" required>
                                    </div>

                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">২।<i class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height"
                                            name="emergency_phone" placeholder="জরুরী ফোন নম্বর">
                                    </div>


                                </div>

                                <div class="row">

                                </div>







                                <div class="section-heading mb-4">
                                    <h4 class="text-center font-weight-bold">পরিবার/সঙ্গীর তথ্য বিবরণী</h4>
                                    <hr class="w-25 mx-auto">
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary mt-3 mb-3" onclick="addField()">যোগ
                                        করুন</button>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div"> নাম<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="other_name[]"
                                            placeholder="নাম">
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">সম্পর্ক<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="relation[]"
                                            placeholder="সম্পর্ক">
                                    </div>

                                    <div class="col-lg-4 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">জন্ম তারিখ<i
                                                class="text-danger">*</i></label>
                                        <input type="date" class="form-control input-div-height"
                                            name="date_of_birth[]" placeholder="জন্ম তারিখ">
                                    </div>
                                </div>
                                <div id="wrapper"></div>



                                <!-- Submit Section -->
                                <div class="col-lg-12 mb-3 text-center">
                                    <button type="submit" class="btn btn-success text-center col-md-12 mb-3">
                                        <i class="fa fa-check"></i> সংরক্ষণ করুন
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#property_id').on('change', function() {
            let propertyId = $(this).val();
            if (propertyId) {
                // Find the address from the selected property
                let address = $('#property_id option:selected').data('address');

                if (address) {
                    // Set the value to the visible input and the hidden input
                    $('#present_address').val(address).prop('disabled',
                        true); // Set the address and disable the input
                    $('#hidden_present_address').val(address); // Set the value for the hidden input
                }
            } else {
                // Reset the address field and enable it if no property is selected
                $('#present_address').val('').prop('disabled', false);
                $('#hidden_present_address').val(''); // Clear the hidden input
            }
        });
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
                            '<option value="">ফ্লোর নির্বাচন করুন</option>');
                        $.each(data.floors, function(key, value) {
                            $('#floor_id').append('<option value="' + value.id +
                                '">' + value.floor_name + '</option>');
                        });
                    }
                });
            } else {
                $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
                $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
            }
        });

        // When Floor is selected
        $('#floor_id').on('change', function() {
            let floorId = $(this).val();
            let propertyId = $('#property_id').val();
            if (floorId) {
                $.ajax({
                    url: '/get-units-floor/' + floorId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {

                        $('#unit_id').empty().append(
                            '<option value="">ইউনিট নির্বাচন করুন</option>');
                        $.each(data.units, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id +
                                '">' + value.unit_name + '</option>');
                        });
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
            }
        });
    });
</script>


<script>
    // Delegate the input event to dynamically added fields


    var i = 0;

    function addField() {
        i++;
        $("#wrapper").append(`
                <div class="row" id="row-${i}">
                   <div class="col-lg-4 mb-3 input-parent-div">
                                    <label class="form-label input-label-div"> নাম<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control input-div-height" name="other_name[]" placeholder="নাম">
                                </div>

                                <div class="col-lg-4 mb-3 input-parent-div">
                                    <label class="form-label input-label-div">সম্পর্ক<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control input-div-height" name="relation[]" placeholder="সম্পর্ক">
                                </div>

                                <div class="col-lg-3 mb-3 input-parent-div">
                                    <label class="form-label input-label-div">জন্ম তারিখ<i class="text-danger">*</i></label>
                                    <input type="date" class="form-control input-div-height" name="date_of_birth[]" >
                                </div>
                    <div class="col-md-1 mb-1">
                        <button type="button" class="remove btn btn-md btn-danger text-center mt-1 ml-2" onclick="removeRow(${i})">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
            `);
    }

    function removeRow(rowId) {
        $(`#row-${rowId}`).remove();
    }
</script>
<script>
    $(document).ready(function() {
        // When Property is selected
        $('[id^="property_id_"]').on('change', function() {
            let propertyId = $(this).val();
            let renterId = $(this).attr('id').split('_')[2];
            if (propertyId) {
                $.ajax({
                    url: '/get-floors-by-property/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#floor_id_' + renterId).empty().append(
                            '<option value="">ফ্লোর নির্বাচন করুন</option>');
                        $.each(data.floors, function(key, value) {
                            $('#floor_id_' + renterId).append('<option value="' +
                                value.id + '">' + value.floor_name + '</option>'
                            );
                        });
                        $('#unit_id_' + renterId).empty().append(
                            '<option value="">ইউনিট নির্বাচন করুন</option>');
                    }
                });
            } else {
                $('#floor_id_' + renterId).empty().append(
                    '<option value="">ফ্লোর নির্বাচন করুন</option>');
                $('#unit_id_' + renterId).empty().append(
                    '<option value="">ইউনিট নির্বাচন করুন</option>');
            }
        });

        // When Floor is selected
        $('[id^="floor_id_"]').on('change', function() {
            let floorId = $(this).val();
            let renterId = $(this).attr('id').split('_')[2];
            let propertyId = $('#property_id_' + renterId).val();
            if (floorId) {
                $.ajax({
                    url: '/get-units-by-floor/' + floorId + '/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id_' + renterId).empty().append(
                            '<option value="">ইউনিট নির্বাচন করুন</option>');
                        $.each(data.units, function(key, value) {
                            $('#unit_id_' + renterId).append('<option value="' +
                                value.id + '">' + value.unit_name + '</option>');
                        });
                    }
                });
            } else {
                $('#unit_id_' + renterId).empty().append(
                    '<option value="">ইউনিট নির্বাচন করুন</option>');
            }
        });
    });
</script>
