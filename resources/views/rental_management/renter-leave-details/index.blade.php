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
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #d4edda;">
                    <h5 class="modal-title text-center" id="errorModalLabel" style="font-weight: bold; color: #721c24;">
                        Error
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #721c24;">
                    {{ session('modal_message_error') }}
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
                        <button class="text-end col-sm-2 btn btn-success" data-toggle="modal" data-target="#modal-add">
                            <i class="fa fa-plus" aria-hidden="true"></i> তথ্য যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                বাসিন্দার প্রস্থান সংক্রান্ত তথ্য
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
                        <form action="{{ route('enter-leave-details') }}" method="POST">
                            @csrf
                            <div class="row pb-3">

                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="filter_property_id">সম্পত্তি</label>
                                    <select class="form-control input-div-height" name="filter_property_id"
                                        id="filter_property">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('filter_property_id', request('filter_property_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="filter_floor">ফ্লোর</label>
                                    <select class="form-control input-div-height" name="filter_floor" id="filter_floor">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="filter_unit">ইউনিট</label>
                                    <select class="form-control input-div-height" name="filter_unit" id="filter_unit">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>

                                {{-- <div class="col-lg-3">
                                    <label for="filter_renter_id">বাসিন্দা</label>
                                    <select class="form-control" name="filter_renter_id" id="filter_renter">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div> --}}
                                {{-- <div class="col-lg-3">
                                    <label for="type"> বিল টাইপ</label>
                                    <select class="form-control" name="type">
                                        <option value="">বিল টাইপ নির্বাচন করুন</option>
                                        <option value="Monthly Rent">Monthly Rent</option>
                                        <option value="Electricity Bill">Electricity Bill</option>
                                    </select>
                                </div> --}}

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
                                    <th>সম্পত্তি</th>
                                    <th>ফ্লোর</th>
                                    <th>ইউনিট</th>
                                    <th>বাসিন্দার নাম</th>
                                    <th>তথ্য সংযোজনের তারিখ</th>
                                    <th>ভাড়া শুরু হওয়ার তারিখ</th>
                                    <th>ভাড়া শেষ হওয়ার তারিখ</th>
                                    @if (auth()->user()->role == 'SuperAdmin')
                                        <th>অ্যাকশান</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $serial = ($renter_data->currentPage() - 1) * $renter_data->perPage();
                                @endphp
                                {{-- @dd($renter_data) --}}
                                @foreach ($renter_data as $item)
                                    <tr>
                                        <td class="text-center">{{ ++$serial }}</td>
                                        <td class="text-center">{{ $item->property->name ?? '' }}</td>
                                        <td class="text-center">{{ $item->floor->floor_name ?? '' }}</td>
                                        <td class="text-center">{{ $item->unit->unit_name ?? '' }}</td>
                                        <td class="text-center">{{ $item->renter->name ?? '' }}</td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($item->created_at)->format('F d, Y') ?? '' }}
                                        </td>

                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($item->rent_start_date)->format('F d, Y') ?? '' }}
                                        </td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($item->rent_end_date)->format('F d, Y') ?? '' }}</td>
                                        @if (auth()->user()->role == 'SuperAdmin')
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <a data-id="{{ $item->id }}" style="padding:2px; color:white"
                                                        class="btn btn-SM edit btn-info  mr-1">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="javascript:void(0);"
                                                        class="btn  btn-sm toggle-status-btn  mr-1 {{ $item->renter && $item->renter->status == 1 ? 'btn-success' : 'btn-danger' }}"
                                                        data-id="{{ $item->id }}"
                                                        data-status="{{ $item->renter->status }}"
                                                        onclick="confirmStatusChange({{ $item->id }})">
                                                        {{ $item->renter && $item->renter->status == 1 ? 'Active' : 'Inactive' }}
                                                    </a>

                                                    <a href="javascript:void(0);"
                                                        onclick="confirmDelete({{ $item->id }})">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{ $renter_data->links() }}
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
                    <h4 class="modal-title">বাসিন্দা প্রস্থান সংক্রান্ত তথ্য</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save_renter_leave_details') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="property_id">সম্পত্তি<i
                                        class="text-danger">*</i></label>
                                <select name="property_id" id="property_id"
                                    class="form-control input-div-height form-select" required>
                                    <option value="">সম্পত্তি যোগ করুন</option>
                                    @foreach ($properties as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="floor_id">ফ্লোর<i class="text-danger">*</i></label>
                                <select name="floor_id" id="floor_id" class="form-control input-div-height form-select"
                                    required>
                                    <option value=""> ফ্লোর নির্বাচন করুন</option>
                                </select>
                            </div>

                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="unit_id">ইউনিট<i class="text-danger">*</i></label>
                                <select name="unit_id" id="unit_id" class="form-control input-div-height form-select"
                                    required>
                                    <option value="">ইউনিট যোগ করুন</option>
                                </select>
                            </div>
                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="renter_id">বাসিন্দা</label>
                                <select class="form-control input-div-height" name="renter_id" id="renter_id">
                                    <option value="">একটি নির্বাচন করুন</option>

                                </select>
                            </div>
                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="filter_renter_id">ভাড়া শুরুর তারিখ</label>
                                <input type="date" name="rent_start_date" class="form-control input-div-height"
                                    disabled>
                                <input type="hidden" name="hidden_rent_start_date">
                            </div>


                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="rent_end_date">ভাড়া শেষ হওয়ার তারিখ</label>
                                <input type="date" name="rent_end_date" class="form-control input-div-height">
                            </div>

                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="advance_left">অগ্রিমের পরিমাণ</label>
                                <input type="text" placeholder="অগ্রিমের পরিমাণ" name="advance_left"
                                    class="form-control input-div-height" disabled>
                                <input type="hidden" name="hidden_advance_left">
                            </div>
                            <div class="col-lg-6 mb-3 input-parent-div">
                                <label class="input-label-div" for="current_due">বর্তমান বকেয়া</label>
                                <input type="text" placeholder="বর্তমান বকেয়া" name="current_due"
                                    class="form-control input-div-height" disabled>
                                <input type="hidden" name="hidden_current_due">
                            </div>


                            <button type="submit" class="btn form-btn-color text-center col-md-12 mb-3"><i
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




    <div class="modal fade  update update-modal" id="updateModal" tabindex="-1" role="dialog"
        aria-labelledby="updateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow">

            </div>
        </div>
    </div>


    {{-- @foreach ($renter_data as $renter)
        <div class="modal fade view-modal-{{ $renter->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header bg-info text-white">
                        <!-- <h5 class="modal-title w-100 text-center">বাসিন্দা/ভাড়াটিয়া তথ্য</h5> -->
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body">
                        <div class="container">
                            <!-- বাসিন্দাের সাধারণ তথ্য -->
                            <div class="section mb-4">
                                <div style=" margin-bottom: 10px;">
                                    <!-- Print Button with Icon -->
                                    <a href="{{ route('renter_print', $renter->id) }}">
                                        <button
                                            style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; cursor: pointer; font-size: 16px;">
                                            <i class="fas fa-print"></i> Print
                                        </button>
                                    </a>

                                </div>
                                <div>
                                    <h5 class="modal-title w-100 text-center">বাসিন্দা/ভাড়াটিয়া তথ্য</h5>
                                    <h6 class="section-title p-2 rounded text-center"
                                        style="font-weight: 700; font-size: 20px;">{{ $renter->present_address }}</h6>
                                </div>
                                <div style="display: flex; justify-content: flex-end;">
                                    <img src="{{ asset($renter->renter_picture) }}" alt="renter_picture"
                                        style="height: 100px">
                                </div>
                                <div style="width: 100%; margin: 0px auto;" class="mt-4">
                                    <div class="d-flex justify-content-between">
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ১। নাম :</span>
                                            {{ $renter->name ?? 'N/A' }}
                                        </p>
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ২। পিতা :</span>
                                            {{ $renter->father_name ?? 'N/A' }}
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ৩। মাতা :</span>
                                            {{ $renter->mother_name ?? 'N/A' }}
                                        </p>
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ৪। NID নম্বর :</span>
                                            {{ $renter->nid_no ?? 'N/A' }}
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ৫। পেশা :</span>
                                            {{ $renter->renter_occupation ?? 'N/A' }}
                                        </p>
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ৬। কর্ম স্থলের ঠিকানা :</span>
                                            {{ $renter->renter_work_place ?? 'N/A' }}
                                        </p>
                                    </div>
                                    @php
                                        $firstAddress = $renter->RenterAddress->first();
                                    @endphp
                                    <div class="d-flex justify-content-between">
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ৭। স্থায়ী ঠিকানা :</span>
                                            @if ($firstAddress)
                                                গ্রাম : {{ $firstAddress->village ?? 'N/A' }},
                                            @endif

                                            @if ($firstAddress)
                                                ওয়ার্ড : {{ $firstAddress->ward ?? 'N/A' }},
                                            @endif

                                            @if ($firstAddress)
                                                ইউনিয়ন/সিটি কর্পোরেশন :
                                                {{ $firstAddress->union_or_city_corporation ?? 'N/A' }},
                                            @endif

                                            @if ($firstAddress)
                                                ইউনিয়ন/সিটি কর্পোরেশন :
                                                {{ $firstAddress->union_or_city_corporation ?? 'N/A' }},
                                            @endif

                                            @if ($firstAddress)
                                                থানা : {{ $firstAddress->police_station ?? 'N/A' }},
                                            @endif

                                            @if ($firstAddress)
                                                পোষ্ট : {{ $firstAddress->post_office ?? 'N/A' }},
                                            @endif

                                            @if ($firstAddress)
                                                জেলা : {{ $firstAddress->district ?? 'N/A' }},
                                            @endif
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ৮। ফোন নম্বর :</span>
                                            {{ $renter->phone ?? 'N/A' }}
                                        </p>
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ৯। জরুরী ফোন নং :</span>
                                            {{ $renter->emergency_phone ?? 'N/A' }}
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold;"> ১০। ভাড়া শুরুর তারিখ : </span>
                                            {{ \Carbon\Carbon::parse($renter->rent_start_date)->format('d/m/Y') ?? 'N/A' }}
                                        </p>
                                    </div>
                                    <div>

                                        <h6 class="section-title p-2 rounded text-center"
                                            style="font-weight: 700; font-size: 20px;">পরিবার/সঙ্গীর তথ্য বিবরণী</h6>
                                        <table border="1"
                                            style="width: 100%; border-collapse: collapse; text-align: center;">
                                            <thead>
                                                <tr>
                                                    <th style="padding: 8px;">ক্র/নং</th>
                                                    <th style="padding: 8px;">নাম</th>
                                                    <th style="padding: 8px;">সম্পর্ক</th>
                                                    <th style="padding: 8px;">জন্ম তারিখ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Example row -->
                                                @foreach ($renter->otherDetails as $details)
                                                    <tr>
                                                        <td style="padding: 8px;">{{ $loop->iteration }}</td>
                                                        <td style="padding: 8px;">{{ $details->name }}</td>
                                                        <td style="padding: 8px;">{{ $details->relation }}</td>
                                                        <td style="padding: 8px;">{{ $details->date_of_birth }}</td>
                                                    </tr>
                                                @endforeach
                                                <!-- Add more rows as needed -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-flex justify-content-between" style="margin-top: 80px;">
                                        <p style="font-size: 15px;">
                                            <span style="font-weight: bold; border-top:1px solid black; padding-top:10px">
                                                ভাড়াটিয়ার স্বাক্ষর : </span>

                                        </p>
                                        <p style="font-size: 15px; border-top:1px solid black; padding-top:10px">
                                            <span style="font-weight: bold;"> বাড়ীওয়ালার স্বাক্ষর : </span>

                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach --}}



    <!-- /.modal -->
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this?")) {
            $.ajax({
                url: "{{ route('leave-data-delete', ':id') }}".replace(':id', id),
                type: "GET",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        window.location.href =
                            "{{ route('enter-leave-details') }}?modal_message=" +
                            encodeURIComponent(response.message);
                    }
                    if (response.error) {
                        window.location.href =
                            "{{ route('enter-leave-details') }}?modal_message_error=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    alert("Error deleting item!"); // Show error message
                }
            });
        }
    }
