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
                                বাসিন্দার লিস্ট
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
                        <form action="{{ route('multiple-sales') }}" method="POST">
                            @csrf
                            <div class="row p-3">

                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="party_type">ডিস্ট্রিবিউশন পার্টি
                                        টাইপ</label>
                                    <select class="form-control input-div-height" name="party_type" id="party_type">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        <option value="4"
                                            {{ old('party_type', request('party_type')) == 4 ? 'selected' : '' }}>
                                            Credit Sale shop
                                        </option>
                                        <option value="5"
                                            {{ old('party_type', request('party_type')) == 5 ? 'selected' : '' }}>
                                            Whole Sales
                                        </option>
                                        <option value="6"
                                            {{ old('party_type', request('party_type')) == 6 ? 'selected' : '' }}>
                                            Daily home delivery
                                        </option>
                                        {{-- @foreach ($party_types as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('party_type', request('party_type')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="date">তারিখ</label>
                                    <input type="date" class="form-control input-div-height" name="date"
                                        value="{{ old('date', request('date') ? request('date') : date('Y-m-d')) }}"
                                        id="date">
                                </div>


                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                            </div>
                        </form>

                        @if ($customer_data !== null)
                            <form id="form" method="POST" action="{{ route('save-multiple-sales') }}">
                                {{-- <form action="{{ route('save-multiple-sales') }}" id="form" method="POST"
                            enctype="multipart/form-data"> --}}


                                @csrf
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-info">
                                        <tr>
                                            <th># <input type="checkbox" name="all" id="all_customer"></th>
                                            <th>ক্রেতা</th>
                                            <th>দুধের পরিমাণ</th>
                                            <th>মোট মূল্য</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $totalPrice = 0;
                                        @endphp
                                        @foreach ($customer_data as $item)
                                            <tr>
                                                <td><input type="checkbox" name="checked_customer[]" class="form-control"
                                                        id="checked_customer" value="{{ $item->id }}"></td>
                                                <td>{{ $item->name }}</td>
                                                <td><input type="number" class="form-control"
                                                        value="{{ $item->daily_delivery_amount }}" name="leter_amount[]">
                                                </td>
                                                {{-- <td><input type="number" class="form-control" id="milk_price" readonly
                                                        value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}">
                                                </td> --}}
                                                @php
                                                    $totalPrice =
                                                        $item->daily_delivery_amount * $item->distributionParty?->price;
                                                @endphp
                                                <td><input type="number" readonly class="form-control" name="total_price[]"
                                                        value="{{ $totalPrice }}">
                                                </td>

                                                <input type="hidden"
                                                    value="{{ old('party_type', request('party_type')) }}"
                                                    name="party_type">
                                                <input type="hidden"
                                                    value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}"
                                                    name="milk_price">
                                                <input type="hidden"
                                                    value="{{ old('date', request('date') ? request('date') : date('Y-m-d')) }}"
                                                    name="date">
                                                <input type="hidden" value="{{ $item->id }}" name="name[]">
                                                <input type="hidden" value="{{ $item->distributionParty?->price }}"
                                                    name="milk_price" id="milk_price">
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <button type="submit" class="btn btn-success" id="submitBtn">সংরক্ষণ করুন</button>
                                <div id="warningMessage" style="display:none; color: red; margin-top: 10px;">Total liters
                                    exceed
                                    available stock!</div>
                            </form>
                        @endif
                        {{-- @dd($customer_data) --}}


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        const totalStock = {{ $total_stock }};

        function checkTotalLiters() {
            let totalLiters = 0;
            $("input[name='checked_customer[]']:checked").each(function() {
                let row = $(this).closest("tr");
                let liters = parseFloat(row.find("input[name='leter_amount[]']").val()) || 0;
                totalLiters += liters;
            });

            if (totalLiters > totalStock) {
                $('#submitBtn').prop('disabled', true);
                $('#warningMessage').show();
            } else {
                $('#submitBtn').prop('disabled', false);
                $('#warningMessage').hide();
            }
        }
        $(document).on("change", "input[name='checked_customer[]']", function() {
            checkTotalLiters(); // Recalculate after any checkbox is toggled
        });
        $(document).on("input", "input[name='leter_amount[]']", function() {
            checkTotalLiters();
        });

        $("#all_customer").change(function() {

            if (this.checked) {
                $("input[name='checked_customer[]']").prop("checked", true);
                checkTotalLiters();
            } else {
                $("input[name='checked_customer[]']").prop("checked", false);
                checkTotalLiters();
            }
        });

        $('#submitBtn').click(function(e) {
            e.preventDefault();

            let checkedData = [];
            $("input[name='checked_customer[]']:checked").each(function() {
                let row = $(this).closest("tr");
                let data = {

                    name: row.find("input[name='name[]']").val(),
                    leter_amount: row.find("input[name='leter_amount[]']").val(),
                    total_price: row.find("input[name='total_price[]']").val(),
                    party_type: row.find("input[name='party_type']").val(),
                    date: row.find("input[name='date']").val(),
                    milk_price: row.find("input[name='milk_price']").val(),
                };
                checkedData.push(data);
            });

            if (checkedData.length > 0) {
                $.ajax({
                    url: $('#form').attr('action'), // use form action for the AJAX call
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        data: checkedData
                    },
                    success: function(response) {
                        window.location.href =
                            "{{ route('milk_sales.index') }}?modal_message=" +
                            encodeURIComponent(response.message);
                    },
                    error: function(error) {
                        alert(error);
                        // Handle error response
                    }
                });
            } else {
                alert('Please select at least one customer.');
            }
        });
        $(document).on("input", "input[name='leter_amount[]']", function() {
            let row = $(this).closest("tr");
            let milkPrice = parseFloat(row.find("#milk_price").val()) || 0;
            let amount = parseFloat($(this).val()) || 0;
            let totalPrice = milkPrice * amount;

            row.find("input[name='total_price[]']").val(totalPrice.toFixed(2));
        });
        checkTotalLiters();
    });
