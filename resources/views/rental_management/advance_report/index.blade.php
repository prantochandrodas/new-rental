@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                এডভান্স রিপোর্ট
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
                        <form action="{{ route('advance-report') }}" method="POST">
                            @csrf
                            <div class="row pb-3">

                                <div class="col-lg-4 input-parent-div my-2">
                                    <label class="input-label-div" for="property_id">সম্পত্তি</label>
                                    <select class="form-control input-div-height" name="property_id" id="filter_property">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('property_id', request('property_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4 input-parent-div my-2">
                                    <label class="input-label-div" for="floor_id">ফ্লোর</label>
                                    <select class="form-control input-div-height" name="floor_id" id="filter_floor">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-4 input-parent-div my-2">
                                    <label class="input-label-div" for="unit_id">ইউনিট</label>
                                    <select class="form-control input-div-height" name="unit_id" id="filter_unit">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>

                                <div class="col-lg-4 input-parent-div my-2">
                                    <label class="input-label-div" for="filter_renter_id">বাসিন্দা</label>
                                    <select class="form-control input-div-height" name="filter_renter_id"
                                        id="filter_renter">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>



                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                                <div class="col-lg-2 mb-3 d-flex align-items-end">
                                    <a href="{{ url('advance-report-print?property_id=' . request()->get('property_id') . '&unit_id=' . request()->get('unit_id') . '&floor_id=' . request()->get('floor_id') . '&renter_id=' . request()->get('renter_id')) }}"
                                        target="_blank" class="btn btn-warning float-end ">
                                        <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                    </a>
                                </div>
                                {{-- <div class="col-lg-2 mb-3 d-flex align-items-end">
                                    <a href="{{ url('rental-print?property_id=' . request()->get('property_id') . '&unit_id=' . request()->get('unit_id') . '&floor_id=' . request()->get('floor_id') . '&renter_id=' . request()->get('renter_id') . '&type=' . request()->get('type') . '&status=' . request()->get('status') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                        target="_blank" class="btn btn-warning float-end ">
                                        <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                    </a>
                                </div> --}}
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="wrapper">

    </div>
    {{-- <div class="row">
        <div class="col-md-12 text-right">
            @php $date = date('d/m/Y'); @endphp
            <button
                class="mt-2 col-sm-1 btn btn-warning "onClick="document.title = '{{ $company_name }}-বর্তমান বকেয়া রিপোর্ট'; printArea('printableArea');"
                style="margin-right:100px"><i class="fa fa-print" aria-hidden="true"></i> Print</button>
        </div>
    </div> --}}
    <div id="printableArea">
        <div class="container" id="main-table">
            <div class="row text-center">
                <div class="col-sm-12">
                    <h2 class="font-weight-bold text-primary">{{ $company_name }}</h2>
                    <h5 class="text-muted"><strong>এডভান্স রিপোর্ট</strong></h5>
                    {{-- <h6 class="text-muted">{{ $date }}</h6> --}}
                </div>
            </div>
            <div class="row" style="margin-top: 20px">
                <div class="col-sm-12">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">ক্র/নং</th>
                                {{-- <th class="text-center">বিল নম্বর</th> --}}
                                <th class="text-center">সম্পত্তি</th>
                                <th class="text-center">ফ্লোর</th>
                                <th class="text-center">ইউনিট</th>
                                <th class="text-center">বাসিন্দা</th>
                                <th class="text-center">বাসিন্দা স্ট্যাটাস</th>
                                <th class="text-center">অগ্রিমের পরিমাণ</th>
                                <th class="text-center"> অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $serial = ($renter_data->currentPage() - 1) * $renter_data->perPage();
                                $totalDueAmount = $renter_data->sum('advance_left');
                            @endphp
                            @foreach ($renter_data as $item)
                                <tr>
                                    <td class="text-center">{{ ++$serial }}</td>
                                    {{-- <td class="text-center">{{ $item->invoice_no ? $item->invoice_no : '-' }}</td> --}}
                                    <td class="text-center">{{ $item->property ? $item->property->name : '-' }}</td>
                                    <td class="text-center">{{ $item->floor ? $item->floor->floor_name : '-' }}</td>
                                    <td class="text-center">{{ $item->unit ? $item->unit->unit_name : '-' }}</td>
                                    <td class="text-center">{{ $item->name ? $item->name : '-' }}</td>
                                    <td class="text-center">
                                        @if ($item->status && $item->status == 1)
                                            <span class="text-success">Active</span>
                                        @else
                                            <span class="text-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ number_format($item->advance_left, 0) }}</td>
                                    <td><button data-id="{{ $item->id }}"
                                            class="edit btn btn-sm btn-success me-2 rounded" style="padding:8px;">অগ্রিম
                                            ফেরত</button></td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="6" class="text-right"><strong>মোট:</strong></td>
                                <td class="text-center"><strong>{{ number_format($totalDueAmount, 0) }}</strong></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="6" class="text-right"><strong>সর্বমোট:</strong></td>
                                <td class="text-center"><strong>{{ number_format($total, 0) }}</strong></td>
                                <td></td>
                            </tr>
                        </tbody>

                    </table>
                    <div class="row pt-3">
                        <div class="col-lg-12">
                            {{ $renter_data->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="customerEditModal" tabindex="-1" aria-labelledby="customerEditModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow">

            </div>
        </div>
    </div>

    {{-- <div class="modal fade" id="customerEditModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow">

            </div>
        </div>
    </div> --}}
@endsection


@push('script_js')
    <script>
        function viewLedger() {
            $('#main-table').hide();
            $('.btn-warning').hide();
            var fund_id = document.getElementById('fund_id').value;
            var start_date = document.getElementById('start_date').value;
            var end_date = document.getElementById('end_date').value;
            var url = "{{ route('ledger-list') }}"

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    start_date,
                    end_date,
                    fund_id
                },
                success: function(data) {
                    $('#wrapper').html(data);
                }
            });
        }
    </script>

    <script>
        function printArea(divId) {
            var printContents = document.getElementById(divId).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>

    <script>
        $(document).ready(function() {
            // $(document).on('click', '.edit', function() {
            //     var dataId = $(this).data('id');
            //     $.ajax({
            //         url: '/advance-return/' + dataId,
            //         type: 'GET',
            //         success: function(response) {
            //             $('#modalShow').html(response);
            //             $('#customerEditModal').modal('show');

            //         }
            //     })
            // });
            $(document).on('click', '.edit', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/advance-return/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        var modal = new bootstrap.Modal($('#customerEditModal'));
                        modal.show();
                    }
                });
            });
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
@endpush
