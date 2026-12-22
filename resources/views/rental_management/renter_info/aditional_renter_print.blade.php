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
    <style>
        .renter-line {
            display: flex;
            align-items: center;
            width: 100%;
            margin: 5px 0px;
        }

        .renter-label {
            white-space: nowrap;
            margin-right: 10px;
        }

        .renter-value {
            flex: 1;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 5px;
        }
    </style>
    <style>
        @media print {
            @page {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
    </style>
    <div class="container" style="margin-top: 20px;">
        <!-- বাসিন্দাের সাধারণ তথ্য -->
        <div class="section mb-4">
            <div style=" margin-bottom: 10px;" class="no-print">
                <!-- Print Button with Icon -->
                <a href="{{ route('additional_renter_print', $renter->id) }}">
                    <button
                        style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; cursor: pointer; font-size: 16px;">
                        <i class="fas fa-print"></i> Print
                    </button>
                </a>

            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-end mb-3">
                    <img src="{{ asset($renter->renter_picture) }}" alt="renter_picture" class="border rounded"
                        style="height: 100px;">
                </div>
                <div class="text-center mb-4">
                    <h5 class="fw-bold">{{ $company_info->name }}</h5>
                    <h6 class="fw-semibold p-2 rounded">{{ $company_info->address }}</h6>
                </div>

                <div style="border: 1px solid black; border-radius: 12px; padding: 10px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-0">বাড়ী:</p>
                        <div style="flex: 1; border-bottom: 1px dashed #ccc; margin-left: 10px; padding-bottom: 2px;">
                            {{ $renter->property->name }}
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="mb-0">ফ্ল্যাট/তলা:</p>
                        <div style="flex: 1; border-bottom: 1px dashed #ccc; margin-left: 10px; padding-bottom: 2px;">
                            {{ $renter->floor->floor_name }}
                        </div>
                    </div>



                </div>


            </div>


            <div>
                <div class="renter-line">
                    <strong class="renter-label">নাম :</strong>
                    <span class="renter-value">{{ $renter->name ?? 'N/A' }}</span>
                </div>

                <div class="renter-line">
                    <strong class="renter-label">পিতা :</strong>
                    <span class="renter-value">{{ $renter->father_name ?? 'N/A' }}</span>
                </div>

                <div class="renter-line">
                    <strong class="renter-label">মাতা :</strong>
                    <span class="renter-value">{{ $renter->mother_name ?? 'N/A' }}</span>
                </div>
                <div style="display: flex;">
                    <div class="renter-line">
                        <strong class="renter-label">NID নম্বর :</strong>
                        <span class="renter-value">{{ $renter->nid_no ?? 'N/A' }}</span>
                    </div>

                    <div class="renter-line">
                        <strong class="renter-label">পেশা :</strong>
                        <span class="renter-value">{{ $renter->renter_occupation ?? 'N/A' }}</span>
                    </div>
                </div>


                <div class="renter-line">
                    <strong class="renter-label">কর্মস্থলের ঠিকানা :</strong>
                    <span class="renter-value">{{ $renter->renter_work_place ?? 'N/A' }}</span>
                </div>
                <div class="renter-line">
                    <strong class="renter-label">স্থায়ী ঠিকানা :</strong>
                    @php $firstAddress = $renter->RenterAddress->first(); @endphp
                    <span class="renter-value"> {{ $firstAddress->village ?? 'N/A' }},
                        {{ $firstAddress->ward ?? 'N/A' }},
                        {{ $firstAddress->union_or_city_corporation ?? 'N/A' }},
                        {{ $firstAddress->police_station ?? 'N/A' }},
                        {{ $firstAddress->post_office ?? 'N/A' }},
                        {{ $firstAddress->district ?? 'N/A' }}</span>
                </div>
                <div class="renter-line">
                    <strong class="renter-label">বর্তমান ঠিকানা :</strong>
                    <span class="renter-value">
                        {{ $renter->property->name }} ({{ $renter->floor->floor_name }},
                        {{ $renter->unit->unit_name }})</span>
                </div>

                <div style="display: flex;">
                    <div class="renter-line">
                        <strong class="renter-label">ফোন নম্বর:</strong>
                        <span class="renter-value">{{ $renter->phone ?? 'N/A' }}</span>
                    </div>

                    <div class="renter-line">
                        <strong class="renter-label">জরুরী ফোন নম্বর :</strong>
                        <span class="renter-value">{{ $renter->emergency_phone ?? 'N/A' }}</span>
                    </div>
                </div>


                <div class="renter-line">
                    <strong class="renter-label">ভাড়া শুরুর তারিখ :</strong>
                    <span class="renter-value">
                        {{ \Carbon\Carbon::parse($renter->rent_start_date)->format('d/m/Y') ?? 'N/A' }}</span>
                </div>

            </div>
            <div class="mt-4">
                <h6 class="fw-bold text-center mb-2">অগ্রিমে সংক্রান্ত তথ্য </h6>
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>ক্র/নং</th>
                            <th>প্রদত্ত অগ্রিম</th>
                            <th>বকেয়া অগ্রিম</th>
                            <th>পরিশোধের তারিখ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalPaid = 0;
                        @endphp
                        @foreach ($renter->details as $details)
                            @php
                                $totalPaid += $details->paid_advance_amount;
                                $due = $renter->advance - $totalPaid;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ number_format($details->paid_advance_amount, 0) }} টাকা</td>
                                <td>{{ number_format($due, 0) }} টাকা</td>
                                <td>{{ \Carbon\Carbon::parse($details->date)->format('d-m-Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="5" style="text-align: right; border: 1px solid #dee2e6; padding: 10px;">
                                মোট নির্ধারিত অগ্রিম: {{ number_format($renter->advance, 0) }} <br>
                                মোট পরিশোধ: {{ number_format($totalPaid, 0) }} টাকা <br>
                                মোট বকেয়া: {{ number_format($renter->advance - $totalPaid, 0) }} টাকা
                            </th>
                        </tr>
                    </tfoot>


                </table>

            </div>
            <div class="mt-4">
                <h6 class="fw-bold text-center mb-2">পরিবার/সঙ্গীর তথ্য বিবরণী</h6>
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>ক্র/নং</th>
                            <th>নাম</th>
                            <th>সম্পর্ক</th>
                            <th>জন্ম তারিখ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($renter->otherDetails as $details)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $details->name }}</td>
                                <td>{{ $details->relation }}</td>
                                <td>{{ $details->date_of_birth }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-5 gap-2 align-items-center">
                <p class="text-center"><span style="border-top: 1px solid #000; padding-top: 6px;"><strong>ভাড়াটিয়ার
                            স্বাক্ষর</strong></span></p>
                <p class="text-center"><span style="border-top: 1px solid #000; padding-top: 6px;"><strong>বাড়ীওয়ালার
                            স্বাক্ষর</strong></span></p>
            </div>
        </div>

    </div>











    <!-- /.modal -->
@endsection


@push('script_js')
    <script>
        // Wait for the DOM to fully load and render
        document.addEventListener("DOMContentLoaded", function() {
            // Add a slight delay to ensure the table and content are fully rendered
            setTimeout(() => {
                window.print();
            }, 1000); // Adjust the delay time if needed

            // Return to the previous page after printing
            window.onafterprint = function() {
                window.history.back();
            };
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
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
                                '<option value="">Select floor</option>');
                            $.each(data.floors, function(key, value) {
                                $('#floor_id').append('<option value="' + value.id +
                                    '">' + value.floor_name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#floor_id').empty().append('<option value="">Select floor</option>');
                    $('#unit_id').empty().append('<option value="">Select Unit</option>');
                }
            });

            // When Floor is selected
            $('#floor_id').on('change', function() {
                let floorId = $(this).val();
                let propertyId = $('#property_id').val();
                if (floorId) {
                    $.ajax({
                        url: '/get-units-by-floor/' + floorId + '/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#unit_id').empty().append(
                                '<option value="">Select Unit</option>');
                            $.each(data.units, function(key, value) {
                                $('#unit_id').append('<option value="' + value.id +
                                    '">' + value.unit_name + '</option>');
                            });
                        }
                    });
                } else {
                    $('#unit_id').empty().append('<option value="">Select Unit</option>');
                }
            });
        });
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