</script>
@if (request()->has('modal_message'))
    <script>
        $(document).ready(function() {
            // Show the success modal
            $('#successModal .modal-body').text("{{ request('modal_message') }}");
            $('#successModal').modal('show');

            // Clear the query parameter from the URL
            const url = new URL(window.location.href);
            url.searchParams.delete('modal_message');
            window.history.replaceState(null, '', url);
        });
    </script>
@endif
@if (request()->has('modal_message_error'))
    <script>
        $(document).ready(function() {
            // Show the success modal
            $('#errorModal .modal-body').text("{{ request('modal_message_error') }}");
            $('#errorModal').modal('show');

            // Clear the query parameter from the URL
            const url = new URL(window.location.href);
            url.searchParams.delete('modal_message_error');
            window.history.replaceState(null, '', url);
        });
    </script>
@endif
<script>
    function confirmStatusChange(renterId) {
        // Display the confirmation dialog
        if (confirm('আপনি কি নিশ্চিত যে আপনি স্ট্যাটাস পরিবর্তন করতে চান?')) {
            // Prepare the AJAX request to update the status
            $.ajax({
                url: '/renter/toggle-status/' + renterId, // Adjust the route URL if needed

                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                    renter_id: renterId, // Pass renter ID to the server
                },
                success: function(response) {
                    // Handle success
                    alert('স্ট্যাটাস সফলভাবে পরিবর্তন করা হয়েছে!');
                    location.reload(); // Reload the page to reflect the changes
                },
                error: function(xhr, status, error) {
                    // Handle error
                    alert('স্ট্যাটাস পরিবর্তন করতে সমস্যা হয়েছে!');
                }
            });
        }
    }
