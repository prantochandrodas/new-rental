@extends('layouts.app')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
        padding-left: 15px;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        background: transparent;
        color: white;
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

    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #f8d7da;">
                    <h5 class="modal-title text-center" id="errorModalLabel" style="font-weight: bold; color: #721c24;">
                        Error!
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #721c24;">
                    {{ session('modal_error_message') }}
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">

                        <button class="text-end  btn btn-success" data-toggle="modal" data-target="#exampleModal">+ যোগ
                            করুন</button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                অ্যাকাউন্ট ক্যাটাগরি লিস্ট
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
                        <form action="{{ route('account-category') }}" method="get">
                            <div class="row pb-3">
                                <div class="col-lg-6">
                                    <label for="search">সার্চ ফর</label>
                                    <input type="text" name="search" class="form-control">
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
                            <thead class="bg-info">
                                <tr>
                                    <th>ক্র/নং</th>
                                    <th>ক্যাটাগরির নাম</th>
                                    <th>ক্যাটাগরির টাইপ</th>
                                    <th>অ্যাকশান</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp

                                @foreach ($categories as $category)
                                    @php $category_type = json_decode($category->category_type) @endphp

                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $category->category_name }}</td>

                                        <td>
                                            @foreach ($category_type as $type)
                                                {{ $type }},
                                            @endforeach
                                        </td>
                                        <td>
                                            <a data-toggle="modal" data-target=".update-modal-{{ $category->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('category-delete', $category->id) }}"
                                                onclick="return confirm('Are you sure you want to delete?');"
                                                style="padding: 2px;" class="delete btn btn-xs btn-danger  mr-1">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{ $categories->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade create_modal" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-center">
                    <h5>অ্যাকাউন্ট ক্যাটাগরি যোগ করুন </h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('category-store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group row pt-3">
                            <label for="category_name" class="col-sm-3 col-form-label">ক্যাটাগরির নাম</label>
                            <label for="" class="col-sm-1 col-form-label">:</label>
                            <div class="col-sm-8">
                                <input name="category_name" type="text" class="form-control"
                                    placeholder="Type Category_name............">
                            </div>
                        </div>
                        <div class="form-group row pt-3">
                            <label for="category_type" class="col-sm-3 col-form-label">ক্যাটাগরির টাইপ </label>
                            <label for="" class="col-sm-1 col-form-label">:</label>
                            <div class="col-sm-8">
                                <select name="category_type[]" id=""
                                    class="form-control js-example-basic-multiple" multiple="multiple">
                                    <option value="">টাইপ যোগ করুন</option>
                                    <option value="Income">Income</option>
                                    <option value="Expense">Expense</option>
                                    <option value="Capital">Capital</option>
                                    <option value="Asset">Asset</option>
                                </select>
                            </div>
                        </div>
                        <!--<div class="form-group row pt-3">-->
                        <!--    <div class="col-sm-12 text-right">-->
                        <!--        <input class="form-check-input mt-2" type="checkbox" name="only_head_office"-->
                        <!--            id="yes" value="1" onclick="">-->
                        <!--        <label class="form-check-label ml-1" style="font-size: 18px" for="yes"><b>Only For Head Office</b></label>-->
                        <!--        <input type="hidden" name="only_head_office" value="0">-->
                        <!--    </div>-->
                        <!--</div>-->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ</button>
                        <button type="submit" class="btn btn-primary">সেভ</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @foreach ($categories as $category)
        @php
            $types = json_decode($category->category_type);
        @endphp

        <div class="modal fade update update-modal-{{ $category->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>আপডেট অ্যাকাউন্ট ক্যাটাগরি</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('category-update', $category->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group row pt-3">
                                <label for="category_name" class="col-sm-3 col-form-label input-div-height">ক্যাটাগরির
                                    নাম</label>
                                <label for="" class="col-sm-1 col-form-label">:</label>
                                <div class="col-sm-8">
                                    <input name="category_name" type="text" class="form-control"
                                        value="{{ $category->category_name }}"
                                        placeholder="Type Category_name............">
                                </div>
                            </div>
                            <div class="form-group row pt-3">
                                <label for="category_type" class="col-sm-3 col-form-label">ক্যাটাগরির টাইপ</label>
                                <label for="" class="col-sm-1 col-form-label">:</label>
                                <div class="col-sm-8">
                                    <select name="category_type[]" id=""
                                        class="form-control js-example-basic-multiple" multiple="multiple">
                                        <option value="Income" @if (in_array('Income', $types)) selected @endif>Income
                                        </option>
                                        <option value="Expense" @if (in_array('Expense', $types)) selected @endif>Expense
                                        </option>
                                        <option value="Capital" @if (in_array('Capital', $types)) selected @endif>Capital
                                        </option>
                                        <option value="Asset" @if (in_array('Asset', $types)) selected @endif>Asset
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <!--<div class="form-group row pt-3">-->
                            <!--    <div class="col-sm-12 text-right">-->
                            <!--        <input class="form-check-input mt-2" type="checkbox" name="only_head_office"-->
                            <!--            id="yes" value="1" onclick="updateValue()" @if ($category->only_head_office == 1)
    checked
    @endif>-->
                            <!--            <label class="form-check-label ml-1" style="font-size: 18px" for="yes"><b>Only For Head Office</b></label>-->
                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ</button>
                            <button type="submit" class="btn btn-primary">আপডেট</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endforeach
@endsection
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
<script>
    $(document).ready(function() {
        $('.create_modal').on('shown.bs.modal', function() {
            $('.js-example-basic-multiple').select2();
        });
        $('.update').on('shown.bs.modal', function() {
            $('.js-example-basic-multiple').select2();
        });
    });

    function updateValue() {
        let checkbox = document.getElementById('yes');
        checkbox.value = checkbox.checked ? 1 : 0;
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_error_message'))
                var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                errorModal.show();
            @endif
        });
    </script>
@endpush
