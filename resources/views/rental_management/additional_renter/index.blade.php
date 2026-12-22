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
                                ভাড়াটিয়া সংযোজন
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
                        <form action="{{ route('renter_list') }}" method="POST">
                            @csrf
                            <div class="row pb-3">

                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="filter_property_id">সম্পত্তি</label>
                                    <select class="form-control input-div-height" name="filter_property_id"
                                        id="filter_property">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('filter_property_id', request('filter_property_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="filter_floor">ফ্লোর</label>
                                    <select class="form-control input-div-height" name="filter_floor" id="filter_floor">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="filter_unit">ইউনিট</label>
                                    <select class="form-control input-div-height" name="filter_unit" id="filter_unit">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>

                                <div class="col-lg-3 input-parent-div">
                                    <label class="input-label-div" for="filter_renter_id">বাসিন্দা</label>
                                    <select class="form-control input-div-height" name="filter_renter_id"
                                        id="filter_renter">
                                        <option value="">একটি নির্বাচন করুন</option>

                                    </select>
                                </div>
                                {{-- <div class="col-lg-3">
                                    <label for="type"> বিল টাইপ</label>
                                    <select class="form-control" name="type">
                                        <option value="">বিল টাইপ নির্বাচন করুন</option>
                                        <option value="Monthly Rent">Monthly Rent</option>
                                        <option value="Electricity Bill">Electricity Bill</option>
                                    </select>
                                </div> --}}
                                <div class="col-lg-3 input-parent-div mt-3">
                                    <label for="renter_status" class="input-label-div">স্ট্যাটাস</label>
                                    <select class="form-control input-div-height" name="renter_status" id="filter_property">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        <option value="1"
                                            {{ old('renter_status', request('renter_status')) == '1' ? 'selected' : '' }}>
                                            Active</option>
                                        <option value="0"
                                            {{ old('renter_status', request('renter_status')) == '0' ? 'selected' : '' }}>
                                            Inactive</option>

                                    </select>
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
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>ক্র/নং</th>
                                    <th>বাসিন্দার নাম</th>
                                    <th>সম্পত্তি</th>
                                    <th>ফ্লোর</th>
                                    <th>ইউনিট</th>
                                    <th>রেন্ট</th>
                                    <th>মোট অগ্রিম</th>
                                    <th>অগ্রিম পরিশোধ </th>
                                    <th>অগ্রিম বকেয়া</th>
                                    <th>ভাড়া শুরুর তারিখ</th>
                                    <th>সংযোজন তারিখ</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশান</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $serial = ($renter_data->currentPage() - 1) * $renter_data->perPage();
                                    $totalPaidAdvance = 0;
                                    $dueAmount = 0;
                                @endphp
                                @foreach ($renter_data as $renter)
                                    @php
                                        $totalPaidAdvance = $renter->details->sum('paid_advance_amount');
                                        $dueAmount = $renter->advance - $totalPaidAdvance;
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ ++$serial }}</td>
                                        <td class="text-center">{{ $renter->name ?? '' }}</td>
                                        <td class="text-center">{{ $renter->property->name ?? '' }}</td>
                                        <td class="text-center">{{ $renter->floor->floor_name ?? '' }}</td>
                                        <td class="text-center">{{ $renter->unit->unit_name ?? '' }}</td>
                                        <td class="text-center">{{ $renter->unit->rent_amount ?? '' }} Tk.</td>
                                        <td class="text-center">{{ $renter->advance ?? '' }} Tk.</td>
                                        <td class="text-center">{{ $totalPaidAdvance ?? '' }} Tk.</td>
                                        <td class="text-center">{{ $dueAmount ?? '' }} Tk.</td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($renter->rent_start_date)->format('d/m/Y') }}
                                        </td>
                                        <td class="text-center">{{ $renter->created_at->format('d/m/Y') }}</td>

                                        <td class="text-center">
                                            @if ($renter->status == 1)
                                                <span
                                                    style="background-color: #28c76f; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Active</span>
                                            @else
                                                <span
                                                    style="background-color: #ea5455; border-radius: 3px; padding: 3px; color: white; font-weight: bold;">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-modal-{{ $renter->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('additional_edit_renter', $renter->id) }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            @if ($renter->status == 1)
                                                <a href="{{ route('additional_renter_status', $renter->id) }}"
                                                    style="padding: 2px;" class="delete btn btn-xs btn-danger  mr-1">
                                                    <i class="fa fa-arrow-down"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('additional_renter_status', $renter->id) }}"
                                                    style="padding: 2px;" class="delete btn btn-xs btn-success  mr-1">
                                                    <i class="fa fa-arrow-up"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('additional_renter_print', $renter->id) }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{ $renter_data->links() }}
                            </div>
                        </div>
                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>


    <!-- Add Modal -->
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">বাসিন্দা যোগ করুন</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save_renter') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-lg-4">
                                <label for="property_id">সম্পত্তি<i class="text-danger">*</i></label>
                                <select name="property_id" id="property_id" class="form-control form-select" required>
                                    <option value="">সম্পত্তি যোগ করুন</option>
                                    @foreach ($properties as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-4">
                                <label for="floor_id">ফ্লোর<i class="text-danger">*</i></label>
                                <select name="floor_id" id="floor_id" class="form-control form-select" required>
                                    <option value=""> ফ্লোর নির্বাচন করুন</option>
                                </select>
                            </div>

                            <div class="col-lg-4">
                                <label for="unit_id">ইউনিট<i class="text-danger">*</i></label>
                                <select name="unit_id" id="unit_id" class="form-control form-select" required>
                                    <option value="">ইউনিট যোগ করুন</option>
                                </select>
                            </div>

                            <div class="col-lg-6 p-2">
                                <div class="mb-3">
                                    <label class="form-label">বাসিন্দাের বাবার নাম<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" name="father_name"
                                        placeholder="বাসিন্দাের বাবার নাম" required>
                                </div>
                            </div>
                            <div class="col-lg-6 p-2">
                                <div class="mb-3">
                                    <label class="form-label">বাসিন্দাের মায়ের নাম<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" name="mother_name"
                                        placeholder="বাসিন্দাের মায়ের নাম" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">বাসিন্দাের নাম<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" name="name"
                                        placeholder="বাসিন্দাের নাম" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">বাসিন্দাের ব্যবসার বিভাগ<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" name="business_category"
                                        placeholder="বাসিন্দাের ব্যবসার বিভাগ" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">বাসিন্দাের ব্যবসার ঠিকানা<i
                                            class="text-danger">*</i></label>
                                    <textarea class="form-control" rows="2" name="business_address" placeholder="বাসিন্দাের ব্যবসার ঠিকানা"
                                        required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">বর্তমান ঠিকানা<i class="text-danger">*</i></label>
                                    <textarea class="form-control" rows="2" name="present_address" placeholder="বর্তমান ঠিকানা" required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">স্থায়ী ঠিকানা<i class="text-danger">*</i></label>
                                    <textarea class="form-control" rows="2" name="permanent_address" placeholder="স্থায়ী ঠিকানা" required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">ফোন নম্বর<i class="text-danger">*</i></label>
                                    <input type="number" class="form-control" name="phone" placeholder="ফোন নম্বর"
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">ইমেইল<i class="text-danger">*</i></label>
                                    <input type="email" class="form-control" name="email" placeholder="ইমেইল"
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="agreement_document">চুক্তির নথি<i class="text-danger">*</i></label>
                                        <input type="file" name="agreement_document" class="form-control" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">চুক্তি সমাপ্তির বিজ্ঞপ্তি<i
                                            class="text-danger">*</i></label>
                                    <textarea rows="2" class="form-control" name="agreement_end_notice" placeholder="চুক্তি সমাপ্তির বিজ্ঞপ্তি"
                                        required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">ভাড়া শুরু করার তারিখ<i class="text-danger">*</i></label>
                                    <input type="date" class="form-control" name="rent_start_date" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">ভাড়া শেষ তারিখ<i class="text-danger">*</i></label>
                                    <input type="date" class="form-control" name="rent_end_date" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">চুক্তির সময়কাল<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" name="agreement_period" required
                                        placeholder="চুক্তির সময়কাল">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">অগ্রিম<i class="text-danger">*</i></label>
                                    <input type="number" class="form-control" name="advance" placeholder="অগ্রিম"
                                        required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="nid">NID কপি<i class="text-danger">*</i></label>
                                        <input type="file" name="nid" class="form-control" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="trade_license">ট্রেড লাইসেন্স<i class="text-danger">*</i></label>
                                        <input type="file" name="trade_license" class="form-control" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">শুরুর মাস<i class="text-danger">*</i></label>
                                    <input type="month" class="form-control" name="starting_month"
                                        placeholder="শুরুর মাস" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">ভাড়া সময়কাল<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" name="rent_duration"
                                        placeholder="মাসের দিন ১ থেকে ৩০ এর মধ্যে" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success  text-center col-md-12 mb-3"><i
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
    @foreach ($renter_data as $renter)
        {{-- @dd($renter) --}}
        <div class="modal fade update update-modal-{{ $renter->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>আপডেট বাসিন্দা</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('update_renter', $renter->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-lg-4">
                                    <label for="property_id">সম্পত্তি<i class="text-danger">*</i></label>
                                    <select name="property_id" id="property_id_{{ $renter->id }}"
                                        class="form-control form-select" required>
                                        <option value="">সম্পত্তি নির্বাচন করুন</option>
                                        @foreach ($properties as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($item->id == $renter->property_id) selected @endif>{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label for="floor_id">ফ্লোর<i class="text-danger">*</i></label>
                                    <select name="floor_id" id="floor_id_{{ $renter->id }}"
                                        class="form-control form-select" required>
                                        <option value="">ফ্লোর নির্বাচন করুন</option>
                                        @foreach ($floors as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($item->id == $renter->floor_id) selected @endif>{{ $item->floor_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label for="unit_id">ইউনিট<i class="text-danger">*</i></label>
                                    <select name="unit_id" id="unit_id_{{ $renter->id }}"
                                        class="form-control form-select" required>
                                        <option value="">ফ্লোর নির্বাচন করুন</option>
                                        @foreach ($units as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($item->id == $renter->unit_id) selected @endif>{{ $item->unit_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-6 p-2">
                                    <div class="mb-3">
                                        <label class="form-label">বাসিন্দাের বাবার নাম<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="father_name"
                                            placeholder="বাসিন্দাের বাবার নাম" required
                                            value="{{ $renter->father_name }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 p-2">
                                    <div class="mb-3">
                                        <label class="form-label">বাসিন্দাের মায়ের নাম<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="mother_name"
                                            value="{{ $renter->mother_name }}" placeholder="বাসিন্দাের মায়ের নাম"
                                            required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">বাসিন্দাের নাম<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="name"
                                            placeholder="বাসিন্দাের নাম" value="{{ $renter->name }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">বাসিন্দাের ব্যবসার বিভাগ<i
                                                class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="business_category"
                                            placeholder="বাসিন্দাের ব্যবসার বিভাগ" required
                                            value="{{ $renter->business_category }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">বাসিন্দাের ব্যবসার ঠিকানা<i
                                                class="text-danger">*</i></label>
                                        <textarea class="form-control" rows="2" name="business_address" placeholder="Renter Address" required>{{ $renter->business_address }}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">বর্তমান ঠিকানা<i class="text-danger">*</i></label>
                                        <textarea class="form-control" rows="2" name="present_address" placeholder="বর্তমান ঠিকানা" required>{{ $renter->present_address }}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">স্থায়ী ঠিকানা<i class="text-danger">*</i></label>
                                        <textarea class="form-control" rows="2" name="permanent_address" placeholder="স্থায়ী ঠিকানা" required>{{ $renter->permanent_address }}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">ফোন নম্বর<i class="text-danger">*</i></label>
                                        <input type="number" class="form-control" name="phone"
                                            placeholder="ফোন নম্বর" value="{{ $renter->phone }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">ইমেইল<i class="text-danger">*</i></label>
                                        <input type="email" class="form-control" name="email" placeholder="ইমেইল"
                                            value="{{ $renter->email }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="agreement_document">চুক্তির নথি</label>
                                            <input type="file" name="agreement_document" class="form-control" />
                                        </div>
                                        <img src="{{ asset('/upload_images/agreement_document/' . $renter->agreement_document) }}"
                                            alt="agreement_document" style="height: 100px">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">চুক্তি সমাপ্তির বিজ্ঞপ্তি<i
                                                class="text-danger">*</i></label>
                                        <textarea rows="2" class="form-control" name="agreement_end_notice" placeholder="চুক্তি সমাপ্তির বিজ্ঞপ্তি"
                                            required>{{ $renter->agreement_end_notice }}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">ভাড়া শুরু করার তারিখ<i
                                                class="text-danger">*</i></label>
                                        <input type="date" class="form-control" name="rent_start_date" required
                                            value="{{ $renter->rent_start_date }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">ভাড়া শেষ তারিখ<i class="text-danger">*</i></label>
                                        <input type="date" class="form-control" name="rent_end_date" required
                                            value="{{ $renter->rent_end_date }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">চুক্তির সময়কাল<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="agreement_period" required
                                            placeholder="চুক্তির সময়কাল" value="{{ $renter->agreement_period }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">অগ্রিম<i class="text-danger">*</i></label>
                                        <input type="number" class="form-control" name="advance" placeholder="অগ্রিম"
                                            value="{{ $renter->advance }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="nid">NID কপি<i class="text-danger">*</i></label>
                                            <input type="file" name="nid" class="form-control" />
                                        </div>
                                        <img src="{{ asset('/upload_images/nid_copy/' . $renter->nid) }}" alt="nid"
                                            style="height: 100px">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="trade_license">ট্রেড লাইসেন্স<i class="text-danger">*</i></label>
                                            <input type="file" name="trade_license" class="form-control" />
                                        </div>
                                        <img src="{{ asset('/upload_images/trade_license/' . $renter->trade_license) }}"
                                            alt="trade_license" style="height: 100px">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">শুরুর মাস<i class="text-danger">*</i></label>
                                        <input type="month" class="form-control" name="starting_month"
                                            value="{{ $renter->starting_month }}" placeholder="শুরুর মাস" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">ভাড়ার সময়কাল<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="rent_duration"
                                            value="{{ $renter->rent_duration }}"
                                            placeholder="মাসের দিন ১ থেকে ৩0 এর মধ্যে" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success  text-center col-md-12 mb-3"><i
                                class="fa fa-check"></i>
                            আপডেট</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
    <!-- /.modal -->
    <style>
        .renter-line {
            display: flex;
            align-items: center;
            width: 100%;
            margin: 5px 0px;
        }

        .renter-label {
            white-space: nowrap;
            margin-right: 10px;
        }

        .renter-value {
            flex: 1;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 5px;
        }
    </style>
    @foreach ($renter_data as $renter)
        <div class="modal fade view-modal-{{ $renter->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header bg-info text-white">
                        <!-- <h5 class="modal-title w-100 text-center">বাসিন্দা/ভাড়াটিয়া তথ্য</h5> -->
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body">
                        <div class="container">
                            <!-- বাসিন্দাের সাধারণ তথ্য -->
                            <div class="section mb-4">
                                <div style=" margin-bottom: 10px;">
                                    <!-- Print Button with Icon -->
                                    <a href="{{ route('additional_renter_print', $renter->id) }}">
                                        <button
                                            style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; cursor: pointer; font-size: 16px;">
                                            <i class="fas fa-print"></i> Print
                                        </button>
                                    </a>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-end mb-3">
                                        <img src="{{ asset($renter->renter_picture) }}" alt="renter_picture"
                                            class="border rounded" style="height: 100px;">
                                    </div>
                                    <div class="text-center mb-4">
                                        <h5 class="fw-bold">{{ $renter->property->name }}</h5>
                                        <h6 class="fw-semibold p-2 rounded">{{ $renter->present_address }}</h6>
                                    </div>

                                    <div style="border: 1px solid black; border-radius: 12px; padding: 10px;">

                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <p class="mb-0">ফ্ল্যাট/তলা:</p>
                                            <div
                                                style="flex: 1; border-bottom: 1px dashed #ccc; margin-left: 10px; padding-bottom: 2px;">
                                                {{ $renter->floor->floor_name }}
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <p class="mb-0">বাড়ী:</p>
                                            <div
                                                style="flex: 1; border-bottom: 1px dashed #ccc; margin-left: 10px; padding-bottom: 2px;">
                                                {{ $renter->property->name }}
                                            </div>
                                        </div>

                                    </div>


                                </div>


                                <div>
                                    <div class="renter-line">
                                        <strong class="renter-label">নাম :</strong>
                                        <span class="renter-value">{{ $renter->name ?? 'N/A' }}</span>
                                    </div>

                                    <div class="renter-line">
                                        <strong class="renter-label">পিতা :</strong>
                                        <span class="renter-value">{{ $renter->father_name ?? 'N/A' }}</span>
                                    </div>

                                    <div class="renter-line">
                                        <strong class="renter-label">মাতা :</strong>
                                        <span class="renter-value">{{ $renter->mother_name ?? 'N/A' }}</span>
                                    </div>
                                    <div style="display: flex;">
                                        <div class="renter-line">
                                            <strong class="renter-label">NID নম্বর :</strong>
                                            <span class="renter-value">{{ $renter->nid_no ?? 'N/A' }}</span>
                                        </div>

                                        <div class="renter-line">
                                            <strong class="renter-label">পেশা :</strong>
                                            <span class="renter-value">{{ $renter->renter_occupation ?? 'N/A' }}</span>
                                        </div>
                                    </div>


                                    <div class="renter-line">
                                        <strong class="renter-label">কর্মস্থলের ঠিকানা :</strong>
                                        <span class="renter-value">{{ $renter->renter_work_place ?? 'N/A' }}</span>
                                    </div>
                                    <div class="renter-line">
                                        <strong class="renter-label">স্থায়ী ঠিকানা :</strong>
                                        @php $firstAddress = $renter->RenterAddress->first(); @endphp
                                        <span class="renter-value"> {{ $firstAddress->village ?? 'N/A' }},
                                            {{ $firstAddress->ward ?? 'N/A' }},
                                            {{ $firstAddress->union_or_city_corporation ?? 'N/A' }},
                                            {{ $firstAddress->police_station ?? 'N/A' }},
                                            {{ $firstAddress->post_office ?? 'N/A' }},
                                            {{ $firstAddress->district ?? 'N/A' }}</span>
                                    </div>
                                    <div class="renter-line">
                                        <strong class="renter-label">বর্তমান ঠিকানা :</strong>
                                        <span class="renter-value"> {{ $renter->present_address ?? 'N/A' }}</span>
                                    </div>

                                    <div style="display: flex;">
                                        <div class="renter-line">
                                            <strong class="renter-label">ফোন নম্বর:</strong>
                                            <span class="renter-value">{{ $renter->phone ?? 'N/A' }}</span>
                                        </div>

                                        <div class="renter-line">
                                            <strong class="renter-label">জরুরী ফোন নম্বর :</strong>
                                            <span class="renter-value">{{ $renter->emergency_phone ?? 'N/A' }}</span>
                                        </div>
                                    </div>


                                    <div class="renter-line">
                                        <strong class="renter-label">ভাড়া শুরুর তারিখ :</strong>
                                        <span class="renter-value">
                                            {{ \Carbon\Carbon::parse($renter->rent_start_date)->format('d/m/Y') ?? 'N/A' }}</span>
                                    </div>

                                </div>
                                <div class="mt-4">
                                    <h6 class="fw-bold text-center mb-2">অগ্রিমে সংক্রান্ত তথ্য </h6>
                                    <table class="table table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th>ক্র/নং</th>
                                                <th>প্রদত্ত অগ্রিম</th>
                                                <th>বকেয়া অগ্রিম</th>
                                                <th>পরিশোধের তারিখ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $totalPaid = 0;
                                            @endphp
                                            @foreach ($renter->details as $details)
                                                @php
                                                    $totalPaid += $details->paid_advance_amount;
                                                    $due = $renter->advance - $totalPaid;
                                                @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ number_format($details->paid_advance_amount, 0) }} টাকা</td>
                                                    <td>{{ number_format($due, 0) }} টাকা</td>
                                                    <td>{{ \Carbon\Carbon::parse($details->date)->format('d-m-Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="5"
                                                    style="text-align: right; border: 1px solid #dee2e6; padding: 10px;">
                                                    মোট নির্ধারিত অগ্রিম: {{ number_format($renter->advance, 0) }} <br>
                                                    মোট পরিশোধ: {{ number_format($totalPaid, 0) }} টাকা <br>
                                                    মোট বকেয়া: {{ number_format($renter->advance - $totalPaid, 0) }} টাকা
                                                </th>
                                            </tr>
                                        </tfoot>


                                    </table>

                                </div>
                                <div class="mt-4">
                                    <h6 class="fw-bold text-center mb-2">পরিবার/সঙ্গীর তথ্য বিবরণী</h6>
                                    <table class="table table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th>ক্র/নং</th>
                                                <th>নাম</th>
                                                <th>সম্পর্ক</th>
                                                <th>জন্ম তারিখ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($renter->otherDetails as $details)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $details->name }}</td>
                                                    <td>{{ $details->relation }}</td>
                                                    <td>{{ $details->date_of_birth }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-between mt-5 gap-2">
                                    <p class="text-center"><span
                                            style="border-top: 1px solid #000; padding-top: 6px;"><strong>ভাড়াটিয়ার
                                                স্বাক্ষর</strong></span></p>
                                    <p class="text-center"><span
                                            style="border-top: 1px solid #000; padding-top: 6px;"><strong>বাড়ীওয়ালার
                                                স্বাক্ষর</strong></span></p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach





    <!-- /.modal -->
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#filter_property').on('change', function() {
            let propertyId = $(this).val();
            let selectedFloorId =
                "{{ old('filter_floor', request('filter_floor')) }}"; // Preselected value for floor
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
            let propertyId = $('#filter_property_id').val();
            let selectedUnitId = "{{ old('filter_unit', request('filter_unit')) }}";
            if (floorId) {
                $.ajax({
                    url: '/get-units-by-floor/' + floorId + '/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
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
                            '<option value="">বাসিন্দা নির্বাচন করুন</option>');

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
                $('#filter_renter').empty().append('<option value="">বাসিন্দা নির্বাচন করুন</option>');
            }
        });

    });
</script>
{{-- <script>
    $(document).ready(function() {
        // When Property is selected
        $('[id^="property_id_"]').on('change', function() {
            let propertyId = $(this).val();
            let renterId = $(this).attr('id').split('_')[2];
            if (propertyId) {
                $.ajax({
                    url: '/get-floors-by-property/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#floor_id_' + renterId).empty().append(
                            '<option value="">Select floor</option>');
                        $.each(data.floors, function(key, value) {
                            $('#floor_id_' + renterId).append('<option value="' +
                                value.id + '">' + value.floor_name + '</option>'
                            );
                        });
                        $('#unit_id_' + renterId).empty().append(
                            '<option value="">Select Unit</option>');
                    }
                });
            } else {
                $('#floor_id_' + renterId).empty().append('<option value="">Select floor</option>');
                $('#unit_id_' + renterId).empty().append('<option value="">Select Unit</option>');
            }
        });

        // When Floor is selected
        $('[id^="floor_id_"]').on('change', function() {
            let floorId = $(this).val();
            let renterId = $(this).attr('id').split('_')[2];
            let propertyId = $('#property_id_' + renterId).val();
            if (floorId) {
                $.ajax({
                    url: '/get-units-by-floor/' + floorId + '/' + propertyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id_' + renterId).empty().append(
                            '<option value="">Select Unit</option>');
                        $.each(data.units, function(key, value) {
                            $('#unit_id_' + renterId).append('<option value="' +
                                value.id + '">' + value.unit_name + '</option>');
                        });
                    }
                });
            } else {
                $('#unit_id_' + renterId).empty().append('<option value="">Select Unit</option>');
            }
        });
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
