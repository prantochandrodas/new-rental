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
                                বার্তা পাঠান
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
                        <div class="container  p-3">
                            <form action="{{ route('send-message') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row pb-3">

                                    <div class="col-lg-6 input-parent-div">
                                        <label class="input-label-div" for="filter_property_id">সম্পত্তি</label>
                                        <select class="form-control input-div-height" name="filter_property_id"
                                            id="filter_property">
                                            <option value="">একটি নির্বাচন করুন</option>
                                            <option value="all">সকল সম্পত্তি</option>
                                            @foreach ($properties as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('filter_property_id', request('filter_property_id')) == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6 input-parent-div">
                                        <label class="input-label-div" for="filter_floor">ফ্লোর</label>
                                        <select class="form-control input-div-height" name="filter_floor" id="filter_floor">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                    <div class="col-lg-6 input-parent-div mt-3">
                                        <label class="input-label-div" for="filter_unit">ইউনিট</label>
                                        <select class="form-control input-div-height" name="filter_unit" id="filter_unit">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>

                                    <div class="col-lg-6 input-parent-div mt-3">
                                        <label class="input-label-div" for="filter_renter_id">বাসিন্দা</label>
                                        <select class="form-control input-div-height" name="filter_renter_id"
                                            id="filter_renter">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                    {{-- <div class="col-lg-12 mt-3">
                                        <a style="color:white" class="btn btn-success" onclick="addField()"><i
                                                class="fa fa-plus" aria-hidden="true"></i> প্রাপক যোগ
                                            করুন</a>
                                    </div> --}}
                                    <div class="col-lg-6 mt-3">
                                        <label for="excel_file">এক্সেল ফাইল আপলোড করুন</label>
                                        <input type="file" name="excel_file" class="form-control"
                                            accept=".xlsx, .xls, .csv">
                                    </div>
                                    {{-- <div class="col-md-12" id="wrapper"></div> --}}
                                    <div class="col-lg-6 mt-3">
                                        <div class="input-parent-div">
                                            <label class="input-label-div" for="filter_renter_id">বার্তা</label>
                                            <textarea name="message" id="message" class="form-control  input-div-height" placeholder="বার্তা লিখুন" cols="30"
                                                rows="3"></textarea>
                                        </div>


                                    </div>

                                    <div class="col-lg-3">
                                        <label for="action">অ্যাকশান</label> <br />
                                        <button class="btn btn-success btn-block">
                                            <i class="fa fa-search"></i>বার্তা পাঠান
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>











    <!-- /.modal -->
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#filter_property').on('change', function() {
            let propertyId = $(this).val();
            let selectedFloorId =
                "{{ old('filter_floor', request('filter_floor')) }}"; // Preselected value for floor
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
            let propertyId = $('#filter_property_id').val();
            let selectedUnitId = "{{ old('filter_unit', request('filter_unit')) }}";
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

    });
</script>
<script>
    var i = 0;

    function addField() {
        i++;
        $("#wrapper").append(`
            <div class="row" id="row-${i}" >
                <div class="col-lg-11 my-3">
                    <div class=" input-parent-div"> 
                        <label class="form-label input-label-div">
                            প্রাপক নম্বর<i class="text-danger ">*</i>
                        </label>
                        <input type="number" class="form-control  input-div-height" id="extra_number" name="extra_number[]">
                    </div>
                </div>
                <div class="col-md-1 my-3">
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
{{-- <script>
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
                            '<option value="">Select floor</option>');
                        $.each(data.floors, function(key, value) {
                            $('#floor_id_' + renterId).append('<option value="' +
                                value.id + '">' + value.floor_name + '</option>'
                            );
                        });
                        $('#unit_id_' + renterId).empty().append(
                            '<option value="">Select Unit</option>');
                    }
                });
            } else {
                $('#floor_id_' + renterId).empty().append('<option value="">Select floor</option>');
                $('#unit_id_' + renterId).empty().append('<option value="">Select Unit</option>');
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
                            '<option value="">Select Unit</option>');
                        $.each(data.units, function(key, value) {
                            $('#unit_id_' + renterId).append('<option value="' +
                                value.id + '">' + value.unit_name + '</option>');
                        });
                    }
                });
            } else {
                $('#unit_id_' + renterId).empty().append('<option value="">Select Unit</option>');
            }
        });
    });
</script> --}}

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
