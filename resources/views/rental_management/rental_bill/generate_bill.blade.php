@extends('layouts.app')
<style>
    .contain {
        max-width: 900px !important;
    }
</style>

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
                                ভাড়া বিল জেনারেট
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
                    <div class="card-body p-3">
                        <form action="{{ route('generate_rental_bill') }}" method="get">
                            <div class="row pb-3">
                                <div class="col-lg-4">
                                    <label for="property_id">সম্পত্তি<i class="text-danger">*</i></label>
                                    <select name="property_id" id="property_id" class="form-control form-select" required>
                                        <option value="">সম্পত্তি নির্বাচন করুন</option>
                                        <option value="all">সকল সম্পত্তি</option>
                                        @foreach ($properties as $item)
                                            <option {{ request('property_id') == $item->id ? 'selected' : '' }}
                                                value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-4">
                                    <label for="floor_id">ফ্লোর<i class="text-danger">*</i></label>
                                    <select name="floor_id" id="floor_id" class="form-control form-select">
                                        <option value="">ফ্লোর নির্বাচন করুন</option>
                                    </select>
                                </div>

                                <div class="col-lg-4">
                                    <label for="unit_id"> ইউনিট<i class="text-danger">*</i></label>
                                    <select name="unit_id" id="unit_id" class="form-control form-select">
                                        <option value="">ইউনিট নির্বাচন করুন</option>
                                    </select>
                                </div>

                                <div class="col-lg-3 p-3">
                                    <label for="month">মাস</label>
                                    <input type="month" class="form-control" name="month"
                                        value="{{ request('month') ? request('month') : date('Y-m') }}" />
                                </div>

                                <div class="col-lg-2 p-3">
                                    <label for="action">অ্যাকশান</label>
                                    <button type="submit" class="btn btn-success btn-block">
                                        সার্চ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (isset($renter) && count($renter) > 0)
        <div class="container mt-2">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card card-info card-outline">
                        <!-- /.card-body -->
                        <div class="card-body p-3">
                            <form id="rentalBillForm" enctype="multipart/form-data">
                                @csrf
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-info">
                                        <tr>
                                            <th>সম্পত্তি</th>
                                            <th>ফ্লোর</th>
                                            <th>ইউনিট</th>
                                            <th>বাসিন্দা</th>
                                            <th>মাস</th>
                                            <th>রেন্টের পরিমাণ</th>
                                            <th>বিলের তারিখ</th>

                                            <th>নোট</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @php $i = 0; @endphp
                                        @foreach ($renter as $item)
                                            @if (
                                                $item->bill &&
                                                    $item->bill->payment &&
                                                    optional($item->bill)->month == request('month') &&
                                                    $item->bill->payment->payment_status == 1)
                                                <tr style="background-color: #85da66;">
                                                    <td>{{ $item->property ? $item->property->name : '' }}</td>
                                                    <td>{{ $item->floor ? $item->floor->floor_name : '' }}</td>
                                                    <td>{{ $item->unit ? $item->unit->unit_name : '' }}</td>
                                                    <td>{{ $item->name ? $item->name : '' }}</td>
                                                    <td>{{ $month ? $month : '' }}</td>
                                                    <td> <input type="number" class="form-control"
                                                            value="{{ optional($item->bill)->rent_amount !== null ? optional($item->bill)->rent_amount : ($item->unit ? $item->unit->rent_amount : '') }}"
                                                            readonly>
                                                    </td>
                                                    <td><input type="date" class="form-control"
                                                            value="{{ optional($item->bill)->bill_date !== null ? optional($item->bill)->bill_date : now()->format('Y-m-d') }}"
                                                            readonly>
                                                    </td>

                                                    <td><input type="text" class="form-control"
                                                            value="{{ optional($item->bill)->note }}" readonly></td>

                                                </tr>
                                            @else
                                                <tr>
                                                    <td>{{ $item->property ? $item->property->name : '' }}</td>
                                                    <td>{{ $item->floor ? $item->floor->floor_name : '' }}</td>
                                                    <td>{{ $item->unit ? $item->unit->unit_name : '' }}</td>
                                                    <td>{{ $item->name ? $item->name : '' }}</td>
                                                    <td>{{ $month ? $month : '' }}</td>
                                                    <td> <input type="number" class="form-control" name="rent_amount[]"
                                                            value="{{ optional($item->bill)->rent_amount !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->rent_amount : ($item->unit ? $item->unit->rent_amount : '') }}">
                                                        <div class="invalid-feedback rent_amount_error"></div>
                                                    </td>
                                                    <td><input type="date" class="form-control" name="bill_date[]"
                                                            value="{{ optional($item->bill)->bill_date !== null && optional($item->bill)->month == request('month') ? optional($item->bill)->bill_date : now()->format('Y-m-d') }}">
                                                        <div class="invalid-feedback bill_date_error"></div>
                                                    </td>

                                                    <td>
                                                        <input type="text" class="form-control" name="note[]"
                                                            value="{{ optional($item->bill)->month == request('month') ? optional($item->bill)->note : '' }}">
                                                        <div class="invalid-feedback note_error"></div>
                                                    </td>
                                                    <input type="hidden" name="renter_id[]"
                                                        value="{{ $item->id }}">
                                                    <input type="hidden" name="unit_id[]" value="{{ $item->unit_id }}">
                                                    <input type="hidden" name="property_id[]"
                                                        value="{{ $item->property_id }}">
                                                    <input type="hidden" name="floor_id[]"
                                                        value="{{ $item->floor_id }}">
                                                    <input type="hidden" name="month[]" value="{{ $month }}">

                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                                <div id="errorMessages" class="text-danger"></div>
                                <button type="submit" class="btn btn-success">save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif






