@extends('layouts.app')
@section('content')
    <!-- Modal HTML -->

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
                        <button class="text-end col-sm-2 btn btn-success" data-toggle="modal" data-target="#modal-add">
                            <i class="fa fa-plus" aria-hidden="true"></i> সম্পত্তি যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                সম্পত্তি তালিকা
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
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>ক্র/নং</th>
                                    <th>সম্পত্তির নাম</th>
                                    <th>টাইপ</th>
                                    <th>ছবি</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $serial = 0;
                                @endphp
                                @foreach ($property_data as $property)
                                    <tr>
                                        <td class="text-center">{{ ++$serial }}</td>
                                        <td class="text-center">{{ $property->name ?? '' }}</td>
                                        <td class="text-center">{{ $property->type ?? '' }}</td>
                                        <td class="text-center"><img
                                                src="{{ asset('/upload_images/property_image/' . $property->property_image) }}"
                                                height="80px" width="100px" /></td>
                                        <td class="text-center">
                                            @if ($property->status == 1)
                                                <span
                                                    style="background-color: #28c76f; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Active</span>
                                            @else
                                                <span
                                                    style="background-color: #ea5455; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-modal-{{ $property->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a data-toggle="modal" data-target=".update-modal-{{ $property->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            @if ($property->status == 1)
                                                <a href="{{ route('property_status', $property->id) }}"
                                                    style="padding: 2px;" class="delete btn btn-xs btn-danger  mr-1">
                                                    <i class="fa fa-arrow-down"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('property_status', $property->id) }}"
                                                    style="padding: 2px;" class="delete btn btn-xs btn-success  mr-1">
                                                    <i class="fa fa-arrow-up"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>


    <!-- Add Modal -->
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header form-btn-color">
                    <h4 class="modal-title">সম্পত্তি যোগ করুন</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save_property') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-12 input-parent-div mb-3">
                                <label for="type" class="input-label-div">সম্পত্তির
                                    ধরন<i class="text-danger">*</i></label>
                                <select name="type" id="type" class="form-control form-select input-div-height"
                                    required>
                                    <option value="" selected>সম্পত্তির ধরন নির্বাচন করুন</option>
                                    <option value="Apartment">Apartment</option>
                                    <option value="Commercial">Commercial</option>
                                    <option value="House">House</option>
                                    <option value="Industrial">Industrial</option>
                                    <option value="Land">Land</option>
                                    <option value="Office">Office</option>
                                    <option value="Residential">Residential</option>
                                </select>
                            </div>
                            <div class="col-lg-12 p-2">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">সম্পত্তির নাম
                                        <i class="text-danger">*</i></label>
                                    <input type="text" class="form-control input-div-height" name="name"
                                        placeholder="Property Name" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3 ">
                                    <div class="form-group input-parent-div">
                                        <label for="property_image" class="input-label-div">সম্পত্তির ছবি</label>
                                        <input type="file" name="property_image"
                                            class="form-control input-div-height" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">ফোন নম্বর<i
                                            class="text-danger">*</i></label>
                                    <input type="number" class="form-control input-div-height" name="phone"
                                        placeholder="Phone Number" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">ঠিকানা<i class="text-danger">*</i></label>
                                    <textarea type="text" cols="2" class="form-control input-div-height input-div-height" name="address"
                                        placeholder="Address..." required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">বর্ণনা</label>
                                    <textarea type="text" cols="3" class="form-control input-div-height" name="description"
                                        placeholder="Description..."></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn text-center ml-3 mb-3 form-btn-color"><i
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
    @foreach ($property_data as $property)
        {{-- @dd($property) --}}
        <div class="modal fade update update-modal-{{ $property->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>সম্পত্তি তথ্য আপডেট</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('update_property', $property->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-lg-12 input-parent-div mb-3">
                                    <label for="type" class="input-label-div">সম্পত্তি টাইপ<i
                                            class="text-danger">*</i></label>
                                    <select name="type" class="form-control form-select input-div-height" required>
                                        <option value="" {{ $property->type === '' ? 'selected' : '' }}>
                                            সম্পত্তির ধরন নির্বাচন করুন</option>
                                        <option value="Apartment" {{ $property->type === 'Apartment' ? 'selected' : '' }}>
                                            Apartment</option>
                                        <option value="Commercial"
                                            {{ $property->type === 'Commercial' ? 'selected' : '' }}>Commercial</option>
                                        <option value="House" {{ $property->type === 'House' ? 'selected' : '' }}>House
                                        </option>
                                        <option value="Industrial"
                                            {{ $property->type === 'Industrial' ? 'selected' : '' }}>Industrial</option>
                                        <option value="Land" {{ $property->type === 'Land' ? 'selected' : '' }}>Land
                                        </option>
                                        <option value="Office" {{ $property->type === 'Office' ? 'selected' : '' }}>Office
                                        </option>
                                        <option value="Residential"
                                            {{ $property->type === 'Residential' ? 'selected' : '' }}>Residential</option>
                                    </select>
                                </div>
                                <div class="col-lg-12 p-2">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">সম্পত্তির নাম<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control input-div-height" name="name"
                                            placeholder="সম্পত্তির নাম" value="{{ $property->name }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <div class="form-group input-parent-div">
                                            <label for="property_image" class="input-label-div">সম্পত্তি ইমেজ</label>
                                            <input type="file" name="property_image"
                                                class="form-control input-div-height" />
                                        </div>
                                        <img src="{{ asset('/upload_images/property_image/' . $property->property_image) }}"
                                            alt="property_image" style="height: 100px">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">ফোন নম্বর<i
                                                class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height" name="phone"
                                            value="{{ $property->phone }}" placeholder="ফোন নম্বর" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">ঠিকানা<i
                                                class="text-danger">*</i></label>
                                        <textarea type="text" cols="2" class="form-control input-div-height" name="address"
                                            placeholder="Address..." required>{{ $property->address }}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3 input-parent-div">
                                        <label class="form-label input-label-div">বর্ণনা</label>
                                        <textarea type="text" cols="3" class="form-control input-div-height" name="description"
                                            placeholder="Description...">{{ $property->description }}</textarea>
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

    <!-- View Modal -->
    @foreach ($property_data as $property)
        <div class="modal fade view-modal-{{ $property->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>সম্পত্তির বিবরণ দেখুন</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <table class="table table-sm">
                                <tr>
                                    <th width="1%"></th>
                                    @if ($property->property_image)
                                        <td class="text-center">
                                            <img src="{{ asset('upload_images/property_image/' . $property->property_image) }}"
                                                height="80px" width="100px" />
                                        </td>
                                    @else
                                        <td class="text-center">
                                            <img src="{{ asset('upload_images/asset/default_image.jpg') }}"
                                                alt="Property Image" style="height: 80px; width: 100px;">
                                        </td>
                                    @endif
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">সম্পত্তির নাম: </th>
                                    <td>{{ $property->name }}</td>

                                    <th width="20%">সম্পত্তির ধরন: </th>
                                    <td>{{ $property->type ?? '' }}</td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">ফোন: </th>
                                    <td>{{ $property->phone }}</td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">ঠিকানা: </th>
                                    <td>
                                        {{ $property->address }}
                                    </td>
                                </tr>
                            </table>
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">বর্ণনা: </th>
                                    <td>
                                        {!! $property->description !!}</td>
                                </tr>
                            </table>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endforeach
    <!-- /.modal -->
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
