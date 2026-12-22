@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <button class="text-end col-sm-2 btn btn-success " data-toggle="modal" data-target="#modal-add">
                            <i class="fa fa-plus" aria-hidden="true"></i> মিটার যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                মিটার লিস্ট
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
                        <form action="{{ route('meter_list') }}" method="POST">
                            @csrf

                            <div class="row pb-3">

                                <div class="col-lg-3 input-parent-div mt-3">
                                    <label class="input-label-div" for="property_id">সম্পত্তি</label>
                                    <select class="form-control input-div-height" name="property_id" id="filter_property">
                                        <option value="">সম্পত্তি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('property_id', request('property_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div mt-3">
                                    <label class="input-label-div" for="floor_id">ফ্লোর</label>
                                    <select class="form-control input-div-height" name="floor_id" id="filter_floor">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div mt-3">
                                    <label class="input-label-div" for="unit_id">ইউনিট</label>
                                    <select class="form-control input-div-height" name="unit_id" id="filter_unit">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>



                                <div class="col-lg-3 input-parent-div mt-3">
                                    <label class="input-label-div" for="floor_status">স্ট্যাটাস</label>
                                    <select class="form-control input-div-height" name="floor_status" id="filter_property">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        <option value="1"
                                            {{ old('floor_status', request('floor_status')) == '1' ? 'selected' : '' }}>
                                            Active</option>
                                        <option value="0"
                                            {{ old('floor_status', request('floor_status')) == '0' ? 'selected' : '' }}>
                                            Inactive</option>

                                    </select>
                                </div>


                                <div class="col-lg-3">
                                    <label for="action">অ্যাকশান</label> <br />
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                            </div>
                        </form>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>ক্র/নং</th>
                                    <th>মিটার নং</th>
                                    <th>মিটার টাইপ</th>
                                    <th>ইনস্টলেশনের তারিখ</th>
                                    <th>সম্পত্তি</th>
                                    <th>ইউনিট নং</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $serial = ($meter_data->currentPage() - 1) * $meter_data->perPage();
                                @endphp
                                @foreach ($meter_data as $meter)
                                    <tr>
                                        <td class="text-center">{{ ++$serial }}</td>
                                        <td class="text-center">{{ $meter->meter_type ?? '' }}</td>
                                        <td class="text-center">{{ $meter->meter_number ?? '' }}</td>
                                        <td class="text-center">{{ $meter->installation_date ?? '' }}</td>
                                        <td class="text-center">
                                            @if ($meter->unit->isNotEmpty())
                                                @foreach ($meter->unit as $assigned)
                                                    {{ $assigned->property->name ?? 'N/A' }} <br>
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($meter->unit->isNotEmpty())
                                                @foreach ($meter->unit as $assigned)
                                                    {{ $assigned['unit_name'] ?? 'N/A' }} <br>
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @if ($meter->status == 1)
                                                <span
                                                    style="background-color: #28c76f; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Active</span>
                                            @else
                                                <span
                                                    style="background-color: #ea5455; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-modal-{{ $meter->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a data-toggle="modal" data-target=".update-modal-{{ $meter->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            @if ($meter->status == 1)
                                                <a href="{{ route('meter_status', $meter->id) }}" style="padding: 2px;"
                                                    class="delete btn btn-xs btn-danger  mr-1">
                                                    <i class="fa fa-arrow-down"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('meter_status', $meter->id) }}" style="padding: 2px;"
                                                    class="delete btn btn-xs btn-success  mr-1">
                                                    <i class="fa fa-arrow-up"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{ $meter_data->links() }}
                            </div>
                        </div>
                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>


    <!-- Add Modal -->
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">মিটার যোগ করুন</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save_meter') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">মিটার নাম্বার<i
                                            class="text-danger">*</i></label>
                                    <input type="text" class="form-control input-div-height" name="meter_number"
                                        placeholder="Meter Number" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">মিটার টাইপ<i
                                            class="text-danger">*</i></label>
                                    <select name="meter_type" id="meter_type" class="form-control input-div-height">
                                        <option value="">মিটার টাইপ নির্বাচন করুন</option>
                                        <option value="prepaid">প্রিপেইড</option>
                                        <option value="postpaid">পোস্টপেইড </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">ইনস্টলেশনের তারিখ<i
                                            class="text-danger">*</i></label>
                                    <input type="date" class="form-control input-div-height" name="installation_date"
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">নোট<i class="text-danger">*</i></label>
                                    <textarea type="text" cols="3" class="form-control input-div-height" name="note" placeholder="Note..."
                                        required></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn form-btn-color  text-center ml-3 mb-3"><i
                                    class="fa fa-check"></i>
                                সংরক্ষণ করুন</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Edit Modal -->
    @foreach ($meter_data as $meter)
        <div class="modal fade update update-modal-{{ $meter->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>আপডেট মিটার</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('update_meter', $meter->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">

                                <div class="col-lg-6">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">মিটার নম্বর<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="meter_number"
                                            placeholder="Meter Number" value="{{ $meter->meter_number }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">মিটার টাইপ<i
                                                class="text-danger">*</i></label>
                                        <select name="meter_type" id="meter_type" class="form-control input-div-height">
                                            <option value="">মিটার টাইপ নির্বাচন করুন</option>
                                            <option value="prepaid" @if ('prepaid' == $meter->meter_type) selected @endif>
                                                প্রিপেইড</option>
                                            <option value="postpaid" @if ('postpaid' == $meter->meter_type) selected @endif>
                                                পোস্টপেইড</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">ইনস্টলেশনের তারিখ<i
                                                class="text-danger">*</i></label>
                                        <input type="date" class="form-control input-div-height"
                                            name="installation_date" value="{{ $meter->installation_date }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">নোট<i class="text-danger">*</i></label>
                                        <textarea type="text" cols="3" class="form-control input-div-height" name="note" placeholder="Note..."
                                            required>{!! $meter->note !!}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn form-btn-color  text-center ml-3 mb-3"><i
                                class="fa fa-check"></i>
                            আপডেট</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
    <!-- /.modal -->

    {{-- View modal start --}}
    @foreach ($meter_data as $meter)
        <div class="modal fade view-modal-{{ $meter->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>মিটারের বিবরণ দেখুন</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <table class="table table-sm">
                                <tr>

                                    <th width="20%">সম্পত্তি: </th>
                                    <td>
                                        @foreach ($meter->unit as $unitInfo)
                                            {{ $unitInfo->property->name ?? '' }}
                                            ({{ $unitInfo->floor->floor_name ?? '' }})
                                            <br> <br>
                                        @endforeach
                                    </td>
                                    <th width="20%">ইউনিট: </th>
                                    <td>
                                        @foreach ($meter->unit as $unitInfo)
                                            {{ $unitInfo->unit_name ?? '' }} <br>
                                        @endforeach
                                    </td>

                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">মিটার নং: </th>
                                    <td>{{ $meter->meter_number }}</td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">ইনস্টলেশনের তারিখ: </th>
                                    <td>
                                        {{ $meter->installation_date }}
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">নোট: </th>
                                    <td>
                                        {!! $meter->note !!}</td>
                                </tr>
                            </table>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endforeach
    {{-- View modal end --}}
@endsection
@push('script_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>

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
                        url: '/get-units-floor/' + floorId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log(data);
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
                let selectedRenterId = "{{ old('renter_id', request('renter_id')) }}";
                if (unitId) {
                    $.ajax({
                        url: '/get-renter/' + unitId + '/' + floorId + '/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#filter_renter').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');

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
                    $('#filter_renter').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });

        });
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