@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#rentalBillForm').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            // Clear previous validation feedback
            $('input').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            $.ajax({
                url: "{{ route('save_rental_bill') }}", // Your Laravel route
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {
                        window.location.href =
                            "{{ route('rental_bill_generate') }}?modal_message=" +
                            encodeURIComponent(response.message);

                    }
                },

                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Loop through validation errors
                        for (let field in errors) {
                            let matches = field.match(
                                /(\w+)\.(\d+)/); // Match "field_name.index"
                            if (matches) {
                                let fieldName = matches[1]; // Extract field name
                                let fieldIndex = matches[2]; // Extract index

                                // Find the corresponding field
                                let fieldSelector = `[name="${fieldName}[]"]`;
                                let inputElement = $(fieldSelector).eq(fieldIndex);
                                let errorElement = inputElement.closest('td').find(
                                    `.${fieldName}_error`);

                                // Show the validation error
                                inputElement.addClass('is-invalid');
                                errorElement.text(errors[field][0]);

                                // Listen for changes to remove the error when corrected
                                inputElement.on('input', function() {
                                    $(this).removeClass('is-invalid');
                                    errorElement.text('');
                                });
                            }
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
    $(document).ready(function() {

        // Function to get query parameter from URL
        function getQueryParam(name) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(name);
        }

        // Check if 'property_id' exists in the URL
        let propertyId = getQueryParam('property_id');
        let floorId = getQueryParam('floor_id');
        let unitId = getQueryParam('unit_id');

        if (propertyId) {
            // Trigger the Ajax request if property_id exists in the URL
            $.ajax({
                url: '/get-floors-by-property/' + propertyId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
                    $.each(data.floors, function(key, value) {
                        $('#floor_id').append('<option value="' + value.id + '">' + value
                            .floor_name + '</option>');
                    });


                    if (floorId) {
                        $('#floor_id').val(floorId); // Select the floor if it matches
                    }


                },
                error: function(xhr, status, error) {
                    console.error("Error:", error); // Log error if request fails
                }
            });
        } else {
            // If property_id is not in the URL, reset the dropdowns
            $('#floor_id').empty().append('<option value="">ফ্লোর নির্বাচন করুন</option>');
            $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        }

        if (floorId) {
            $.ajax({
                url: '/get-units-floor-wise/' + floorId + '/' + propertyId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#unit_id').empty().append(
                        '<option value="">ইউনিট নির্বাচন করুন</option>');
                    $.each(data.units, function(key, value) {
                        $('#unit_id').append('<option value="' + value.id +
                            '">' + value.unit_name + '</option>');
                    });
                    if (unitId) {
                        $('#unit_id').val(unitId);
                    }

                }
            });
        } else {
            $('#unit_id').empty().append('<option value="">ইউনিট নির্বাচন করুন</option>');
        }

        // Trigger change event if property_id is found in the URL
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



        $('#floor_id').on('change', function() {
            let floorId = $(this).val();
            let propertyId = $('#property_id').val();
            if (floorId) {
                $.ajax({
                    url: '/get-units-floor-wise/' + floorId + '/' + propertyId,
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
    function calculateAmount() {
        let lastReading = parseFloat(document.getElementById('last_reading').value) || 0;
        let currentReading = parseFloat(document.getElementById('current_reading').value) || 0;
        let ratePerUnit = parseFloat(document.getElementById('e_rate_per_unit').value) || 0;

        let usageAmount = currentReading - lastReading;

        if (usageAmount < 0) {
            usageAmount = 0;
        }

        document.getElementById('usage_amount').value = usageAmount.toFixed(2);

        let totalAmount = usageAmount * ratePerUnit;

        document.getElementById('total_amount').value = totalAmount.toFixed(2);
    }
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
@endpush
