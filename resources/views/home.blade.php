@extends('layouts.app')

@php
    use App\Models\Income;
    use App\Models\Expense;
    use App\Models\SiteOpeningBalance;
    use App\Models\SiteExpense;
    use App\Models\MoneyRequisition;
    use App\Models\MaterialRequisition;
@endphp


@section('content')
    <style>
        .custom-card {
            background-color: #f72585;
            color: white;
        }

        .custom-card .icon {
            font-size: 2.5rem;
        }

        .custom-card .project-title {
            font-size: 1.2rem;
        }

        .custom-card .project-number {
            font-size: 1.8rem;
            font-weight: bold;
        }
    </style>
    <style>
        .scrollable-list {
            display: block;
            max-height: 300px;
            overflow-y: auto;
            width: 100%;
        }

        .scrollable-list thead,
        .scrollable-list tbody tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        /* .scrollable-list thead {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        width: calc( 100% - 1em );
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    } */

        .scrollable-list tbody {
            display: block;
            overflow-y: auto;
            height: 100%;
            /* Control height based on content */
        }

        .scrollable-list th,
        .scrollable-list td {
            /* width: 100px; */
            /* padding: 8px; */
            text-align: center;
        }


        .tab-content {
            display: none;
            padding: 20px;
        }

        /* Show content for active tab */
        .tab-content.active {
            display: block;
        }

        .dashboard-nav-link.active {
            background-color: #007bff !important;
            color: white !important;
        }

        .tab-content.active {
            display: block;
        }


        .order-card {
            color: #fff;
        }

        .bg-c-blue {
            background: linear-gradient(45deg, #4099ff, #73b4ff);
        }

        .bg-c-red {
            background: linear-gradient(45deg, #df6564, #f57878);
        }

        .bg-c-green {
            background: linear-gradient(45deg, #2ed8b6, #59e0c5);
        }

        .bg-c-yellow {
            background: linear-gradient(45deg, #FFB64D, #ffcb80);
        }

        .bg-c-pink {
            background: linear-gradient(45deg, #FF5370, #ff869a);
        }

        .bg-c-purple {
            background: linear-gradient(45deg, #9b59b6, #be93d9);
        }

        .bg-c-orange {
            background: linear-gradient(45deg, #f39c12, #f5b041);
        }

        .bg-c-teal {
            background: linear-gradient(45deg, #1abc9c, #48c9b0);
        }

        .bg-c-gray {
            background: linear-gradient(45deg, #7f8c8d, #bdc3c7);
        }

        .bg-c-indigo {
            background: linear-gradient(45deg, #3f51b5, #6573c3);
        }

        .bg-c-cyan {
            background: linear-gradient(45deg, #00bcd4, #26c6da);
        }

        .bg-c-lime {
            background: linear-gradient(45deg, #cddc39, #d4e157);
        }

        .bg-c-brown {
            background: linear-gradient(45deg, #795548, #a1887f);
        }

        .bg-c-amber {
            background: linear-gradient(45deg, #ffc107, #ffd54f);
        }

        .bg-c-navy {
            background: linear-gradient(45deg, #34495e, #5d6d7e);
        }

        .card {
            border-radius: 5px;
            -webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4, 26, 55, 0.16);
            box-shadow: 0 1px 2.94px 0.06px rgba(4, 26, 55, 0.16);
            border: none;
            margin-bottom: 30px;
            -webkit-transition: all 0.3s ease-in-out;
            transition: all 0.3s ease-in-out;
        }

        .card .card-block {
            padding: 25px;
        }

        .order-card i {
            font-size: 26px;
        }

        .f-left {
            float: left;
        }

        .f-right {
            float: right;
        }
    </style>
    <div class="container" style="margin:20px auto!important">
        <div class="row">
            <div class="col-md-12">
                @if (Session::has('company_id'))
                    @if (session('company_id') == 1)
                        <div class="container">
                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">ভাড়ার পরিমাণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $currentRent ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-blue order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20"> ভাড়া গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $collectedPayment ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-yellow order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বর্তমান ভাড়া বকেয়া</h6>

                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $currentDue ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-green order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">এই মাসে ব্যয় হয়েছে</h6>

                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $penddingExpenseAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">আয় বিল</h6>
                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $currentRentBill->count() ?? 0 }}</span>
                                            </h2>

                                            <form action="{{ route('rental_bill_list') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit" class="btn btn-outline-light">বিল তৈরি করুন</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-brown order-card">
                                        <div class="card-block">

                                            <h6 class="m-b-20">অন্যান্য আয়</h6>

                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="" style="margin-top:10px; margin-bottom:15px;">
                                                    <span>({{ $otherIncomeBill->count() ?? 0 }})</span>
                                                </h2>
                                                <p style="margin:0px; font-size:35px">
                                                    {{ $incomeAmount }}</p>
                                            </div>
                                            <a href="{{ route('income-list') }}"><button class="btn btn-outline-light">বিল
                                                    তৈরি
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">ব্যয় বিল</h6>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="" style="margin-top:10px; margin-bottom:15px;">
                                                    <span>({{ $currentExpenseBill->count() ?? 0 }})</span>
                                                </h2>
                                                <p style="margin:0px; font-size:35px">
                                                    {{ $totalExpenseAmount }}</p>
                                            </div>

                                            <a href="{{ route('expense-list') }}"><button class="btn btn-outline-light">বিল
                                                    তৈরি
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-teal order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">নগদ গ্রহণ</h6>

                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $currentMounthRent }}</span>
                                            </h2>
                                            <a href="{{ route('cash-accaptence') }}"><button
                                                    class="btn btn-outline-light">বিল গ্রহণ
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">নগদ প্রদান</h6>

                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $expenseAmount }}</span>
                                            </h2>
                                            <a href="{{ route('expense-list') }}"><button class="btn btn-outline-light">বিল
                                                    প্রদান
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>
                                            @php
                                                $cashInHand =
                                                    $allPaymentAmount + $allOtherIncomeAmount - $allExpenseAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $cashInHand ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-navy order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বাসিন্দার প্রস্থান সংক্রান্ত তথ্য</h6>

                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $renterLeaveDetails->count() ?? 0 }}</span>
                                            </h2>
                                            <a href="{{ route('enter-leave-details') }}"><button
                                                    class="btn btn-outline-light">
                                                    তথ্য দেখুন</button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-brown order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বার্তা পাঠান</h6>

                                            <h2 style="margin-top:52px;"><a href="{{ route('greetings') }}"><button
                                                        class="btn btn-outline-light">
                                                        পাঠান</button></a>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">অপেক্ষমান বিল</h6>
                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $totalPendingBill ?? 0 }}</span>
                                            </h2>

                                            <form action="{{ route('pendding_bills') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit" class="btn btn-outline-light">দেখুন</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>




                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-c-pink text-white" style="padding: 10px;">
                                            <h5 style="margin-bottom: 0;">রিপোর্টস</h5>
                                        </div>
                                        <div class="card-body d-flex justify-content-between">
                                            <div>
                                                <a href="{{ route('ledger') }}" style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-pink rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-chart-line text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="card-title">আয় ব্যয়</h6>
                                                        {{-- <p class="card-text" style="">আয় ব্যয় রিপোর্ট</p> --}}
                                                    </div>
                                                </a>
                                                <a href="{{ route('bill-due-report') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-green rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-clock text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="card-title">বকেয়া রিপোর্ট</h6>
                                                        {{-- <p class="card-text" style="">বর্তমান বকেয়া রিপোর্ট</p> --}}
                                                    </div>
                                                </a>
                                            </div>
                                            <div>
                                                <a href="{{ route('rental_bill_print_page') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-blue rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-receipt text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="card-title">বিল প্রিন্ট</h6>
                                                        {{-- <p class="card-text" style="">বিল প্রিন্ট করুন</p> --}}
                                                    </div>
                                                </a>
                                                <a href="{{ route('rental-payment-details') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-yellow rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-th-large text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="card-title">মানি রিসিপ্ট</h5>
                                                        {{-- <p class="card-text" style="">বিল প্রিন্ট করুন --}}
                                                        {{-- </p> --}}
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endif

                    @if (session('company_id') == 2)
                        <div class="container">
                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">উৎপাদন তথ্য</h6>


                                            <div class="d-flex justify-content-between">
                                                <h5 style="margin-top:45px;">
                                                    (<span>{{ $getLastEntry->date ?? 0 }}</span>)
                                                </h5>
                                                <h5 style="margin-top:45px;">
                                                    <span>{{ $totalMilkEntry ?? 0 }} Kg</span>
                                                </h5>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20"> স্টক</h6>


                                            <div class="d-flex justify-content-between">
                                                <h5 style="margin-top:45px;">
                                                    (<span>{{ now()->format('Y-m-d') }}</span>)
                                                </h5>
                                                <h5 style="margin-top:45px;">
                                                    <span>{{ $getCurrentStock->total_liter ?? 0 }} Kg</span>
                                                </h5>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">নগদ বিক্রয়</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $milkSaleAmunt ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-blue order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">দুধের বিল গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $salePaymentAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বকেয়া বিল</h6>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="" style="margin-top:10px; margin-bottom:15px;">
                                                    <span>({{ $dueCustomer->count() ?? 0 }})</span>
                                                </h2>
                                                <p style="margin:0px; font-size:35px">
                                                    {{ $dueCustomerAmount }}</p>
                                            </div>

                                            <a href="{{ route('due-bill-payment-index') }}"><button
                                                    class="btn btn-outline-light">বিল গ্রহণ
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-yellow order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বকেয়া বিল</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $salePaymentDue ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-green order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">এই মাসে ব্যয় হয়েছে</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $penddingExpenseAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20"> দুধ বিক্রি আয় </h6>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                    <span>({{ $salePaymentBill->count() ?? 0 }})</span>
                                                </h2>
                                                <p style="margin:0px; font-size:35px">
                                                    {{ $salePaymentAmount }}</p>
                                            </div>


                                            <form action="{{ route('payment-list.index') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit" class="btn btn-outline-light">বিল তৈরি
                                                    করুন</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-brown order-card">
                                        <div class="card-block">

                                            <h6 class="m-b-20">অন্যান্য আয়</h6>

                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="" style="margin-top:10px; margin-bottom:15px;">
                                                    <span>({{ $otherIncomeBill->count() ?? 0 }})</span>
                                                </h2>
                                                <p style="margin:0px; font-size:35px">
                                                    {{ $incomeAmount }}</p>
                                            </div>
                                            <a href="{{ route('income-list') }}"><button
                                                    class="btn btn-outline-light">বিল
                                                    তৈরি
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">ব্যয় বিল</h6>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 class="" style="margin-top:10px; margin-bottom:15px;">
                                                    <span>({{ $currentExpenseBill->count() ?? 0 }})</span>
                                                </h2>
                                                <p style="margin:0px; font-size:35px">
                                                    {{ $totalExpenseAmount }}</p>
                                            </div>

                                            <a href="{{ route('expense-list') }}"><button
                                                    class="btn btn-outline-light">বিল
                                                    তৈরি
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-teal order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">নগদ গ্রহণ</h6>

                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $cowFarmReciveCash }}</span>
                                            </h2>
                                            <a href="{{ route('dairy-farm-cash-accaptence') }}"><button
                                                    class="btn btn-outline-light">বিল গ্রহণ
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">নগদ প্রদান</h6>

                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $expenseAmount }}</span>
                                            </h2>
                                            <a href="{{ route('expense-list') }}"><button
                                                    class="btn btn-outline-light">বিল
                                                    প্রদান
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>
                                            @php
                                                $cashInHand = $cowFarmReciveCash - $expenseAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $cashInHand ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">অপেক্ষমান বিল</h6>
                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $totalFarmPendding ?? 0 }}</span>
                                            </h2>

                                            <form action="{{ route('pendding_bills') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit" class="btn btn-outline-light">দেখুন</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-orange order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">রিমাইন্ডারস</h6>

                                            <div class="d-flex align-items-center justify-content-between">
                                                <h2 style="margin-top:10px; margin-bottom:15px;">
                                                    <span>({{ $totalReminderCount ?? 0 }})</span>
                                                </h2>
                                                <p style="margin:0px; font-size:14px; text-align:right;">
                                                    ভ্যাকসিন: {{ $vacReminderCount ?? 0 }}<br>
                                                    স্টক: {{ $stockReminderCount ?? 0 }}
                                                </p>
                                            </div>

                                            <a href="{{ route('reminders.index') }}">
                                                <button class="btn btn-outline-light">দেখুন</button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="card">
                                        <div class="card-header bg-c-pink text-white" style="padding: 10px;">
                                            <h5 style="margin-bottom: 0;">রিপোর্টস</h5>
                                        </div>
                                        <div class="card-body d-flex justify-content-between">
                                            <div>
                                                <a href="{{ route('cow_farm_ledger') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-pink rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-chart-line text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="card-title">আয় ব্যয়</h6>
                                                        <p class="card-text" style="">আয় ব্যয় রিপোর্ট</p>
                                                    </div>
                                                </a>
                                                <a href="{{ route('milk-production-entries.report') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-green rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-clock text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="card-title">দুধ উৎপাদন রিপোর্ট</h6>

                                                    </div>
                                                </a>
                                            </div>
                                            <div>
                                                <a href="{{ route('cash-sale.report') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-blue rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-receipt text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="card-title">নগদ বিক্রয় রিপোর্ট</h6>

                                                    </div>
                                                </a>
                                                <a href="{{ route('due-sale.report') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-yellow rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-th-large text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="card-title">বকেয়া বিক্রয় রিপোর্ট</h5>

                                                    </div>
                                                </a>


                                            </div>
                                            <div>
                                                <a href="{{ route('due-bill-print') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-yellow rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas fa-file-invoice text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="card-title">বিল প্রিন্ট</h5>

                                                    </div>
                                                </a>
                                                <a href="{{ route('due-bill-payment-index') }}"
                                                    style="cursor: pointer; color:black"
                                                    class="p-2 d-flex align-items-center mb-2">
                                                    <div class="bg-c-yellow rounded"
                                                        style="padding: 12px; margin-right:10px">
                                                        <i class="nav-icon fas  fa-money-bill-wave text-white"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="card-title">পেমেন্ট গ্রহন</h5>

                                                    </div>
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endif
                    @if (session('company_id') == 3 || session('company_id') == 4)
                        <div class="container">
                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-teal order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20"> গ্রহণ</h6>

                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $incomeAmount }}</span>
                                            </h2>
                                            <a href="{{ route('income-list') }}"><button
                                                    class="btn btn-outline-light">বিল গ্রহণ
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">প্রদান</h6>

                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $totalExpenseAmount }}</span>
                                            </h2>
                                            <a href="{{ route('expense-list') }}"><button
                                                    class="btn btn-outline-light">বিল
                                                    প্রদান
                                                    করুন</button></a>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 style="margin-bottom: 30%">আয় ব্যয় রিপোর্ট</h6>


                                            <a href="{{ route('ledger') }}"><button class="btn btn-outline-light">দেখুন
                                                </button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>
                                            @php
                                                $cashInHand = $allIncomeAmount - $allNewExpenseAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $cashInHand ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">অপেক্ষমান বিল</h6>
                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $totalSchoolMadrashaPendding ?? 0 }}</span>
                                            </h2>

                                            <form action="{{ route('pendding_bills') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit" class="btn btn-outline-light">দেখুন</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (session('company_id') == 5)
                        <div class="container">
                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-green order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">মোট আয়</h6>
                                            @php
                                                $totalIncome =
                                                    $madrashaIncomeAmount +
                                                    $schoolIncomeAmount +
                                                    $farmIncome +
                                                    $rentalIncome;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $totalIncome ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-yellow order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">মোট ব্যয়</h6>
                                            @php
                                                $totalExpense =
                                                    $madrashaExpenseAmount +
                                                    $cowFarmExpenseAmount +
                                                    $rentExpenseAmount +
                                                    $schoolExpenseAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $totalExpense ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-green order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">দৈনিক আয়</h6>
                                            @php
                                                $totalIncome =
                                                    $madrashaIncomeAmountToday +
                                                    $todaySchoolIncomeAmount +
                                                    $farmIncomeToday +
                                                    $todayRentalIncome;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $totalIncome ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-yellow order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">দৈনিক ব্যয়</h6>
                                            @php
                                                $totalExpense =
                                                    $madrashaExpenseAmountToday +
                                                    $cowFarmExpenseAmountToday +
                                                    $rentExpenseAmountToday +
                                                    $schoolExpenseAmountToday;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $totalExpense ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-brown order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">মোট বকেয়া </h6>
                                            @php
                                                $totalDue = $currentDue + $dueCustomerAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $totalDue ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-navy order-card">
                                        <div class="card-block">
                                            <h6 style="margin-bottom: 30%">আয় ব্যয় রিপোর্ট</h6>


                                            <a href="{{ route('ledger.central') }}"><button
                                                    class="btn btn-outline-light">দেখুন </button></a>
                                        </div>
                                    </div>
                                </div>
                                {{-- @dd($totalFarmIncome) --}}
                                @php
                                    $cashInHand =
                                        $allRentalPaymentAmount +
                                        $totalFarmIncome +
                                        $totalSchoolBalance +
                                        $allrentOtherIncomePaymentAmount -
                                        $allrentExpenseAmount +
                                        $totalOtherBalance;
                                @endphp
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-cyan order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>

                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $cashInHand ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">অপেক্ষমান বিল</h6>
                                            <h2 class="" style="margin-top:15px; margin-bottom:15px;">
                                                <span>{{ $centralPendingBill ?? 0 }}</span>
                                            </h2>

                                            <form action="{{ route('pendding_bills') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit" class="btn btn-outline-light">দেখুন</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বাড়ি ভাড়া গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $rentalIncome ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বাড়ি ভাড়া প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $rentExpenseAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">দৈনিক গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $todayRentalIncome ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">দৈনিক প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $rentExpenseAmountToday ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>
                                            @php
                                                $cashInHand =
                                                    $allRentalPaymentAmount +
                                                    $allrentOtherIncomePaymentAmount -
                                                    $allrentExpenseAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $cashInHand }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বর্তমান ভাড়া বকেয়া</h6>

                                            <h2 class="text-right" style="margin-top:45px;"><span class="f-left"
                                                    style="font-weight: bolder; font-size:35px">&#2547;</span></i><span>{{ $currentDue ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-purple order-card">
                                        <div class="card-block">
                                            <h6 style="margin-bottom: 30%">বাড়ি ভাড়া আয় ব্যয় রিপোর্ট</h6>


                                            <a href="{{ route('rental.ledger') }}"><button
                                                    class="btn btn-outline-light">দেখুন </button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">খামার গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $farmIncome ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">খামার প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $cowFarmExpenseAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">খামার দৈনিক গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $farmIncomeToday ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">খামার দৈনিক প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $cowFarmExpenseAmountToday ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">বর্তমান উৎপাদন </h6>

                                            <div class="d-flex justify-content-between">
                                                <h5 style="margin-top:45px;">
                                                    (<span>{{ $getLastEntry->date ?? 0 }}</span>)
                                                </h5>
                                                <h5 style="margin-top:45px;">
                                                    <span>{{ $totalMilkEntry ?? 0 }} Kg</span>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>
                                            @php
                                                $cashInHand = $farmIncome - $cowFarmExpenseAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $cashInHand }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">খামার বর্তমান বকেয়া</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $dueCustomerAmount }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 style="margin-bottom: 30%">খামার আয় ব্যয় রিপোর্ট</h6>


                                            <a href="{{ route('cow_farm_ledger') }}"><button
                                                    class="btn btn-outline-light">দেখুন </button></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-red order-card">
                                        <div class="card-block">
                                            <h6 style="margin-bottom: 30%">পণ্য উৎপাদন ও বিতরণ রিপোর্ট</h6>


                                            <a href="{{ route('production-sale.report') }}"><button
                                                    class="btn btn-outline-light">দেখুন </button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">স্কুল গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $schoolIncomeAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">স্কুল প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $schoolExpenseAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">স্কুল দৈনিক গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $todaySchoolIncomeAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">স্কুল দৈনিক প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $schoolExpenseAmountToday ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>
                                            @php
                                                $cashInHand =
                                                    $schoolIncomeAmount - $schoolExpenseAmount + $totalSchoolBalance;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $cashInHand }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-gray order-card">
                                        <div class="card-block">
                                            <h6 style="margin-bottom: 30%">স্কুল আয় ব্যয় রিপোর্ট</h6>


                                            <a href="{{ route('school.ledger') }}"><button
                                                    class="btn btn-outline-light">দেখুন </button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">মাদ্রাসা গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $madrashaIncomeAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">মাদ্রাসা প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $madrashaExpenseAmount ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">মাদ্রাসা দৈনিক গ্রহণ</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $madrashaIncomeAmountToday ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">মাদ্রাসা দৈনিক প্রদান</h6>

                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $madrashaExpenseAmountToday ?? 0 }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 class="m-b-20">হাতে নগদ</h6>
                                            @php
                                                $cashInHand = $madrashaIncomeAmount - $madrashaExpenseAmount;
                                            @endphp
                                            <h2 class="text-right" style="margin-top:45px;">
                                                <span>{{ $cashInHand }}</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xl-3">
                                    <div class="card bg-c-indigo order-card">
                                        <div class="card-block">
                                            <h6 style="margin-bottom: 30%">মাদ্রাসা আয় ব্যয় রিপোর্ট</h6>


                                            <a href="{{ route('madrasha.ledger') }}"><button
                                                    class="btn btn-outline-light">দেখুন </button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    </div>
    <script>
        // Get the elements for tabs and content
        const tabs = document.querySelectorAll('.dashboard-nav-link');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach((tab) => {
            tab.addEventListener('click', function() {
                // Remove 'active' class from all tabs and content
                tabs.forEach((tab) => tab.classList.remove('active'));
                contents.forEach((content) => content.classList.remove('active'));

                // Add 'active' class to the clicked tab and corresponding content
                tab.classList.add('active');
                const targetContent = document.getElementById(tab.id.replace('Tab', 'Content'));
                targetContent.classList.add('active');
            });
        });

        // Set default active tab and content
        document.getElementById('dashboardTab').classList.add('active');
        document.getElementById('dashboardContent').classList.add('active');
    </script>
@endsection
