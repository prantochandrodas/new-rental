@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                সেটিংস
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
                        <p style="font-size: 15px; margin:10px;">প্রোপাটি এবং বিল্ডিং বাসিন্দাদের তথ্য যোগ করুন</p>
                        <div class="container">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card" style="width: 22rem;">
                                        <div class="card-body" style="padding: 15px;">

                                            <div class="d-flex justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-building text-info mr-2" style="font-size:25px"></i>
                                                    <h5 class="card-title">সম্পত্তি</h5>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('property_list') }}"
                                                        style="cursor: pointer;  color:black"><i class="fas fa-eye mr-2"
                                                            style="font-size:15px"></i></a>
                                                    <h5 class="card-title">দেখুন</h5>
                                                </div>
                                            </div>
                                            <p style="font-weight: bold; font-size:45px;">
                                                {{ optional($properties)->count() ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card" style="width: 22rem;">
                                        <div class="card-body" style="padding: 15px;">

                                            <div class="d-flex justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-warehouse text-info mr-2" style="font-size:25px"></i>
                                                    <h5 class="card-title">ইউনিট</h5>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('unit_list') }}"
                                                        style="cursor: pointer;  color:black">
                                                        <i class="fas fa-eye mr-2" style="font-size:15px"></i>
                                                    </a>

                                                    <h5 class="card-title">দেখুন</h5>
                                                </div>
                                            </div>
                                            <p style="font-weight: bold; font-size:45px;">
                                                {{ optional($unit)->count() ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card" style="width: 22rem;">
                                        <div class="card-body" style="padding: 15px;">

                                            <div class="d-flex justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-th-list text-info mr-2" style="font-size:25px"></i>
                                                    <h5 class="card-title">বাসিন্দা</h5>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('renter_list') }}"
                                                        style="cursor: pointer;  color:black">
                                                        <i class="fas fa-eye mr-2" style="font-size:15px"></i>
                                                    </a>
                                                    <h5 class="card-title">দেখুন</h5>
                                                </div>
                                            </div>
                                            <p style="font-weight: bold; font-size:45px;">
                                                {{ optional($renter)->count() ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card" style="width: 22rem;">
                                        <div class="card-body" style="padding: 15px;">

                                            <div class="d-flex justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-layer-group text-info mr-2" style="font-size:25px"></i>
                                                    <h5 class="card-title">ফ্লোর</h5>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('floor_list') }}"
                                                        style="cursor: pointer;  color:black">
                                                        <i class="fas fa-eye mr-2" style="font-size:15px"></i>
                                                    </a>
                                                    <h5 class="card-title">দেখুন</h5>
                                                </div>
                                            </div>
                                            <p style="font-weight: bold; font-size:45px;">
                                                {{ optional($floor)->count() ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card" style="width: 22rem;">
                                        <div class="card-body" style="padding: 15px;">

                                            <div class="d-flex justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-tachometer-alt text-info mr-2"
                                                        style="font-size:25px"></i>
                                                    <h5 class="card-title">মিটার</h5>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('meter_list') }}"
                                                        style="cursor: pointer;  color:black">
                                                        <i class="fas fa-eye mr-2" style="font-size:15px"></i>
                                                    </a>
                                                    <h5 class="card-title">দেখুন</h5>
                                                </div>
                                            </div>
                                            <p style="font-weight: bold; font-size:45px;">
                                                {{ optional($meter)->count() ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card" style="width: 22rem;">
                                        <div class="card-body" style="padding: 15px;">

                                            <div class="d-flex justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-th-large  text-info mr-2" style="font-size:25px"></i>
                                                    <h5 class="card-title">সার্ভিস প্রোভাইডার</h5>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('supplier-list') }}"
                                                        style="cursor: pointer;  color:black">
                                                        <i class="fas fa-eye mr-2" style="font-size:15px"></i>
                                                    </a>
                                                    <h5 class="card-title">দেখুন</h5>
                                                </div>
                                            </div>
                                            <p style="font-weight: bold; font-size:45px;">
                                                {{ optional($supplire)->count() ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card" style="width: 22rem;">
                                        <div class="card-body" style="padding: 15px;">

                                            <div class="d-flex justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-th-large  text-info mr-2" style="font-size:25px"></i>
                                                    <h5 class="card-title">প্রতিষ্ঠান</h5>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('company-list') }}"
                                                        style="cursor: pointer;  color:black">
                                                        <i class="fas fa-eye mr-2" style="font-size:15px"></i>
                                                    </a>
                                                    <h5 class="card-title">দেখুন</h5>
                                                </div>
                                            </div>
                                            <p style="font-weight: bold; font-size:45px;">
                                                {{ optional($company_data)->count() ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