</script>
<script>
    $(document).on('click', '.edit', function() {
        var dataId = $(this).data('id');
        $.ajax({
            url: '/edit-leave-details/' + dataId,
            type: 'GET',
            success: function(response) {
                $('#modalShow').html(response);
                $('#updateModal').modal('show');

            }
        })
    });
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
                                '" >' + value.floor_name +
                                '</option>');
                        });
                        $('#floor_id').trigger(
                            'change'); // Optional: Trigger change if needed
                    }
                });
            } else {
                $('#floor_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                $('#unit_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
            }
        });

        // When Property is selected

        if ($('#property_id').val()) {
            $('#property_id').trigger('change');
        }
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
                        console.log(data);
                        $('#unit_id').empty().append(
                            '<option value="">একটি নির্বাচন করুন</option>');
                        $.each(data.units, function(key, value) {

                            $('#unit_id').append('<option value="' + value.id +
                                '" >' + value.unit_name +
                                '</option>');
                            $('#unit_id').trigger('change');

                        });
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
            }
        });

        $('#unit_id').on('change', function() {

            let unitId = $(this).val();

            let propertyId = $('#property_id').val();
            let floorId = $('#floor_id').val();
            if (unitId) {
                $.ajax({
                    url: '/get-renter/' + unitId + '/' + floorId + '/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#renter_id').empty().append(
                            '<option value="">বাসিন্দা নির্বাচন করুন</option>');

                        $.each(data.renter, function(key, value) {


                            $('#renter_id').append('<option value="' + value
                                .id +
                                '">' + value.name +
                                '</option>');
                        });
                    }
                });
            } else {
                $('#renter_id').empty().append('<option value="">বাসিন্দা নির্বাচন করুন</option>');
            }
        });

        $('#update_renter').on('change', function() {
            alert('hi');
            let renterId = $(this).val();
            let today = new Date().toISOString().split('T')[0];
            if (renterId) {
                $.ajax({
                    url: '/get-renter-info/' + renterId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {

                        if (data) {
                            console.log(data.currentDue);
                            // Assuming the response has 'rent_start_date' and 'advance_left' fields
                            $('input[name="rent_start_date"]').val(data.renter
                                .rent_start_date); // Set the rent start date
                            $('input[name="hidden_rent_start_date"]').val(data.renter
                                .rent_start_date); // Set hidden rent start date
                            $('input[name="rent_end_date"]').val(today);

                            $('input[name="advance_left"]').val(data.renter
                                .advance_left); // Set the advance left
                            $('input[name="hidden_advance_left"]').val(data.renter
                                .advance_left); // Set the advance left
                            $('input[name="current_due"]').val(data
                                .currentDue); // Set the advance left
                            $('input[name="hidden_current_due"]').val(data
                                .currentDue); // Set the advance left
                        }
                    }
                });
            } else {
                // Reset the fields if no renter is selected
                $('input[name="hidden_current_due"]').val('');
                $('input[name="hidden_advance_left"]').val('');
                $('input[name="rent_start_date"]').val('');
                $('input[name="hidden_rent_start_date"]').val('');
                $('input[name="rent_end_date"]').val('');
                $('input[name="current_due"]').val('');
                $('input[name="advance_left"]').val('');
            }
        });

        $('#renter_id').on('change', function() {

            let renterId = $(this).val();
            let today = new Date().toISOString().split('T')[0];
            if (renterId) {
                $.ajax({
                    url: '/get-renter-info/' + renterId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {

                        if (data) {
                            console.log(data.currentDue);
                            // Assuming the response has 'rent_start_date' and 'advance_left' fields
                            $('input[name="rent_start_date"]').val(data.renter
                                .rent_start_date); // Set the rent start date
                            $('input[name="hidden_rent_start_date"]').val(data.renter
                                .rent_start_date); // Set hidden rent start date
                            $('input[name="rent_end_date"]').val(today);

                            $('input[name="advance_left"]').val(data.renter
                                .advance_left); // Set the advance left
                            $('input[name="hidden_advance_left"]').val(data.renter
                                .advance_left); // Set the advance left
                            $('input[name="current_due"]').val(data
                                .currentDue); // Set the advance left
                            $('input[name="hidden_current_due"]').val(data
                                .currentDue); // Set the advance left
                        }
                    }
                });
            } else {
                // Reset the fields if no renter is selected
                $('input[name="hidden_current_due"]').val('');
                $('input[name="hidden_advance_left"]').val('');
                $('input[name="rent_start_date"]').val('');
                $('input[name="hidden_rent_start_date"]').val('');
                $('input[name="rent_end_date"]').val('');
                $('input[name="current_due"]').val('');
                $('input[name="advance_left"]').val('');
            }
        });


    });
</script>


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
