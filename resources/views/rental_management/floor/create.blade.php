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
                                ফ্লোর লিস্ট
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
                        <form action="{{ route('save_floor') }}" method="post" enctype="multipart/form-data"> @csrf <div
                                class="modal-body">
                                <div class="row">
                                    <div class="col-lg-4 ">
                                        <div class="input-parent-div">
                                            <label for="property_id" class="input-label-div">
                                                সম্পত্তি<i class="text-danger">*</i>
                                            </label>
                                            <select name="property_id[]" id="property_id"
                                                class="form-control form-select input-div-height" required>
                                                <option value="">সম্পত্তি নির্বাচন করুন</option>
                                                @foreach ($properties as $item)
                                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">ফ্লোরেরে নাম<i
                                                    class="text-danger">*</i>
                                            </label>
                                            <input type="text" class="form-control input-div-height" name="floor_name[]"
                                                placeholder="Floor Name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mb-3 input-parent-div"> <label
                                                class="form-label input-label-div">বর্ণনা<i
                                                    class="text-danger ">*</i></label>
                                            <textarea type="text" cols="3" class="form-control input-div-height" name="description[]"
                                                placeholder="Description..." required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div id="wrapper"></div>
                                <div>
                                    <div style="display: flex; justify-content: space-between;">
                                        <div> <button type="button" class="btn btn-lg btn-primary mt-3"
                                                onclick="addField()">Add More</button> </div> <button type="submit"
                                            class="btn btn-success  text-center mb-3"><i class="fa fa-check"></i> সংরক্ষণ
                                            করুন</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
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
    <script>
        var i = 0;

        function addField() {
            i++;
            $("#wrapper").append(`
                <div class="row form-group" id="row-${i}">
                  <div class="col-lg-4 ">
                                        <div class="input-parent-div">
                                            <label for="property_id" class="input-label-div">
                                                সম্পত্তি<i class="text-danger">*</i>
                                            </label>
                                            <select name="property_id[]" id="property_id"
                                                class="form-control form-select input-div-height" required>
                                                <option value="">সম্পত্তি নির্বাচন করুন</option>
                                                @foreach ($properties as $item)
                                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 input-parent-div">
                                            <label class="form-label input-label-div">ফ্লোরেরে নাম<i
                                                    class="text-danger">*</i>
                                            </label>
                                            <input type="text" class="form-control input-div-height" name="floor_name[]"
                                                placeholder="Floor Name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mb-3 input-parent-div"> <label
                                                class="form-label input-label-div">বর্ণনা<i
                                                    class="text-danger ">*</i></label>
                                            <textarea type="text" cols="3" class="form-control input-div-height" name="description[]"
                                                placeholder="Description..." required></textarea>
                                        </div>
                                    </div>
                    <div class="col-md-1 mb-1">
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
@endpush
