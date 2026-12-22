@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            বর্তমান বকেয়া রিপোর্ট
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        <form action="{{ route('bill-due-report') }}" method="Post">
                            @csrf
                            <div class="row pb-3">
                                <div class="col-lg-3 input-parent-div my-2">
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
                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="floor_id">ফ্লোর</label>
                                    <select class="form-control input-div-height" name="floor_id" id="filter_floor">
                                        <option value="">একটি নির্বাচন করুন</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="unit_id">ইউনিট</label>
                                    <select class="form-control input-div-height" name="unit_id" id="filter_unit">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div my-2">
                                    <label class="input-label-div" for="filter_renter_id">বাসিন্দা</label>
                                    <select class="form-control input-div-height" name="filter_renter_id"
                                        id="filter_renter">
                                        <option value="">একটি নির্বাচন করুন</option>
                                    </select>
                                </div>
                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button class="btn btn-success btn-block" onclick="viewLedger();">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                                <div class="col-lg-3  mb-3 d-flex align-items-end">
                                    <button
                                        class="mt-2  btn btn-warning "onClick="document.title = '{{ $company_name }}-বর্তমান বকেয়া রিপোর্ট'; printArea('printableArea');"
                                        style="margin-right:100px"><i class="fa fa-print" aria-hidden="true"></i>
                                        প্রিন্ট</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="wrapper">
    </div>
    <div id="printableArea">
        <div class="container" id="main-table">
            @if ($bill_data !== null)
                <div class="row text-center">
                    <div class="col-sm-12">
                        <h2 class="font-weight-bold text-primary">{{ $company_name }}</h2>
                        <h5 class="text-muted"><strong>বর্তমান বকেয়া রিপোর্ট</strong></h5>
                    </div>
                </div>
                <div class="row" style="margin-top: 20px">
                    <div class="col-sm-12">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">ক্র/নং</th>
                                    <th class="text-center">সম্পত্তি</th>
                                    <th class="text-center">ফ্লোর</th>
                                    <th class="text-center">ইউনিট</th>
                                    <th class="text-center">বাসিন্দা</th>
                                    <th class="text-center">বাসিন্দা স্ট্যাটাস</th>
                                    <th class="text-center">বকেয়া</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $serial = 0;
                                    $totalDueAmount = $bill_data->sum('total_due_amount');
                                @endphp

                                @foreach ($bill_data as $item)
                                    <tr>
                                        <td class="text-center">{{ ++$serial }}</td>
                                        <td class="text-center">{{ $item->property ? $item->property->name : '-' }}</td>
                                        <td class="text-center">{{ $item->floor ? $item->floor->floor_name : '-' }}</td>
                                        <td class="text-center">{{ $item->unit ? $item->unit->unit_name : '-' }}</td>
                                        <td class="text-center">{{ $item->renter ? $item->renter->name : '-' }}</td>
                                        <td class="text-center">
                                            @if ($item->renter && $item->renter->status == 1)
                                                <span class="text-success">Active</span>
                                            @else
                                                <span class="text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ number_format($item->total_due_amount, 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="6" class="text-right"><strong>মোট বকেয়া পরিমাণ:</strong></td>
                                    <td class="text-center"><strong>{{ number_format($totalDueAmount, 0) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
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
@push('script_js')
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
                let selectedRenterId = "{{ old('filter_renter_id', request('filter_renter_id')) }}";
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
<script>
    function printArea(divId) {
        var printContents = document.getElementById(divId).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;
    }
</script>
