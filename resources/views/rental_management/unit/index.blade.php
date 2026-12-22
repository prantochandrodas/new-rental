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
                                ইউনিট লিস্ট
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
                        <form action="{{ route('unit_list') }}" method="POST">
                            @csrf
                            <div class="row pb-3">

                                <div class="col-lg-4 input-parent-div">
                                    <label class="input-label-div" for="property_id">সম্পত্তি</label>
                                    <select class="form-control input-div-height" name="property_id" id="property_id">
                                        <option value="">সম্পত্তি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('property_id', request('property_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-4 input-parent-div">
                                    <label class="input-label-div" for="floor_id"> ফ্লোর</label>
                                    <select class="form-control input-div-height" name="floor_id" id="floor_id">
                                        <option value="">ফ্লোর নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-4 input-parent-div">
                                    <label class="input-label-div" for="unit_status">ইউনিট বর্তমান স্ট্যাটাস </label>
                                    <select class="form-control input-div-height" name="unit_status" id="unit_status">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        <option value="1"
                                            {{ old('unit_status', request('unit_status')) == 1 ? 'selected' : '' }}>
                                            Available</option>
                                        <option value="2"
                                            {{ old('unit_status', request('unit_status')) == 2 ? 'selected' : '' }}>Rented
                                        </option>
                                    </select>
                                </div>
                                {{-- <div class="col-lg-2">
                                    <label for="start_date">শুরুর তারিখ</label>
                                    <input type="date" class="form-control" name="start_date" />
                                </div>
                                <div class="col-lg-2">
                                    <label for="end_date">শেষের তারিখ</label>
                                    <input type="date" class="form-control" name="end_date" />
                                </div> --}}

                                <div class="col-lg-2">
                                    <label for="action">অ্যাকশন</label> <br />
                                    <button class="btn btn-success btn-block">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="row">

                        </div>

                        <table class="table table-bordered table-striped">
                            <thead class="bg-info">
                                <tr>
                                    <th class="text-center">ক্র/নং</th>
                                    <th class="text-center">ইউনিট নাম</th>
                                    <th class="text-center">রেন্ট</th>
                                    <th class="text-center">সম্পত্তি</th>
                                    <th class="text-center">ফ্লোর</th>
                                    <th class="text-center">বাসিন্দা</th>
                                    <th class="text-center">বর্তমান স্ট্যাটাস</th>
                                    <th class="text-center">স্ট্যাটাস</th>
                                    <th class="text-center">অ্যাকশান</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $serial = ($unit_data->currentPage() - 1) * $unit_data->perPage();
                                @endphp
                                {{-- @dd($unit_data) --}}
                                @foreach ($unit_data as $item)
                                    <tr>
                                        <td class="text-center">{{ ++$serial }}</td>
                                        <td class="text-center">{{ $item->unit_name }}</td>
                                        <td class="text-center">{{ $item->rent_amount ?? '' }} Tk.</td>
                                        <td class="text-center">{{ $item->property->name ?? '' }}</td>
                                        <td class="text-center">{{ $item->floor->floor_name ?? '' }}</td>
                                        <td class="text-center">
                                            {{ $item->renter && $item->current_status !== 1 ? $item->renter->name : '-' }}
                                        </td>

                                        <td class="text-center">
                                            @if ($item->current_status == 1)
                                                <span
                                                    style="background-color: #28c76f; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Available</span>
                                            @elseif ($item->current_status == 2)
                                                <span
                                                    style="background-color: #ea5455; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Rented</span>
                                            @else
                                                <span
                                                    style="background-color: #106d59; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Under
                                                    Maintenance</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->status == 1)
                                                <span
                                                    style="background-color: #28c76f; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Active</span>
                                            @else
                                                <span
                                                    style="background-color: #ea5455; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Inactive</span>
                                            @endif
                                        </td>


                                        <td class="text-center">
                                            {{-- @if ($item->created_at->format('Y-m-d') == date('Y-m-d')) --}}
                                            <a data-toggle="modal" data-target=".view-modal-{{ $item->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('edit_unit', $item->id) }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1"><i
                                                    class="fa fa-edit"></i></a>

                                            @if ($item->status == 1)
                                                <a href="{{ route('unit_status', $item->id) }}" style="padding: 2px;"
                                                    class="delete btn btn-xs btn-danger  mr-1">
                                                    <i class="fa fa-arrow-down"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('unit_status', $item->id) }}" style="padding: 2px;"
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
                                {{ $unit_data->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- View modal start --}}
    @foreach ($unit_data as $item)
        <div class="modal fade view-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>ইউনিটের বিবরণ দেখুন</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">সম্পত্তি: </th>
                                    <td>{{ $item->property->name ?? '' }}
                                        ({{ $item->floor->floor_name ?? '' }})
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">ইউনিট নাম: </th>
                                    <td>{{ $item->unit_name }}</td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">সাইজ: </th>
                                    <td>
                                        {{ $item->size }} sqft
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%"> রেন্টের পরিমাণ: </th>
                                    <td>
                                        {{ $item->rent_amount }} Tk.
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">
                                        মিটার নং : </th>
                                    <td>
                                        {{ $item->meter->meter_number }}
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">
                                        প্রতি ইউনিটের হার: </th>
                                    <td>
                                        {{ $item->e_rate_per_unit }}
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">ভাড়াটে: </th>
                                    <td>
                                        {{ $item->renter->name ?? '' }}
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">গ্যাস বিল: </th>
                                    <td>
                                        {{ $item->gas_bill }} Tk.
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">পানি বিল: </th>
                                    <td>
                                        {{ $item->water_bill }} Tk.
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">আবর্জনা বিল: </th>
                                    <td>
                                        {{ $item->trash_bill }} Tk.
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">নিরাপত্তা বিল: </th>
                                    <td>
                                        {{ $item->security_bill }} Tk.
                                    </td>
                                </tr>
                            </table>

                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">নোট: </th>
                                    <td>
                                        {!! $item->note !!}</td>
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
@push('script_js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // When Property is selected
            $('#property_id').on('change', function() {
                let propertyId = $(this).val();
                let selectedFloorId =
                    "{{ old('floor_id', request('floor_id')) }}"; // Preselected value for floor
                if (propertyId) {
                    $.ajax({
                        url: '/get-floors-by-property/' + propertyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#floor_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.floors, function(key, value) {
                                let isSelected = selectedFloorId == value.id ?
                                    'selected' : '';
                                $('#floor_id').append('<option value="' + value.id +
                                    '" ' + isSelected + '>' + value.floor_name +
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

            // Trigger change event for preselected property
            if ($('#property_id').val()) {
                $('#property_id').trigger('change');
            }
        });
    </script>
@endpush
