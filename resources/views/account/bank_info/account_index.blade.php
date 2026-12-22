@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <button class="text-end  btn btn-success" data-toggle="modal" data-target="#exampleModal">+অ্যাকাউন্ট
                            যোগ করুন</button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                ব্যাংক অ্যাকাউন্ট তালিকা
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


                    </div>
                    <div class="card-body p-3">
                        <table class="table table-bordered table-striped">
                            <thead class="bg-info">
                                <tr>
                                    <th>ক্র/নং</th>
                                    <th>ব্যাংকের নাম</th>
                                    <th>অ্যাকাউন্ট নম্বর</th>
                                    <th>অ্যাকাউন্টধারীর নাম</th>
                                    <th>রাউটিং নম্বর</th>
                                    <th>অ্যাকাউন্ট ব্যালেন্স</th>
                                    <th>ঠিকানা</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 0;
                                @endphp
                                @foreach ($bank_accounts as $account)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $account->bank->name }}</td>
                                        <td>{{ $account->account_no }}</td>
                                        <td>{{ $account->account_holder_name }}</td>
                                        <td>{{ $account->route_no }}</td>
                                        <td>{{ $account->current_balance }}</td>
                                        <td>{{ $account->bank_address }}</td>
                                        <td> <a data-toggle="modal" data-target=".update-modal-{{ $account->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a></td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{-- {{$banks->links();}} --}}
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
                    <h5>ব্যাংক অ্যাকাউন্ট যোগ করুন</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('store-account') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 input-parent-div my-2">
                                <label class="input-label-div" for="name">ব্যাংকের নাম</label>
                                <select name="bank_id" id="" class="form-control input-div-height" required>
                                    <option value="">একটি ব্যাংক নির্বাচন করুন</option>
                                    @foreach ($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-6 input-parent-div my-2">
                                <label class="input-label-div" for="account_no">ব্যাংক অ্যাকাউন্ট নম্বর</label>
                                <input type="text" name="account_no" placeholder="ব্যাংক অ্যাকাউন্ট নম্বর" required
                                    class="form-control input-div-height" required>
                            </div>
                            <div class="col-lg-6 input-parent-div my-2">
                                <label class="input-label-div" for="account_holder_name">অ্যাকাউন্টধারীর নাম</label>
                                <input type="text" name="account_holder_name" placeholder="অ্যাকাউন্টধারীর নাম" required
                                    class="form-control input-div-height">
                            </div>

                            <div class="col-lg-6 input-parent-div my-2">
                                <label class="input-label-div" for="bank_address">ব্যাংকের ঠিকানা</label>
                                <input type="text" placeholder="ব্যাংকের ঠিকানা" name="bank_address" required
                                    class="form-control input-div-height" required>
                            </div>
                            <div class="col-lg-6 input-parent-div my-2">
                                <label class="input-label-div" for="branch">শাখার নাম</label>
                                <input type="text" name="branch" placeholder="শাখার নাম"
                                    class="form-control input-div-height" required />
                            </div>
                            <div class="col-lg-6 input-parent-div my-2">
                                <label class="input-label-div" for="route_no">রাউটিং নম্বর</label>
                                <input type="text" name="route_no" placeholder="রাউটিং নম্বর"
                                    class="form-control input-div-height" required />
                            </div>
                            <div class="col-lg-12 input-parent-div my-2">
                                <label class="input-label-div" for="balance">অ্যাকাউন্ট ব্যালেন্স</label>
                                <input type="text" name="balance" placeholder="অ্যাকাউন্ট ব্যালেন্স"
                                    class="form-control input-div-height" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    @foreach ($bank_accounts as $v_account)
        @php $account = App\Models\BankAccount::where('id',$v_account->id)->first(); @endphp
        <div class="modal fade update update-modal-{{ $v_account->id }}" id="exampleModal" tabindex="-1"
            role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center">
                        <h5>ব্যাংক অ্যাকাউন্ট আপডেট</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{ route('update-account', $v_account->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group row pt-3">
                                <div class="col-lg-6 input-parent-div my-2">
                                    <label class="input-label-div" for="name">ব্যাংকের নাম</label>
                                    <select name="bank_id" id="" class="form-control input-div-height">
                                        <option value="">একটি ব্যাংক নির্বাচন করুন</option>
                                        @foreach ($banks as $bank)
                                            <option value="{{ $bank->id }}"
                                                @if ($bank->id == $account->bank_id) selected @endif>{{ $bank->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-6 input-parent-div my-2">
                                    <label class="input-label-div" for="account_no">ব্যাংক অ্যাকাউন্ট নম্বর</label>
                                    <input type="text" name="account_no" required
                                        class="form-control input-div-height" value="{{ $account->account_no }}">
                                </div>
                                <div class="col-lg-6 input-parent-div my-2">
                                    <label class="input-label-div" for="account_holder_name">অ্যাকাউন্টধারীর নাম</label>
                                    <input type="text" name="account_holder_name" required
                                        class="form-control input-div-height"
                                        value="{{ $account->account_holder_name }}">
                                </div>

                                <div class="col-lg-6 input-parent-div my-2">
                                    <label class="input-label-div" for="bank_address">ব্যাংকের ঠিকানা</label>
                                    <input type="text" name="bank_address" required
                                        class="form-control input-div-height" value="{{ $account->bank_address }}">
                                </div>
                                <div class="col-lg-6 input-parent-div my-2">
                                    <label class="input-label-div" for="branch">শাখার নাম</label>
                                    <input type="text" name="branch" class="form-control input-div-height"
                                        value="{{ $account->branch }}" />
                                </div>
                                <div class="col-lg-6 input-parent-div my-2">
                                    <label class="input-label-div" for="route_no">রাউটিং নম্বর</label>
                                    <input type="text" name="route_no" class="form-control input-div-height"
                                        value="{{ $account->route_no }}" />
                                </div>
                                <div class="col-lg-12 input-parent-div my-2">
                                    <label class="input-label-div" for="balance">অ্যাকাউন্ট ব্যালেন্স</label>
                                    <input type="text" name="balance" class="form-control input-div-height"
                                        value="{{ $account->current_balance }}" />
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
                            <button type="submit" class="btn btn-primary">আপডেট</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endforeach
@endsection