</script>
{{-- <script>
    $(document).ready(function() {
        const totalStock = {{ $total_stock }};

        function checkTotalLiters() {
            let totalLiters = 0;
            $("input[name='leter_amount[]']").each(function() {
                totalLiters += parseFloat($(this).val()) || 0;
            });

            // Check if the total liters exceed the available stock
            if (totalLiters > totalStock) {
                $('#submitBtn').prop('disabled', true);
                $('#warningMessage').show(); // Show warning message
            } else {
                $('#submitBtn').prop('disabled', false);
                $('#warningMessage').hide(); // Hide warning message
            }
        }
        $(document).on("input", "input[name='leter_amount[]']", function() {
            checkTotalLiters(); // Check the total liters whenever input is changed
        });
        $("#all_customer").change(function() {
            checkTotalLiters();

        });
        $('#submitBtn').click(function(e) {
            e.preventDefault(); // Prevent default form submission

            let checkedData = [];
            $("input[name='checked_customer[]']:checked").each(function() {
                let row = $(this).closest("tr");
                let data = {
                    id: $(this).val(),
                    name: row.find("input[name='name[]']").val(),
                    leter_amount: row.find("input[name='leter_amount[]']").val(),
                    total_price: row.find("input[name='total_price[]']").val(),
                };
                checkedData.push(data);
            });

            if (checkedData.length > 0) {
                $.ajax({
                    url: $('#form').attr('action'), // use form action for the AJAX call
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        data: checkedData
                    },
                    success: function(response) {
                        console.log(response);
                        // Handle success response (e.g., show a success message)
                    },
                    error: function(error) {
                        console.log(error);
                        // Handle error response
                    }
                });
            } else {
                alert('Please select at least one customer.');
            }
        });

        checkTotalLiters();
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
