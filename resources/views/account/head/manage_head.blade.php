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
                        <button class="text-end  btn btn-success" data-toggle="modal" data-target="#exampleModal">+যোগ
                            করুন</button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                অ্যাকাউন্ট মেইন হেড লিস্ট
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
                        <form action="{{ route('account-head') }}" method="get">
                            <div class="row pb-3">
                                <div class="col-lg-6">
                                    <label for="search"> সার্চ ফর</label>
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
                                    <th>অ্যাকাউন্ট মেইন হেড </th>
                                    <th>অ্যাকাউন্ট ক্যাটাগরি</th>
                                    <th>অ্যাকশান</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($head as $v_head)
                                    <tr>
                                        <td>@php
                                            $i =
                                                $head instanceof \Illuminate\Pagination\LengthAwarePaginator
                                                    ? $loop->iteration + $head->perPage() * ($head->currentPage() - 1)
                                                    : ++$i;
                                        @endphp {{ $i }}</td>
                                        <td>{{ $v_head->head_name }}</td>
                                        <td>{{ $v_head->category?->category_name }}</td>
                                        <td>
                                            <a data-toggle="modal" data-target=".update-modal-{{ $v_head->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('head-delete', $v_head->id) }}"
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
                                {{ $head->links() }}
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
                    <h5> অ্যাকাউন্ট মেইন হেড যোগ করুন</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('head-store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group row pt-3">
                            <label for="category" class="col-sm-3 col-form-label">ক্যাটাগরি</label>
                            <label for="" class="col-sm-1 col-form-label">:</label>
                            <div class="col-sm-8">
                                <select name="category" id="" class="form-control">
                                    <option value="">একটি ক্যাটাগরি নির্বাচন করুন</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row pt-3">
                            <label for="head_name" class="col-sm-3 col-form-label">হেডের নাম</label>
                            <label for="" class="col-sm-1 col-form-label">:</label>
                            <div class="col-sm-8">
                                <input name="head_name" type="text" class="form-control"
                                    placeholder="হেডের নাম টাইপ করুন............">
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
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($head as $c_head)
        <div class="modal fade update update-modal-{{ $c_head->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>আপডেট অ্যাকাউন্ট মেইন হেড</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('head-update', $c_head->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group row pt-3">
                                <label for="head_name" class="col-sm-3 col-form-label">হেড নাম</label>
                                <label for="" class="col-sm-1 col-form-label">:</label>
                                <div class="col-sm-8">
                                    <input name="head_name" type="text" class="form-control"
                                        value="{{ $c_head->head_name }}" placeholder="Type Head Name............">
                                </div>
                            </div>
                            <div class="form-group row pt-3">
                                <label for="category" class="col-sm-3 col-form-label">ক্যাটাগরি </label>
                                <label for="" class="col-sm-1 col-form-label">:</label>
                                <div class="col-sm-8">
                                    <select name="category" id="" class="form-control">
                                        @foreach ($categories as $t_category)
                                            <option value="{{ $t_category->id }}"
                                                @if ($t_category->id == $c_head->category_id) selected @endif>
                                                {{ $t_category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <!--<div class="form-group row pt-3">-->
                            <!--    <div class="col-sm-12 text-right">-->
                            <!--        <input class="form-check-input mt-2" type="checkbox" name="only_head_office"-->
                            <!--            id="yes" value="1" onclick="updateValue()" @if ($c_head->only_head_office == 1)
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
<script>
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
