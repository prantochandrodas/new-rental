@extends('layouts.app')

@section('content')
    <style>
        .select2-container {
            display: block !important;
        }

        .dashboard-nav-link.active {
            background-color: #007bff !important;
            color: white !important;
        }
    </style>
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
                                সেল অ্যাড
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
                    <div class="card-body">

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div style="padding:20px">
                            <h4>সেল</h4>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row mb-4 bg-white" style="padding: 10px;  border-radius: 5px;">
                                        <div class="col-md-3">
                                            <label for="distribution_party_id" class="form-label">
                                                তারিখ</label>
                                            <input type="date" class="form-control" name="date" id="payment-date"
                                                value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">

                                        </div>

                                        <div class="col-md-3">
                                            <label for="product_items_id" class="form-label">পণ্য</label>
                                            <select name="product_items_id" id="product_items_id" class="form-control">
                                                <option value="all" selected>All</option>
                                                @foreach ($productItems as $item)
                                                    <option value="{{ $item->id }}" data-id="{{ $item->id }}"
                                                        data-name="{{ $item->name }}" data-sku="{{ $item->product_sku }}"
                                                        {{ $item->id == 1 ? 'selected' : '' }}>
                                                        {{ $item->product_sku }} - {{ $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- Distribution Party -->
                                        <div class="col-md-3">
                                            <label for="distribution_party_id" class="form-label">ডিস্ট্রিবিউশন পার্টি
                                                টাইপ</label>
                                            <select name="distribution_party_id" id="distribution_party_id_customer"
                                                class="form-control">
                                                <option value="all" selected>All</option>
                                                @foreach ($distributionParties as $party)
                                                    <option value="{{ $party->id }}" data-price="{{ $party->price }}">
                                                        {{ $party->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-outline-info" id="addProductBtn">
                                                যোগ করুন</button>

                                        </div>




                                    </div>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('milk_sales.store') }}" method="POST"
                            class="shadow-lg p-4 rounded-lg bg-light" id="firmCashSaleForm" style="display: none">
                            @csrf

                            <div class="row">
                                <!-- Main Form Content -->
                                <div class="col-md-12">
                                    <div class="row mb-4 bg-white" style="padding: 10px;  border-radius: 5px;">


                                        <!-- Product Details Table -->
                                        <div id="firmCashSaleDiv" style="display:none" class="col-md-12">
                                            <div class="col-12">
                                                <h4 class="mt-4 text-center text-white bg-secondary p-1">Firm Cash Sale
                                                </h4>
                                                <table class="table table-striped table-bordered table-hover">
                                                    <thead class="thead-dark">
                                                        <tr class="text-center">
                                                            <th>ক্র/নং</th>
                                                            <th>নাম</th>
                                                            {{-- <th>SKU</th> --}}
                                                            <th>দাম</th>
                                                            <th>লিটার</th>
                                                            <th>স্টক</th>
                                                            <th>মোট মূল্য</th>
                                                            <th>অ্যাকশন</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="firmCashSaleDiv-productDetailsBody">
                                                        <!-- Default row showing "N/A" initially -->
                                                        <tr class="text-center" id="noProductRow">
                                                            <td>1</td>
                                                            <td><span class="text-muted">N/A</span></td>
                                                            {{-- <td><span class="text-muted">N/A</span></td> --}}
                                                            <td><span class="text-muted">N/A</span></td>
                                                            <td><span class="text-muted">N/A</span></td>
                                                            <td><span class="text-muted">N/A</span></td>
                                                            <td><span class="text-muted">N/A</span></td>
                                                            <td><i class="fa fa-trash-alt"></i></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-12 mt-2 text-right">
                                                <button type="submit" class="btn btn-outline-info btn-sm">সংরক্ষণ
                                                    করুন</button>
                                            </div>
                                        </div>



                                    </div>
                                </div>



                            </div>
                        </form>
                        <form id="bulkSaleForm" action="{{ route('milk_sales.store') }}" method="POST"
                            class="shadow-lg p-4 rounded-lg bg-light" style="display: none!important">
                            @csrf
                            <div id="firmCashSaleBulkDiv" style="display:none" class="col-md-12">
                                <div class="col-12">
                                    <h4 class="mt-4 text-center text-white bg-secondary p-1">Firm Cash Sale Bulk
                                    </h4>
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="thead-dark">
                                            <tr class="text-center">
                                                <th>ক্র/নং</th>
                                                <th>নাম</th>
                                                {{-- <th>SKU</th> --}}
                                                <th>দাম</th>
                                                <th>লিটার</th>
                                                <th>স্টক</th>
                                                <th>মোট মূল্য</th>
                                                <th>অ্যাকশন</th>
                                            </tr>
                                        </thead>
                                        <tbody id="firmCashSaleBulkDiv-productDetailsBody">
                                            <!-- Default row showing "N/A" initially -->
                                            <tr class="text-center" id="bulknoProductRow">
                                                <td>1</td>
                                                <td><span class="text-muted">N/A</span></td>
                                                {{-- <td><span class="text-muted">N/A</span></td> --}}
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><i class="fa fa-trash-alt"></i></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-12 mt-2 text-right">
                                    <button type="submit" class="btn btn-outline-info btn-sm">সংরক্ষণ
                                        করুন</button>
                                </div>
                            </div>
                        </form>

                        <form id="cashSaleShopForm" action="{{ route('milk_sales.store') }}" method="POST"
                            class="shadow-lg p-4 rounded-lg bg-light" style="display:none;">
                            @csrf
                            <div id="cashSaleShopFormDiv" style="display:none" class="col-md-12">
                                <div class="col-12">
                                    <h4 class="mt-4 text-center text-white bg-secondary p-1"> Cash Sale Shop
                                    </h4>
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="thead-dark">
                                            <tr class="text-center">
                                                <th>ক্র/নং</th>
                                                <th>নাম</th>
                                                {{-- <th>SKU</th> --}}
                                                <th>দাম</th>
                                                <th>লিটার</th>
                                                <th>স্টক</th>
                                                <th>মোট মূল্য</th>
                                                <th>অ্যাকশন</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cashSaleShopFormDiv-productDetailsBody">
                                            <!-- Default row showing "N/A" initially -->
                                            <tr class="text-center" id="cashSaleShopnoProductRow">
                                                <td>1</td>
                                                <td><span class="text-muted">N/A</span></td>
                                                {{-- <td><span class="text-muted">N/A</span></td> --}}
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><i class="fa fa-trash-alt"></i></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-12 mt-2 text-right">
                                    <button type="submit" class="btn btn-outline-info btn-sm">সংরক্ষণ
                                        করুন</button>
                                </div>
                            </div>
                        </form>


                        <form id="wholeSellCashForm" action="{{ route('milk_sales.store') }}" method="POST"
                            class="shadow-lg p-4 rounded-lg bg-light" style="display:none;">
                            @csrf
                            <div id="wholeSellCashFormDiv" style="display:none" class="col-md-12">
                                <div class="col-12">
                                    <h4 class="mt-4 text-center text-white bg-secondary p-1">Whole sell cash
                                    </h4>
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="thead-dark">
                                            <tr class="text-center">
                                                <th>ক্র/নং</th>
                                                <th>নাম</th>
                                                {{-- <th>SKU</th> --}}
                                                <th>দাম</th>
                                                <th>লিটার</th>
                                                <th>স্টক</th>
                                                <th>মোট মূল্য</th>
                                                <th>অ্যাকশন</th>
                                            </tr>
                                        </thead>
                                        <tbody id="wholeSellCashFormDiv-productDetailsBody">
                                            <!-- Default row showing "N/A" initially -->
                                            <tr class="text-center" id="wholeSellCashnoProductRow">
                                                <td>1</td>
                                                <td><span class="text-muted">N/A</span></td>
                                                {{-- <td><span class="text-muted">N/A</span></td> --}}
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><span class="text-muted">N/A</span></td>
                                                <td><i class="fa fa-trash-alt"></i></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-12 mt-2 text-right">
                                    <button type="submit" class="btn btn-outline-info btn-sm">সংরক্ষণ
                                        করুন</button>
                                </div>
                            </div>
                        </form>

                        <div id="bulk-sale" style="display: none" class="shadow-lg p-4 rounded-lg bg-light">

                            <div class="row">
                                <div class="col-12">

                                    <h4 class="mt-4 text-center text-white bg-secondary p-1"> Credit Sale Shop
                                    </h4>
                                    <form action="{{ route('milk-sales.credit-sale-shop-customer') }}" method="POST"
                                        id="searchCreditShopSaleCustomer">
                                        @csrf
                                        <div class="row p-3">

                                            <div class="col-lg-3 input-parent-div">
                                                <label class="input-label-div" for="customer_id">ক্রেতা</label>
                                                <select class="form-control input-div-height" name="customer_id"
                                                    id="customer_id">
                                                    <option value="all"
                                                        {{ old('customer_id', request('customer_id')) == 'all' ? 'selected' : '' }}
                                                        selected>
                                                        All
                                                    </option>

                                                    @foreach ($creditShopSale_customer as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ old('customer_id', request('customer_id')) == $item->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            {{-- <div class="col-lg-3 input-parent-div">
                                                <label class="input-label-div" for="date">তারিখ</label>
                                                <input type="date" class="form-control input-div-height"
                                                    name="date"
                                                    value="{{ old('date', request('date') ? request('date') : date('Y-m-d')) }}"
                                                    id="date">
                                            </div> --}}


                                            <div class="col-lg-1 mb-3 d-flex align-items-end">
                                                <button class="btn btn-success btn-block">
                                                    <i class="fa fa-search"></i> সার্চ
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <div id="warningMessage" style="display:none; color: red; margin-top: 10px;">
                                        No customer selected for sale!
                                    </div>
                                    @if ($creditShopSaleCustomer_data !== null)
                                        <form id="creditSaleShopForm">
                                            {{-- <form action="{{ route('save-multiple-sales') }}" id="form" method="POST"
                                        enctype="multipart/form-data"> --}}


                                            @csrf
                                            <table class="table table-bordered table-striped">
                                                <thead class="bg-info">
                                                    <tr>
                                                        <th># <input type="checkbox" name="all" id="all_customer">
                                                        </th>
                                                        <th>ক্রেতা</th>
                                                        <th>দুধের পরিমাণ</th>
                                                        <th>মোট মূল্য</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="CreditShopSaleBody">
                                                    @php
                                                        $totalPrice = 0;
                                                    @endphp
                                                    @foreach ($creditShopSaleCustomer_data as $item)
                                                        <tr>
                                                            <td><input type="checkbox" name="checked_customer[]"
                                                                    class="form-control" id="checked_customer"
                                                                    value="{{ $item->id }}"></td>
                                                            <td>{{ $item->name }}</td>
                                                            <td><input type="number" class="form-control"
                                                                    value="{{ $item->daily_delivery_amount }}"
                                                                    name="leter_amount[]" step="0.01">
                                                            </td>
                                                            {{-- <td><input type="number" class="form-control" id="milk_price" readonly
                                                                    value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}">
                                                            </td> --}}
                                                            @php
                                                                $totalPrice =
                                                                    $item->daily_delivery_amount *
                                                                    $item->distributionParty?->price;
                                                            @endphp
                                                            <td><input type="number" readonly class="form-control"
                                                                    name="total_price[]" value="{{ $totalPrice }}">
                                                            </td>

                                                            <input type="hidden" value="4" name="party_type">
                                                            <input type="hidden"
                                                                value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}"
                                                                name="milk_price">
                                                            <input type="hidden" id="hidden_date" name="date">
                                                            <input type="hidden" value="{{ $item->id }}"
                                                                name="name[]">

                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <button type="submit" class="btn btn-success" id="submitBtn">সংরক্ষণ
                                                করুন</button>
                                            <div id="creditShopSalewarningMessage"
                                                style="display:none; color: red; margin-top: 10px;">
                                                Total liters
                                                exceed
                                                available stock!</div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="credit-whole-sale" style="display: none" class="shadow-lg p-4 rounded-lg bg-light">

                            <div class="row">
                                <div class="col-12">

                                    <h4 class="mt-4 text-center text-white bg-secondary p-1"> Credit Whole Sale
                                    </h4>
                                    <form action="{{ route('milk-sales.credit-sale-whole-customer') }}" method="POST"
                                        id="searchCreditWholeSaleCustomer">
                                        @csrf
                                        <div class="row p-3">

                                            <div class="col-lg-3 input-parent-div">
                                                <label class="input-label-div" for="customer_id">ক্রেতা</label>
                                                <select class="form-control input-div-height" name="customer_id"
                                                    id="customer_id">
                                                    <option value="all"
                                                        {{ old('customer_id', request('customer_id')) == 'all' ? 'selected' : '' }}
                                                        selected>
                                                        All
                                                    </option>

                                                    @foreach ($creditWholeSale_customer as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ old('customer_id', request('customer_id')) == $item->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>



                                            <div class="col-lg-1 mb-3 d-flex align-items-end">
                                                <button class="btn btn-success btn-block">
                                                    <i class="fa fa-search"></i> সার্চ
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <div id="wholeSalewarningMessage" style="display:none; color: red; margin-top: 10px;">
                                        No customer selected for sale!
                                    </div>
                                    @if ($creditWholeSaleCustomer_data !== null)
                                        <form id="creditWholeShopForm">
                                            {{-- <form action="{{ route('save-multiple-sales') }}" id="form" method="POST"
                                        enctype="multipart/form-data"> --}}


                                            @csrf
                                            <table class="table table-bordered table-striped">
                                                <thead class="bg-info">
                                                    <tr>
                                                        <th># <input type="checkbox" name="all"
                                                                id="whold_sale_all_customer">
                                                        </th>
                                                        <th>ক্রেতা</th>
                                                        <th>দুধের পরিমাণ</th>
                                                        <th>মোট মূল্য</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="CreditWholeSaleBody">
                                                    @php
                                                        $totalPrice = 0;
                                                    @endphp
                                                    @foreach ($creditWholeSaleCustomer_data as $item)
                                                        <tr>
                                                            <td><input type="checkbox" name="checked_customer[]"
                                                                    class="form-control" id="checked_customer"
                                                                    value="{{ $item->id }}"></td>
                                                            <td>{{ $item->name }}</td>
                                                            <td><input type="number" class="form-control"
                                                                    value="{{ $item->daily_delivery_amount }}"
                                                                    name="leter_amount[]" step="0.01">
                                                            </td>
                                                            {{-- <td><input type="number" class="form-control" id="milk_price" readonly
                                                                    value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}">
                                                            </td> --}}
                                                            @php
                                                                $totalPrice =
                                                                    $item->daily_delivery_amount *
                                                                    $item->distributionParty?->price;
                                                            @endphp
                                                            <td><input type="number" readonly class="form-control"
                                                                    name="total_price[]" value="{{ $totalPrice }}">
                                                            </td>

                                                            <input type="hidden" value="5" name="party_type">
                                                            <input type="hidden"
                                                                value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}"
                                                                name="milk_price">
                                                            <input type="hidden" id="hidden_date" name="date">
                                                            <input type="hidden" value="{{ $item->id }}"
                                                                name="name[]">

                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <button type="submit" class="btn btn-success"
                                                id="wholeSaleSubmitBtn">সংরক্ষণ
                                                করুন</button>
                                            <div id="wholeSaleStockWarningMessage"
                                                style="display:none; color: red; margin-top: 10px;">
                                                Total liters
                                                exceed
                                                available stock!</div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>




                        <div id="dailyHomeDelivery" style="display: none" class="shadow-lg p-4 rounded-lg bg-light">

                            <div class="row">
                                <div class="col-12">

                                    <h4 class="mt-4 text-center text-white bg-secondary p-1">Daily Home Delivery
                                    </h4>
                                    <form action="{{ route('milk-sales.daily-customer') }}" method="POST"
                                        id="searchDailyCustomer">
                                        @csrf
                                        <div class="row p-3">

                                            <div class="col-lg-3 input-parent-div">
                                                <label class="input-label-div" for="customer_id">ক্রেতা</label>
                                                <select class="form-control input-div-height" name="customer_id"
                                                    id="customer_id">
                                                    <option value="all"
                                                        {{ old('customer_id', request('customer_id')) == 'all' ? 'selected' : '' }}
                                                        selected>
                                                        All
                                                    </option>

                                                    @foreach ($dailyCustomer as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ old('customer_id', request('customer_id')) == $item->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>



                                            <div class="col-lg-1 mb-3 d-flex align-items-end">
                                                <button class="btn btn-success btn-block">
                                                    <i class="fa fa-search"></i> সার্চ
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <div id="dailySalewarningMessage" style="display:none; color: red; margin-top: 10px;">
                                        No customer selected for sale!
                                    </div>
                                    @if ($dailyCustomer_data !== null)
                                        <form id="dailySaleForm">
                                            {{-- <form action="{{ route('save-multiple-sales') }}" id="form" method="POST"
                                        enctype="multipart/form-data"> --}}


                                            @csrf
                                            <table class="table table-bordered table-striped">
                                                <thead class="bg-info">
                                                    <tr>
                                                        <th># <input type="checkbox" name="all"
                                                                id="daily_sale_all_customer">
                                                        </th>
                                                        <th>ক্রেতা</th>
                                                        <th>দুধের পরিমাণ</th>
                                                        <th>মোট মূল্য</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="dailySaleBody">
                                                    @php
                                                        $totalPrice = 0;
                                                        $totalLiters = 0;
                                                        $finalPrice = 0;
                                                    @endphp
                                                    @foreach ($dailyCustomer_data as $item)
                                                        <tr>
                                                            <td><input type="checkbox" name="checked_customer[]"
                                                                    class="form-control" id="checked_customer"
                                                                    value="{{ $item->id }}"></td>
                                                            <td>{{ $item->name }}</td>
                                                            <td><input type="number" class="form-control"
                                                                    value="{{ $item->daily_delivery_amount }}"
                                                                    name="leter_amount[]" step="0.01">
                                                            </td>
                                                            {{-- <td><input type="number" class="form-control" id="milk_price" readonly
                                                                    value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}">
                                                            </td> --}}
                                                            @php
                                                                $totalLiters += $item->daily_delivery_amount;
                                                                $finalPrice +=
                                                                    $item->daily_delivery_amount *
                                                                    $item->distributionParty?->price;
                                                                $totalPrice =
                                                                    $item->daily_delivery_amount *
                                                                    $item->distributionParty?->price;
                                                            @endphp
                                                            <td><input type="number" readonly class="form-control"
                                                                    name="total_price[]" value="{{ $totalPrice }}">
                                                            </td>

                                                            <input type="hidden" value="6" name="party_type">
                                                            <input type="hidden"
                                                                value="{{ $item->distributionParty ? $item->distributionParty->price : '' }}"
                                                                name="milk_price">
                                                            <input type="hidden" id="hidden_date" name="date">
                                                            <input type="hidden" value="{{ $item->id }}"
                                                                name="name[]">

                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="2" class="text-right"><strong>Total
                                                                Liters:</strong></td>
                                                        <td><input type="number" readonly class="form-control"
                                                                id="totalLiters"></td>
                                                        <td><input type="number" readonly class="form-control"
                                                                id="totalPrice"></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <button type="submit" class="btn btn-success"
                                                id="dailySaleSubmitBtn">সংরক্ষণ
                                                করুন</button>
                                            <div id="dailySaleStockWarningMessage"
                                                style="display:none; color: red; margin-top: 10px;">
                                                Total liters
                                                exceed
                                                available stock!</div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $(document).on("input", "#CreditShopSaleBody input[name='leter_amount[]']", function() {
                let row = $(this).closest("tr");
                let milkPrice = parseFloat(row.find("input[name='milk_price']").val()) || 0;
                let amount = parseFloat($(this).val()) || 0;
                let totalPrice = milkPrice * amount;
                row.find("input[name='total_price[]']").val(totalPrice.toFixed(2));
            });
            $("#searchCreditShopSaleCustomer").submit(function(event) {
                event.preventDefault(); // Prevent default form submission
                let formData = $(this).serialize(); // Serialize form data
                $.ajax({
                    url: $(this).attr("action"), // Get form action dynamically
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    headers: {
                        "X-CSRF-TOKEN": $('input[name="_token"]').val() // CSRF Token
                    },
                    success: function(response) {
                        $("#CreditShopSaleBody").empty(); // Clear table
                        if (response.creditShopSaleCustomer_data.length === 0) {
                            $("#CreditShopSaleBody").append(
                                `<tr><td colspan="4" class="text-center">No data found</td></tr>`
                            );
                        } else {
                            $.each(response.creditShopSaleCustomer_data, function(index, item) {
                                let totalPrice = item.daily_delivery_amount * (item
                                    .distribution_party.price || 0);
                                let row = `
                        <tr>
                            <td><input type="checkbox" name="checked_customer[]" class="form-control" value="${item.id}"></td>
                            <td>${item.name}</td>
                            <td><input type="number" class="form-control" name="leter_amount[]" value="${item.daily_delivery_amount}" step="0.01"></td>
                            <td><input type="number" readonly class="form-control" name="total_price[]" value="${totalPrice}"></td>
                            <input type="hidden" value="4" name="party_type">
                                                            <input type="hidden"
                                                                value="${item.distribution_party.price || 0}"
                                                                name="milk_price">

                                                <input type="hidden" value="${item.id}"
                                                                name="name[]">
                        </tr>`;
                                $("#CreditShopSaleBody").append(row);
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: ", error);
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on("input", "#CreditWholeSaleBody input[name='leter_amount[]']", function() {
                let row = $(this).closest("tr");
                let milkPrice = parseFloat(row.find("input[name='milk_price']").val()) || 0;
                let amount = parseFloat($(this).val()) || 0;
                let totalPrice = milkPrice * amount;

                row.find("input[name='total_price[]']").val(totalPrice.toFixed(2));
            });
            $("#searchCreditWholeSaleCustomer").submit(function(event) {
                event.preventDefault(); // Prevent default form submission

                let formData = $(this).serialize(); // Serialize form data

                $.ajax({
                    url: $(this).attr("action"), // Get form action dynamically
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    headers: {
                        "X-CSRF-TOKEN": $('input[name="_token"]').val() // CSRF Token
                    },
                    success: function(response) {
                        $("#CreditWholeSaleBody").empty(); // Clear table
                        if (response.creditWholeSaleCustomer_data.length === 0) {
                            $("#CreditWholeSaleBody").append(
                                `<tr><td colspan="4" class="text-center">No data found</td></tr>`
                            );
                        } else {
                            $.each(response.creditWholeSaleCustomer_data, function(index,
                                item) {
                                let totalPrice = item.daily_delivery_amount * (item
                                    .distribution_party.price || 0);
                                let row = `
                        <tr>
                            <td><input type="checkbox" name="checked_customer[]" class="form-control" value="${item.id}"></td>
                            <td>${item.name}</td>
                            <td><input type="number" class="form-control" name="leter_amount[]" value="${item.daily_delivery_amount}" step="0.01"></td>
                            <td><input type="number" readonly class="form-control" name="total_price[]" value="${totalPrice}"></td>
                            <input type="hidden" value="5" name="party_type">
                            <input type="hidden" value="${item.distribution_party.price || 0}" name="milk_price">
                            <input type="hidden" value="${item.id}" name="name[]">
                        </tr>`;
                                $("#CreditWholeSaleBody").append(row);
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: ", error);
                    }
                });
            });
        });
    </script>

    {{-- daily home delivery --}}
    <script>
        $(document).ready(function() {
            $(document).on("input", "#dailySaleBody input[name='leter_amount[]']", function() {
                let row = $(this).closest("tr");
                let milkPrice = parseFloat(row.find("input[name='milk_price']").val()) || 0;
                let amount = parseFloat($(this).val()) || 0;
                let totalPrice = milkPrice * amount;

                row.find("input[name='total_price[]']").val(totalPrice.toFixed(2));

                calculateTotals();
            });

            function calculateTotals() {
                let totalLiters = 0;
                let totalPrice = 0;
                // Loop through all the rows and calculate total liters and total price for checked customers
                $("#dailySaleBody tr").each(function() {
                    let checkbox = $(this).find("input[name='checked_customer[]']");

                    if (checkbox.prop("checked")) { // Check if the checkbox is selected
                        let liters = parseFloat($(this).find("input[name='leter_amount[]']").val()) || 0;
                        let price = parseFloat($(this).find("input[name='total_price[]']").val()) || 0;

                        totalLiters += liters;
                        totalPrice += price;
                    }
                });
                // Update the totals in the footer
                $("#totalLiters").val(totalLiters.toFixed(2));
                $("#totalPrice").val(totalPrice.toFixed(2));
            }


            $("#searchDailyCustomer").submit(function(event) {
                event.preventDefault(); // Prevent default form submission

                let formData = $(this).serialize(); // Serialize form data

                $.ajax({
                    url: $(this).attr("action"), // Get form action dynamically
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    headers: {
                        "X-CSRF-TOKEN": $('input[name="_token"]').val() // CSRF Token
                    },
                    success: function(response) {
                        $("#dailySaleBody").empty(); // Clear table

                        if (response.dailyCustomer_data.length === 0) {
                            $("#dailySaleBody").append(
                                `<tr><td colspan="4" class="text-center">No data found</td></tr>`
                            );
                        } else {
                            $.each(response.dailyCustomer_data, function(index,
                                item) {

                                let totalPrice = item.daily_delivery_amount * (item
                                    .distribution_party.price || 0);
                                let row = `
                            <tr>
                                <td><input type="checkbox" name="checked_customer[]" class="form-control" value="${item.id}"></td>
                                <td>${item.name}</td>
                                <td><input type="number" class="form-control" name="leter_amount[]" value="${item.daily_delivery_amount}" step="0.01"></td>
                                <td><input type="number" readonly class="form-control" name="total_price[]" value="${totalPrice}"></td>
                                <input type="hidden" value="6" name="party_type">
                                <input type="hidden" value="${item.distribution_party.price || 0}" name="milk_price">
                                <input type="hidden" value="${item.id}" name="name[]">
                            </tr>`;
                                $("#dailySaleBody").append(row);
                            });
                            calculateTotals();
                        }

                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: ", error);
                    }
                });
            });
        });
    </script>
    <script>
        let totalStock = {{ $total_stock }};
        $(document).ready(function() {
            function checkDailySaleTotalLiters() {
                let totalLiters = 0;
                $("#dailySaleBody input[name='checked_customer[]']:checked").each(function() {
                    let row = $(this).closest("tr");
                    let liters = parseFloat(row.find("input[name='leter_amount[]']")
                        .val()) || 0;
                    totalLiters += liters;
                });
                if (totalLiters > totalStock || totalStock < 0) {
                    $('#dailySaleSubmitBtn').prop('disabled', true);
                    $('#dailySaleStockWarningMessage').show();
                } else {
                    $('#dailySaleSubmitBtn').prop('disabled', false);
                    $('#dailySaleStockWarningMessage').hide();
                }
            }
            $(document).on("change", "#dailySaleBody  input[name='checked_customer[]']", function() {
                checkDailySaleTotalLiters(); // Recalculate total liters whenever a checkbox is toggled
                calculateTotals();
            });
            $(document).on("input", "#dailySaleBody  input[name='leter_amount[]']", function() {
                checkDailySaleTotalLiters();
            });
            $(document).on('change', '#daily_sale_all_customer', function() {
                if (this.checked) {
                    $("#dailySaleBody  input[name='checked_customer[]']").prop("checked", true);
                } else {
                    $("#dailySaleBody  input[name='checked_customer[]']").prop("checked", false);
                }
                checkDailySaleTotalLiters(); // Recalculate after changing the checkboxes
                calculateTotals();
            })

            function calculateTotals() {
                let totalLiters = 0;
                let totalPrice = 0;
                // Loop through all the rows and calculate total liters and total price for checked customers
                $("#dailySaleBody tr").each(function() {
                    let checkbox = $(this).find("input[name='checked_customer[]']");

                    if (checkbox.prop("checked")) { // Check if the checkbox is selected
                        let liters = parseFloat($(this).find("input[name='leter_amount[]']").val()) || 0;
                        let price = parseFloat($(this).find("input[name='total_price[]']").val()) || 0;

                        totalLiters += liters;
                        totalPrice += price;
                    }
                });
                // Update the totals in the footer
                $("#totalLiters").val(totalLiters.toFixed(2));
                $("#totalPrice").val(totalPrice.toFixed(2));
            }


            // whole sale leter
            function checkWholeTotalLiters() {
                let totalLiters = 0;
                $("#CreditWholeSaleBody input[name='checked_customer[]']:checked").each(function() {
                    let row = $(this).closest("tr");
                    let liters = parseFloat(row.find("input[name='leter_amount[]']")
                        .val()) || 0;

                    totalLiters += liters;
                });
                if (totalLiters > totalStock) {
                    $('#wholeSaleSubmitBtn').prop('disabled', true);
                    $('#wholeSaleStockWarningMessage').show();
                } else {
                    $('#wholeSaleSubmitBtn').prop('disabled', false);
                    $('#wholeSaleStockWarningMessage').hide();
                }
            }
            $(document).on("change", "#CreditWholeSaleBody input[name='checked_customer[]']", function() {
                checkWholeTotalLiters(); // Recalculate total liters whenever a checkbox is toggled
            });
            $(document).on("input", "#CreditWholeSaleBody input[name='leter_amount[]']", function() {
                checkWholeTotalLiters();
            });
            $(document).on('change', '#whold_sale_all_customer', function() {
                if (this.checked) {
                    $("#CreditWholeSaleBody input[name='checked_customer[]']").prop("checked", true);
                } else {
                    $("#CreditWholeSaleBody input[name='checked_customer[]']").prop("checked", false);
                }
                checkWholeTotalLiters(); // Recalculate after changing the checkboxes
            })

            // Credit Sale Shop
            function checkTotalLiters() {
                let totalLiters = 0;
                $("#CreditShopSaleBody input[name='checked_customer[]']:checked").each(function() {
                    let row = $(this).closest("tr");
                    let liters = parseFloat(row.find("input[name='leter_amount[]']")
                        .val()) || 0;
                    totalLiters += liters;
                });
                if (totalLiters > totalStock || totalStock < 0) {
                    $('#submitBtn').prop('disabled', true);
                    $('#creditShopSalewarningMessage').show();
                } else {
                    $('#submitBtn').prop('disabled', false);
                    $('#creditShopSalewarningMessage').hide();
                }
            }

            $(document).on("change", "#CreditShopSaleBody input[name='checked_customer[]']", function() {
                checkTotalLiters(); // Recalculate total liters whenever a checkbox is toggled
            });
            $(document).on("input", "#CreditShopSaleBody input[name='leter_amount[]']", function() {
                checkTotalLiters();
            });

            $(document).on('change', '#all_customer', function() {
                if (this.checked) {
                    $("#CreditShopSaleBody input[name='checked_customer[]']").prop("checked", true);
                } else {
                    $("#CreditShopSaleBody input[name='checked_customer[]']").prop("checked", false);
                }
                checkTotalLiters(); // Recalculate after changing the checkboxes
            })
            checkDailySaleTotalLiters();
            checkTotalLiters();
            checkWholeTotalLiters();
        });
    </script>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#dailySaleForm').on('submit', function(e) {
                e.preventDefault();
                if ($("#dailySaleForm input[name='checked_customer[]']:checked").length === 0) {
                    $('#dailySalewarningMessage').text('কোনো ক্রেতা নির্বাচন করা হয়নি!')
                        .show()
                        .delay(3000) // Wait for 3 seconds
                        .fadeOut();
                    return;
                } else {
                    $('#dailySalewarningMessage').hide();
                }

                let formData = new FormData();

                // Get the value of the hidden date field
                let hiddenDate = $("#payment-date").val();
                formData.append("date", hiddenDate);

                // Loop through the checked checkboxes and append their values to FormData
                $("#dailySaleForm input[name='checked_customer[]']:checked").each(function() {
                    let row = $(this).closest('tr');
                    let literAmount = parseFloat(row.find('input[name="leter_amount[]"]').val()) ||
                        0;
                    totalStock -= literAmount;
                    // Append the data of each checked customer to formData
                    formData.append("checked_customer[]", $(this).val());
                    formData.append("leter_amount[]", row.find('input[name="leter_amount[]"]')
                        .val());
                    formData.append("total_price[]", row.find('input[name="total_price[]"]').val());
                    formData.append("milk_price", row.find('input[name="milk_price"]').val());
                    formData.append("name[]", row.find('input[name="name[]"]').val());
                    formData.append("party_type", row.find('input[name="party_type"]').val());
                });

                // Now send the form data via AJAX
                $.ajax({
                    url: "{{ route('save-multiple-sales') }}", // Laravel route
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        // Optional: Disable submit button or show loading indicator
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').text('সফলভাবে সংরক্ষণ করা হয়েছে!');
                            $('#successModal').modal('show');
                            $('#dailySaleForm')[0].reset(); // Reset the form
                            $('#addProductBtn').trigger('click');
                        } else {
                            alert('Failed to save data!');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                        console.error(xhr.responseText); // Log error to console
                    }
                });
            });

            $('#creditWholeShopForm').on('submit', function(e) {
                e.preventDefault();
                if ($("#creditWholeShopForm input[name='checked_customer[]']:checked").length === 0) {
                    $('#wholeSalewarningMessage').text('কোনো ক্রেতা নির্বাচন করা হয়নি!')
                        .show()
                        .delay(3000) // Wait for 3 seconds
                        .fadeOut();
                    return;
                } else {
                    $('#wholeSalewarningMessage').hide();
                }

                let formData = new FormData();

                // Get the value of the hidden date field
                let hiddenDate = $("#payment-date").val();
                formData.append("date", hiddenDate);

                // Loop through the checked checkboxes and append their values to FormData
                $("#creditWholeShopForm input[name='checked_customer[]']:checked").each(function() {
                    let row = $(this).closest('tr');
                    let literAmount = parseFloat(row.find('input[name="leter_amount[]"]').val()) ||
                        0;
                    totalStock -= literAmount;
                    // Append the data of each checked customer to formData
                    formData.append("checked_customer[]", $(this).val());
                    formData.append("leter_amount[]", row.find('input[name="leter_amount[]"]')
                        .val());
                    formData.append("total_price[]", row.find('input[name="total_price[]"]').val());
                    formData.append("milk_price", row.find('input[name="milk_price"]').val());
                    formData.append("name[]", row.find('input[name="name[]"]').val());
                    formData.append("party_type", row.find('input[name="party_type"]').val());


                });

                // Now send the form data via AJAX
                $.ajax({
                    url: "{{ route('save-multiple-sales') }}", // Laravel route
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        // Optional: Disable submit button or show loading indicator
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').text('সফলভাবে সংরক্ষণ করা হয়েছে!');
                            $('#successModal').modal('show');
                            $('#creditWholeShopForm')[0].reset(); // Reset the form
                            $('#addProductBtn').trigger('click');
                        } else {
                            alert('Failed to save data!');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                        console.error(xhr.responseText); // Log error to console
                    }
                });
            });
            $('#creditSaleShopForm').on('submit', function(e) {
                e.preventDefault();
                if ($("#creditSaleShopForm input[name='checked_customer[]']:checked").length === 0) {
                    $('#warningMessage').text('কোনো ক্রেতা নির্বাচন করা হয়নি!')
                        .show()
                        .delay(3000) // Wait for 3 seconds
                        .fadeOut();
                    return;
                } else {
                    $('#warningMessage').hide();
                }
                let formData = new FormData();

                // Get the value of the hidden date field
                let hiddenDate = $("#payment-date").val();
                formData.append("date", hiddenDate);

                // Loop through the checked checkboxes and append their values to FormData
                $("#creditSaleShopForm input[name='checked_customer[]']:checked").each(function() {
                    let row = $(this).closest('tr');
                    let literAmount = parseFloat(row.find('input[name="leter_amount[]"]').val()) ||
                        0;
                    totalStock -= literAmount;
                    // Append the data of each checked customer to formData
                    formData.append("checked_customer[]", $(this).val());
                    formData.append("leter_amount[]", row.find('input[name="leter_amount[]"]')
                        .val());
                    formData.append("total_price[]", row.find('input[name="total_price[]"]').val());
                    formData.append("milk_price", row.find('input[name="milk_price"]').val());
                    formData.append("name[]", row.find('input[name="name[]"]').val());
                    formData.append("party_type", row.find('input[name="party_type"]').val());
                });

                // Now send the form data via AJAX
                $.ajax({
                    url: "{{ route('save-multiple-sales') }}", // Laravel route
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        // Optional: Disable submit button or show loading indicator
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').text('সফলভাবে সংরক্ষণ করা হয়েছে!');
                            $('#successModal').modal('show');
                            $('#creditSaleShopForm')[0].reset(); // Reset the form
                            $('#addProductBtn').trigger('click');
                        } else {
                            alert('Failed to save data!');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                        console.error(xhr.responseText); // Log error to console
                    }
                });
            });

            $('#bulkSaleForm').on('submit', function(e) {
                e.preventDefault(); // পেজ রিলোড বন্ধ করা

                let formData = new FormData(this); // ফর্মের সকল ডাটা সংগ্রহ করা
                formData.forEach((value, key) => {
                    if (key === 'liter[]') {
                        totalStock -= parseFloat(value) || 0;
                    }
                });
                $.ajax({
                    url: "{{ route('milk_sales.store') }}", // Laravel রুট
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {},
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').text('সফলভাবে সংরক্ষণ করা হয়েছে!');
                            $('#successModal').modal('show');
                            $('#firmCashSaleForm')[0].reset();
                            $('#bulkSaleForm')[0].reset(); // ফর্ম রিসেট করা
                            $('#addProductBtn').trigger('click');
                            let bulktableBody = $('#firmCashSaleBulkDiv-productDetailsBody');
                            bulktableBody.empty();
                        } else {
                            alert('Failed to save data!');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                        console.error(xhr.responseText); // কনসোলে এরর মেসেজ দেখাবে
                    }
                });
            });
            $('#firmCashSaleForm').on('submit', function(e) {
                e.preventDefault(); // পেজ রিলোড বন্ধ করা

                let formData = new FormData(this); // ফর্মের সকল ডাটা সংগ্রহ করা
                formData.forEach((value, key) => {
                    if (key === 'liter[]') {
                        totalStock -= parseFloat(value) || 0;
                    }
                });
                $.ajax({
                    url: "{{ route('milk_sales.store') }}", // Laravel রুট
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {

                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').text('সফলভাবে সংরক্ষণ করা হয়েছে!');
                            $('#successModal').modal('show');
                            $('#bulkSaleForm')[0].reset();
                            $('#firmCashSaleForm')[0].reset(); // ফর্ম রিসেট করা
                            $('#addProductBtn').trigger('click');
                            let tableBody = $('#firmCashSaleDiv-productDetailsBody');
                            tableBody.empty();
                        } else {
                            alert('Failed to save data!');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                        console.error(xhr.responseText); // কনসোলে এরর মেসেজ দেখাবে
                    }
                });
            });
            $('#cashSaleShopForm').on('submit', function(e) {
                e.preventDefault(); // পেজ রিলোড বন্ধ করা

                let formData = new FormData(this); // ফর্মের সকল ডাটা সংগ্রহ করা
                formData.forEach((value, key) => {
                    if (key === 'liter[]') {
                        totalStock -= parseFloat(value) || 0;
                    }
                });
                $.ajax({
                    url: "{{ route('milk_sales.store') }}", // Laravel রুট
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {

                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').text('সফলভাবে সংরক্ষণ করা হয়েছে!');
                            $('#successModal').modal('show');
                            $('#bulkSaleForm')[0].reset();
                            $('#cashSaleShopForm')[0].reset();
                            $('#firmCashSaleForm')[0].reset();
                            $('#addProductBtn').trigger('click');
                            let tableBody = $('#cashSaleShopFormDiv-productDetailsBody');

                            tableBody.empty();
                        } else {
                            alert('Failed to save data!');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                        console.error(xhr.responseText); // কনসোলে এরর মেসেজ দেখাবে
                    }
                });
            });
            $('#wholeSellCashForm').on('submit', function(e) {
                e.preventDefault(); // পেজ রিলোড বন্ধ করা

                let formData = new FormData(this); // ফর্মের সকল ডাটা সংগ্রহ করা
                formData.forEach((value, key) => {
                    if (key === 'liter[]') {
                        totalStock -= parseFloat(value) || 0;
                    }
                });
                $.ajax({
                    url: "{{ route('milk_sales.store') }}", // Laravel রুট
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {

                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').text('সফলভাবে সংরক্ষণ করা হয়েছে!');
                            $('#successModal').modal('show');
                            $('#bulkSaleForm')[0].reset();
                            $('#wholeSellCashForm')[0].reset();
                            $('#firmCashSaleForm')[0].reset();
                            $('#addProductBtn').trigger('click');
                            let tableBody = $('#wholeSellCashFormDiv-productDetailsBody');
                            tableBody.empty();
                        } else {
                            alert('Failed to save data!');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong!');
                        console.error(xhr.responseText); // কনসোলে এরর মেসেজ দেখাবে
                    }
                });
            });
        });
    </script>
    <script>
        let rowIndex = 1;



        $(document).ready(function() {
            let rowIndex = 1;


            $('#addProductBtn').on('click', function() {
                let tableBody = $('#firmCashSaleDiv-productDetailsBody');
                let bulktableBody = $('#firmCashSaleBulkDiv-productDetailsBody');
                let cashSaleShopBody = $('#cashSaleShopFormDiv-productDetailsBody');
                let wholeSellCashBody = $('#wholeSellCashFormDiv-productDetailsBody');
                tableBody.empty();
                bulktableBody.empty();
                cashSaleShopBody.empty();
                wholeSellCashBody.empty();
                // alert('hi');

                let firmCashSaleDiv = $('#firmCashSaleDiv');
                let productSelect = $('#product_items_id');
                let partySelect = $('#distribution_party_id_customer');
                let partyid = $('#distribution_party_id_customer').val();
                let newPartySelect = $('#new_distribution_party_id_customer');
                let selectedCustomer = $("#customer_type_id").val();
                let selectedDistribution = parseInt($("#distribution_party_id_customer").val());
                let newCustomer = $("#customer_name").val();


                if (partyid == 'all') {

                    $('#firmCashSaleForm').show();
                    $('#firmCashSaleDiv').show();
                    $('#firmCashSaleBulkDiv').show();
                    $('#bulkSaleForm').show();
                    $('#cashSaleShopForm').show();
                    $('#cashSaleShopFormDiv').show();
                    $('#wholeSellCashForm').show();
                    $('#wholeSellCashFormDiv').show();
                    $('#bulk-sale').show();
                    $('#credit-whole-sale').show();
                    $('#dailyHomeDelivery').show();
                } else if (partyid == 1) {
                    $('#firmCashSaleDiv').show();
                    $('#firmCashSaleForm').show();
                    $('#firmCashSaleBulkDiv').hide();
                    $('#bulkSaleForm').hide();
                    $('#cashSaleShopForm').hide();
                    $('#cashSaleShopFormDiv').hide();
                    $('#wholeSellCashForm').hide();
                    $('#wholeSellCashFormDiv').hide();
                    $('#bulk-sale').hide();
                    $('#credit-whole-sale').hide();
                    $('#dailyHomeDelivery').hide();
                } else if (partyid == 2) {
                    $('#firmCashSaleBulkDiv').show();
                    $('#bulkSaleForm').show();
                    $('#firmCashSaleForm').hide();
                    $('#firmCashSaleDiv').hide();
                    $('#cashSaleShopForm').hide();
                    $('#cashSaleShopFormDiv').hide();
                    $('#wholeSellCashForm').hide();
                    $('#wholeSellCashFormDiv').hide();
                    $('#bulk-sale').hide();
                    $('#credit-whole-sale').hide();
                    $('#dailyHomeDelivery').hide();
                } else if (partyid == 3) {
                    $('#cashSaleShopForm').show();
                    $('#cashSaleShopFormDiv').show();
                    $('#wholeSellCashForm').hide();
                    $('#wholeSellCashFormDiv').hide();
                    $('#firmCashSaleForm').hide();
                    $('#firmCashSaleDiv').hide();
                    $('#firmCashSaleBulkDiv').hide();
                    $('#bulkSaleForm').hide();
                    $('#bulk-sale').hide();
                    $('#credit-whole-sale').hide();
                    $('#dailyHomeDelivery').hide();
                } else if (partyid == 4) {
                    $('#bulk-sale').show();
                    $('#cashSaleShopForm').hide();
                    $('#cashSaleShopFormDiv').hide();
                    $('#wholeSellCashForm').show();
                    $('#wholeSellCashFormDiv').show();
                    $('#firmCashSaleForm').hide();
                    $('#firmCashSaleDiv').hide();
                    $('#firmCashSaleBulkDiv').hide();
                    $('#bulkSaleForm').hide();
                    $('#credit-whole-sale').hide();
                    $('#dailyHomeDelivery').hide();
                } else if (partyid == 5) {
                    $('#credit-whole-sale').show();
                    $('#bulk-sale').hide();
                    $('#cashSaleShopForm').hide();
                    $('#cashSaleShopFormDiv').hide();
                    $('#wholeSellCashForm').hide();
                    $('#wholeSellCashFormDiv').hide();
                    $('#firmCashSaleForm').hide();
                    $('#firmCashSaleDiv').hide();
                    $('#firmCashSaleBulkDiv').hide();
                    $('#bulkSaleForm').hide();
                    $('#dailyHomeDelivery').hide();
                } else if (partyid == 6) {
                    $('#dailyHomeDelivery').show();
                    $('#bulk-sale').hide();
                    $('#cashSaleShopForm').hide();
                    $('#cashSaleShopFormDiv').hide();
                    $('#wholeSellCashForm').hide();
                    $('#wholeSellCashFormDiv').hide();
                    $('#firmCashSaleForm').hide();
                    $('#firmCashSaleDiv').hide();
                    $('#firmCashSaleBulkDiv').hide();
                    $('#bulkSaleForm').hide();
                    $('#credit-whole-sale').hide();
                } else if (partyid == 7) {
                    $('#wholeSellCashForm').show();
                    $('#wholeSellCashFormDiv').show();
                    $('#cashSaleShopForm').hide();
                    $('#cashSaleShopFormDiv').hide();
                    $('#firmCashSaleForm').hide();
                    $('#firmCashSaleDiv').hide();
                    $('#firmCashSaleBulkDiv').hide();
                    $('#bulkSaleForm').hide();
                    $('#bulk-sale').hide();
                    $('#credit-whole-sale').hide();
                    $('#dailyHomeDelivery').hide();
                } else {
                    $('#firmCashSaleDiv').hide();
                }


                if (newPartySelect.val()) {
                    partySelect.val(newPartySelect.val());
                }

                let selectedProduct = productSelect.find(':selected');
                let selectedParty = partySelect.find(':selected');

                if (selectedProduct.val() && selectedParty.val()) {
                    const payment_date = $("#payment-date").val();
                    if (selectedParty.val() == 'all') {
                        // for farm cash sale
                        getMilkPrice(1, function(milkPrice) {
                            let productId = selectedProduct.data('id');
                            let productName = selectedProduct.data('name');
                            let partyPrice = parseFloat(milkPrice) || 0;

                            let existingProduct = $('#firmCashSaleDiv-productDetailsBody').find(
                                `input[name="product_id[]"][value="${productId}"]`
                            );
                            if (existingProduct.length > 0) {
                                alert("This product is already added in Firm Cash Sale list.");
                                return; // Don't add the same product again
                            }
                            let totalMilkStock = 0;
                            $.ajax({
                                url: '/get-total-stock', // Laravel route for fetching stock
                                type: 'GET',
                                data: {
                                    item_id: productId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    let totalMilkCollected = response.total_liter ||
                                        0; // Default to 0 if no data

                                    let tableBody = $(
                                        '#firmCashSaleDiv-productDetailsBody');

                                    // Remove "No Product" row if it exists
                                    $('#noProductRow').remove();

                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${rowIndex}</td>
                                        <td>${productName}</td>
                                        <td>
                                            <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                                value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                                value="${totalMilkCollected}" readonly>
                                        </td>
                                        <td>
                                            <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0.00" readonly>
                                        </td>
                                        <input type="hidden" name="product_id[]" value="${productId}">
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm removeProductBtn">
                                                <i class="fa fa-trash-alt"></i> Remove
                                            </button>
                                        </td>
                                           <input type="hidden" value="${1}" name="distribution_party_id">
                                         <input type="hidden" value="${payment_date}" name="date">
                                        <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">

                                           `;

                                    rowIndex++;
                                    tableBody.append(row);
                                    let newRow = tableBody.find('tr').last();
                                    let priceInput = newRow.find('.price-input');
                                    let literInput = newRow.find('.liter-input');
                                    let stockInput = newRow.find('.stock-input');
                                    let totalPriceInput = newRow.find(
                                        '.total-price-input');

                                    let updateTotalPrice = function() {
                                        let price = parseFloat(priceInput.val()) ||
                                            0;
                                        let liter = parseFloat(literInput.val()) ||
                                            0;

                                        // Update Total Price
                                        totalPriceInput.val((price * liter).toFixed(
                                            2));

                                        // Update Stock
                                        let remainingStock = totalMilkCollected -
                                            liter;
                                        stockInput.val(remainingStock >= 0 ?
                                            remainingStock.toFixed(
                                                2) : '0.00');

                                        if (remainingStock < 0) {
                                            alert("Insufficient stock!");
                                            literInput.val("0");
                                            stockInput.val(totalMilkCollected
                                                .toFixed(2));
                                        }
                                    };

                                    priceInput.on('input', updateTotalPrice);
                                    literInput.on('input', updateTotalPrice);

                                },
                                error: function() {
                                    alert('Failed to fetch stock data.');
                                }
                            });
                        });

                        // for farm cash sale bulk
                        getMilkPrice(2, function(milkPrice) {
                            let productId = selectedProduct.data('id');
                            let productName = selectedProduct.data('name');
                            let partyPrice = parseFloat(milkPrice) || 0;
                            let existingProduct = $('#firmCashSaleBulkDiv-productDetailsBody').find(
                                `input[name="product_id[]"][value="${productId}"]`
                            );

                            if (existingProduct.length > 0) {
                                alert("This product is already added Firm Cash Sale Bulk in list.");
                                return; // Don't add the same product again
                            }
                            $.ajax({
                                url: '/get-total-stock', // Laravel route for fetching stock
                                type: 'GET',
                                data: {
                                    item_id: productId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    let totalMilkCollected = response.total_liter ||
                                        0; // Default to 0 if no data

                                    let tableBody = $(
                                        '#firmCashSaleBulkDiv-productDetailsBody');

                                    // Remove "No Product" row if it exists
                                    $('#bulknoProductRow').remove();

                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${rowIndex}</td>
                                        <td>${productName}</td>
                                        <td>
                                            <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                                value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                                value="${totalMilkCollected}" readonly>
                                        </td>
                                        <td>
                                            <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0.00" readonly>
                                        </td>
                                        <input type="hidden" name="product_id[]" value="${productId}">
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm bulkRemoveProductBtn">
                                                <i class="fa fa-trash-alt"></i> Remove
                                            </button>
                                        </td>
                                        <input type="hidden" value="${payment_date}" name="date">
                                        <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">
                                        <input type="hidden" value="${2}" name="distribution_party_id">
                                    `;

                                    rowIndex++;
                                    tableBody.append(row);
                                    let newRow = tableBody.find('tr').last();
                                    let priceInput = newRow.find('.price-input');
                                    let literInput = newRow.find('.liter-input');
                                    let stockInput = newRow.find('.stock-input');
                                    let totalPriceInput = newRow.find(
                                        '.total-price-input');

                                    let updateTotalPrice = function() {
                                        let price = parseFloat(priceInput.val()) ||
                                            0;
                                        let liter = parseFloat(literInput.val()) ||
                                            0;

                                        // Update Total Price
                                        totalPriceInput.val((price * liter).toFixed(
                                            2));

                                        // Update Stock
                                        let remainingStock = totalMilkCollected -
                                            liter;
                                        stockInput.val(remainingStock >= 0 ?
                                            remainingStock.toFixed(
                                                2) : '0.00');

                                        if (remainingStock < 0) {
                                            alert("Insufficient stock!");
                                            literInput.val("0");
                                            stockInput.val(totalMilkCollected
                                                .toFixed(2));
                                        }
                                    };

                                    priceInput.on('input', updateTotalPrice);
                                    literInput.on('input', updateTotalPrice);

                                },
                                error: function() {
                                    alert('Failed to fetch stock data.');
                                }
                            });
                        });

                        getMilkPrice(3, function(milkPrice) {
                            let productId = selectedProduct.data('id');
                            let productName = selectedProduct.data('name');
                            let partyPrice = parseFloat(milkPrice) || 0;
                            let existingProduct = $('#cashSaleShopFormDiv-productDetailsBody').find(
                                `input[name="product_id[]"][value="${productId}"]`
                            );
                            if (existingProduct.length > 0) {
                                alert("This product is already added Cash Sale Shop in list.");
                                return; // Don't add the same product again
                            }

                            $.ajax({
                                url: '/get-total-stock', // Laravel route for fetching stock
                                type: 'GET',
                                data: {
                                    item_id: productId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    let totalMilkCollected = response.total_liter ||
                                        0; // Default to 0 if no data

                                    let tableBody = $(
                                        '#cashSaleShopFormDiv-productDetailsBody');

                                    // Remove "No Product" row if it exists
                                    $('#cashSaleShopnoProductRow').remove();

                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${rowIndex}</td>
                                        <td>${productName}</td>
                                        <td>
                                            <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                                value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                                value="${totalMilkCollected}" readonly>
                                        </td>
                                        <td>
                                            <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0.00" readonly>
                                        </td>
                                        <input type="hidden" name="product_id[]" value="${productId}">
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm cashShopSaleRemoveProductBtn">
                                                <i class="fa fa-trash-alt"></i> Remove
                                            </button>
                                        </td>
                                        <input type="hidden" value="${payment_date}" name="date">
                                        <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">
                                        <input type="hidden" value="${3}" name="distribution_party_id">
                                    `;

                                    rowIndex++;
                                    tableBody.append(row);
                                    let newRow = tableBody.find('tr').last();
                                    let priceInput = newRow.find('.price-input');
                                    let literInput = newRow.find('.liter-input');
                                    let stockInput = newRow.find('.stock-input');
                                    let totalPriceInput = newRow.find(
                                        '.total-price-input');

                                    let updateTotalPrice = function() {
                                        let price = parseFloat(priceInput.val()) ||
                                            0;
                                        let liter = parseFloat(literInput.val()) ||
                                            0;

                                        // Update Total Price
                                        totalPriceInput.val((price * liter).toFixed(
                                            2));

                                        // Update Stock
                                        let remainingStock = totalMilkCollected -
                                            liter;
                                        stockInput.val(remainingStock >= 0 ?
                                            remainingStock.toFixed(
                                                2) : '0.00');

                                        if (remainingStock < 0) {
                                            alert("Insufficient stock!");
                                            literInput.val("0");
                                            stockInput.val(totalMilkCollected
                                                .toFixed(2));
                                        }
                                    };
                                    priceInput.on('input', updateTotalPrice);
                                    literInput.on('input', updateTotalPrice);
                                },
                                error: function() {
                                    alert('Failed to fetch stock data.');
                                }
                            });
                        });
                        getMilkPrice(7, function(milkPrice) {
                            let productId = selectedProduct.data('id');
                            let productName = selectedProduct.data('name');
                            let partyPrice = parseFloat(milkPrice) || 0;
                            let existingProduct = $('#wholeSellCashFormDiv-productDetailsBody')
                                .find(
                                    `input[name="product_id[]"][value="${productId}"]`
                                );
                            if (existingProduct.length > 0) {
                                alert("This product is already added Cash Sale Shop in list.");
                                return; // Don't add the same product again
                            }

                            $.ajax({
                                url: '/get-total-stock', // Laravel route for fetching stock
                                type: 'GET',
                                data: {
                                    item_id: productId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    let totalMilkCollected = response.total_liter ||
                                        0; // Default to 0 if no data
                                    let tableBody = $(
                                        '#wholeSellCashFormDiv-productDetailsBody');
                                    // Remove "No Product" row if it exists
                                    $('#wholeSellCashnoProductRow').remove();
                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${rowIndex}</td>
                                        <td>${productName}</td>
                                        <td>
                                            <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                                value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0" min="0" step="0.01">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                                value="${totalMilkCollected}" readonly>
                                        </td>
                                        <td>
                                            <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                                placeholder="0.00" readonly>
                                        </td>
                                        <input type="hidden" name="product_id[]" value="${productId}">
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm wholeSellCashRemoveProductBtn">
                                                <i class="fa fa-trash-alt"></i> Remove
                                            </button>
                                        </td>
                                        <input type="hidden" value="${payment_date}" name="date">
                                        <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">
                                        <input type="hidden" value="${7}" name="distribution_party_id">
                                    `;
                                    rowIndex++;
                                    tableBody.append(row);
                                    let newRow = tableBody.find('tr').last();
                                    let priceInput = newRow.find('.price-input');
                                    let literInput = newRow.find('.liter-input');
                                    let stockInput = newRow.find('.stock-input');
                                    let totalPriceInput = newRow.find(
                                        '.total-price-input');

                                    let updateTotalPrice = function() {
                                        let price = parseFloat(priceInput.val()) ||
                                            0;
                                        let liter = parseFloat(literInput.val()) ||
                                            0;

                                        // Update Total Price
                                        totalPriceInput.val((price * liter).toFixed(
                                            2));

                                        // Update Stock
                                        let remainingStock = totalMilkCollected -
                                            liter;
                                        stockInput.val(remainingStock >= 0 ?
                                            remainingStock.toFixed(
                                                2) : '0.00');

                                        if (remainingStock < 0) {
                                            alert("Insufficient stock!");
                                            literInput.val("0");
                                            stockInput.val(totalMilkCollected
                                                .toFixed(2));
                                        }
                                    };

                                    priceInput.on('input', updateTotalPrice);
                                    literInput.on('input', updateTotalPrice);

                                },
                                error: function() {
                                    alert('Failed to fetch stock data.');
                                }
                            });
                        });

                    } else if (selectedParty.val() == 1) {
                        let productId = selectedProduct.data('id');
                        let productName = selectedProduct.data('name');
                        let partyPrice = parseFloat(selectedParty.data('price')) || 0;
                        let existingProduct = $('#firmCashSaleDiv-productDetailsBody').find(
                            `input[name="product_id[]"][value="${productId}"]`
                        );
                        if (existingProduct.length > 0) {
                            alert("This product is already added in Firm Cash Sale list.");
                            return; // Don't add the same product again
                        }

                        // Fetch total stock from database
                        $.ajax({
                            url: '/get-total-stock', // Laravel route for fetching stock
                            type: 'GET',
                            data: {
                                item_id: productId
                            },
                            dataType: 'json',
                            success: function(response) {
                                let totalMilkCollected = response.total_liter ||
                                    0; // Default to 0 if no data

                                let tableBody = $('#firmCashSaleDiv-productDetailsBody');

                                // Remove "No Product" row if it exists
                                $('#noProductRow').remove();

                                const row = document.createElement('tr');
                                row.innerHTML = `
                                    <td>${rowIndex}</td>
                                    <td>${productName}</td>
                                    <td>
                                        <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                            value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                            value="${totalMilkCollected}" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0.00" readonly>
                                    </td>
                                    <input type="hidden" name="product_id[]" value="${productId}">
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm removeProductBtn">
                                            <i class="fa fa-trash-alt"></i> Remove
                                        </button>
                                    </td>
                                    <input type="hidden" value="${payment_date}" name="date">
                                    <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">
                                    <input type="hidden" value="${selectedParty.val()}" name="distribution_party_id">
                                `;

                                rowIndex++;
                                tableBody.append(row);
                                let newRow = tableBody.find('tr').last();
                                let priceInput = newRow.find('.price-input');
                                let literInput = newRow.find('.liter-input');
                                let stockInput = newRow.find('.stock-input');
                                let totalPriceInput = newRow.find('.total-price-input');

                                let updateTotalPrice = function() {
                                    let price = parseFloat(priceInput.val()) || 0;
                                    let liter = parseFloat(literInput.val()) || 0;

                                    // Update Total Price
                                    totalPriceInput.val((price * liter).toFixed(2));

                                    // Update Stock
                                    let remainingStock = totalMilkCollected - liter;
                                    stockInput.val(remainingStock >= 0 ? remainingStock
                                        .toFixed(
                                            2) : '0.00');

                                    if (remainingStock < 0) {
                                        alert("Insufficient stock!");
                                        literInput.val("0");
                                        stockInput.val(totalMilkCollected.toFixed(2));
                                    }
                                };

                                priceInput.on('input', updateTotalPrice);
                                literInput.on('input', updateTotalPrice);

                            },
                            error: function() {
                                alert('Failed to fetch stock data.');
                            }
                        });
                    } else if (selectedParty.val() == 2) {
                        let productId = selectedProduct.data('id');
                        let productName = selectedProduct.data('name');
                        let partyPrice = parseFloat(selectedParty.data('price')) || 0;
                        let existingProduct = $('#firmCashSaleBulkDiv-productDetailsBody').find(
                            `input[name="product_id[]"][value="${productId}"]`
                        );
                        if (existingProduct.length > 0) {
                            alert("This product is already added in Firm Cash Sale Bulk list.");
                            return; // Don't add the same product again
                        }

                        // Fetch total stock from database
                        $.ajax({
                            url: '/get-total-stock', // Laravel route for fetching stock
                            type: 'GET',
                            data: {
                                item_id: productId
                            },
                            dataType: 'json',
                            success: function(response) {
                                let totalMilkCollected = response.total_liter ||
                                    0; // Default to 0 if no data

                                let tableBody = $('#firmCashSaleBulkDiv-productDetailsBody');

                                // Remove "No Product" row if it exists
                                $('#bulknoProductRow').remove();

                                const row = document.createElement('tr');
                                row.innerHTML = `
                                    <td>${rowIndex}</td>
                                    <td>${productName}</td>
                                    <td>
                                        <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                            value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                            value="${totalMilkCollected}" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0.00" readonly>
                                    </td>
                                    <input type="hidden" name="product_id[]" value="${productId}">
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm  bulkRemoveProductBtn">
                                            <i class="fa fa-trash-alt"></i> Remove
                                        </button>
                                    </td>
                                      <input type="hidden" value="${payment_date}" name="date">
                                        <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">
                                          <input type="hidden" value="${selectedParty.val()}" name="distribution_party_id">
                                `;

                                rowIndex++;
                                tableBody.append(row);
                                let newRow = tableBody.find('tr').last();
                                let priceInput = newRow.find('.price-input');
                                let literInput = newRow.find('.liter-input');
                                let stockInput = newRow.find('.stock-input');
                                let totalPriceInput = newRow.find('.total-price-input');

                                let updateTotalPrice = function() {
                                    let price = parseFloat(priceInput.val()) || 0;
                                    let liter = parseFloat(literInput.val()) || 0;

                                    // Update Total Price
                                    totalPriceInput.val((price * liter).toFixed(2));

                                    // Update Stock
                                    let remainingStock = totalMilkCollected - liter;
                                    stockInput.val(remainingStock >= 0 ? remainingStock
                                        .toFixed(
                                            2) : '0.00');

                                    if (remainingStock < 0) {
                                        alert("Insufficient stock!");
                                        literInput.val("0");
                                        stockInput.val(totalMilkCollected.toFixed(2));
                                    }
                                };

                                priceInput.on('input', updateTotalPrice);
                                literInput.on('input', updateTotalPrice);

                            },
                            error: function() {
                                alert('Failed to fetch stock data.');
                            }
                        });
                    } else if (selectedParty.val() == 3) {
                        let productId = selectedProduct.data('id');
                        let productName = selectedProduct.data('name');
                        let partyPrice = parseFloat(selectedParty.data('price')) || 0;
                        let existingProduct = $('#cashSaleShopFormDiv-productDetailsBody').find(
                            `input[name="product_id[]"][value="${productId}"]`
                        );
                        if (existingProduct.length > 0) {
                            alert("This product is already added in Cash Sale Shop list.");
                            return; // Don't add the same product again
                        }

                        // Fetch total stock from database
                        $.ajax({
                            url: '/get-total-stock', // Laravel route for fetching stock
                            type: 'GET',
                            data: {
                                item_id: productId
                            },
                            dataType: 'json',
                            success: function(response) {
                                let totalMilkCollected = response.total_liter ||
                                    0; // Default to 0 if no data

                                let tableBody = $('#cashSaleShopFormDiv-productDetailsBody');

                                // Remove "No Product" row if it exists
                                $('#cashSaleShopnoProductRow').remove();
                                const row = document.createElement('tr');
                                row.innerHTML = `
                                    <td>${rowIndex}</td>
                                    <td>${productName}</td>
                                    <td>
                                        <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                            value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                            value="${totalMilkCollected}" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0.00" readonly>
                                    </td>
                                    <input type="hidden" name="product_id[]" value="${productId}">
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm removeProductBtn">
                                            <i class="fa fa-trash-alt"></i> Remove
                                        </button>
                                    </td>
                                      <input type="hidden" value="${payment_date}" name="date">
                                        <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">
                                        <input type="hidden" value="${selectedParty.val()}" name="distribution_party_id">
                                `;

                                rowIndex++;
                                tableBody.append(row);
                                let newRow = tableBody.find('tr').last();
                                let priceInput = newRow.find('.price-input');
                                let literInput = newRow.find('.liter-input');
                                let stockInput = newRow.find('.stock-input');
                                let totalPriceInput = newRow.find('.total-price-input');

                                let updateTotalPrice = function() {
                                    let price = parseFloat(priceInput.val()) || 0;
                                    let liter = parseFloat(literInput.val()) || 0;

                                    // Update Total Price
                                    totalPriceInput.val((price * liter).toFixed(2));

                                    // Update Stock
                                    let remainingStock = totalMilkCollected - liter;
                                    stockInput.val(remainingStock >= 0 ? remainingStock
                                        .toFixed(
                                            2) : '0.00');

                                    if (remainingStock < 0) {
                                        alert("Insufficient stock!");
                                        literInput.val("0");
                                        stockInput.val(totalMilkCollected.toFixed(2));
                                    }
                                };

                                priceInput.on('input', updateTotalPrice);
                                literInput.on('input', updateTotalPrice);

                            },
                            error: function() {
                                alert('Failed to fetch stock data.');
                            }
                        });
                    } else if (selectedParty.val() == 7) {
                        let productId = selectedProduct.data('id');
                        let productName = selectedProduct.data('name');
                        let partyPrice = parseFloat(selectedParty.data('price')) || 0;
                        let existingProduct = $('#wholeSellCashFormDiv-productDetailsBody').find(
                            `input[name="product_id[]"][value="${productId}"]`
                        );
                        if (existingProduct.length > 0) {
                            alert("This product is already added in Cash Sale Shop list.");
                            return; // Don't add the same product again
                        }

                        // Fetch total stock from database
                        $.ajax({
                            url: '/get-total-stock', // Laravel route for fetching stock
                            type: 'GET',
                            data: {
                                item_id: productId
                            },
                            dataType: 'json',
                            success: function(response) {
                                let totalMilkCollected = response.total_liter ||
                                    0; // Default to 0 if no data

                                let tableBody = $('#wholeSellCashFormDiv-productDetailsBody');

                                // Remove "No Product" row if it exists
                                $('#wholeSellCashnoProductRow').remove();

                                const row = document.createElement('tr');
                                row.innerHTML = `
                                    <td>${rowIndex}</td>
                                    <td>${productName}</td>
                                    <td>
                                        <input type="number" class="form-control price-input" style="max-width: 120px; height: 30px;"
                                            value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="liter[]" class="form-control liter-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0" min="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control stock-input" style="max-width: 120px; height: 30px;"
                                            value="${totalMilkCollected}" readonly>
                                    </td>
                                    <td>
                                        <input type="text" name="price[]"  class="form-control total-price-input" style="max-width: 120px; height: 30px;"
                                            placeholder="0.00" readonly>
                                    </td>
                                    <input type="hidden" name="product_id[]" value="${productId}">
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm removeProductBtn">
                                            <i class="fa fa-trash-alt"></i> Remove
                                        </button>
                                    </td>
                                      <input type="hidden" value="${payment_date}" name="date">
                                        <input type="hidden" value="${selectedProduct.val()}" name="product_items_id">
                                        <input type="hidden" value="${selectedParty.val()}" name="distribution_party_id">
                                `;

                                rowIndex++;
                                tableBody.append(row);
                                let newRow = tableBody.find('tr').last();
                                let priceInput = newRow.find('.price-input');
                                let literInput = newRow.find('.liter-input');
                                let stockInput = newRow.find('.stock-input');
                                let totalPriceInput = newRow.find('.total-price-input');

                                let updateTotalPrice = function() {
                                    let price = parseFloat(priceInput.val()) || 0;
                                    let liter = parseFloat(literInput.val()) || 0;

                                    // Update Total Price
                                    totalPriceInput.val((price * liter).toFixed(2));

                                    // Update Stock
                                    let remainingStock = totalMilkCollected - liter;
                                    stockInput.val(remainingStock >= 0 ? remainingStock
                                        .toFixed(
                                            2) : '0.00');

                                    if (remainingStock < 0) {
                                        alert("Insufficient stock!");
                                        literInput.val("0");
                                        stockInput.val(totalMilkCollected.toFixed(2));
                                    }
                                };

                                priceInput.on('input', updateTotalPrice);
                                literInput.on('input', updateTotalPrice);

                            },
                            error: function() {
                                alert('Failed to fetch stock data.');
                            }
                        });
                    }








                } else {
                    alert("Please select a product and a distribution party.");
                }
            });

        });

        function getMilkPrice(id, callback) {
            $.ajax({
                url: '/get-milk-price', // Laravel route for fetching stock
                type: 'GET',
                data: {
                    milk_id: id
                },
                dataType: 'json',
                success: function(response) {
                    callback(response.milk_price); // Callback ফাংশনের মাধ্যমে ভ্যালু ফেরত পাঠানো হচ্ছে
                },
                error: function() {
                    alert('Failed to fetch stock data.');
                    callback(null); // Error হলে null পাঠানো হচ্ছে
                }
            });
        }

        // Remove Product from Table
        document.getElementById('firmCashSaleDiv-productDetailsBody').addEventListener('click', function(event) {
            if (event.target && event.target.classList.contains('removeProductBtn')) {
                const row = event.target.closest('tr');
                row.remove();

                // Recalculate row indices
                const rows = document.querySelectorAll('#firmCashSaleDiv-productDetailsBody tr');
                rows.forEach((row, index) => {
                    row.cells[0].textContent = index + 1;
                });

                // Add "No Product" row if table is empty
                if (rows.length === 0) {
                    const tableBody = document.getElementById('firmCashSaleDiv-productDetailsBody');
                    const noProductRow = document.createElement('tr');
                    noProductRow.id = 'bulknoProductRow';
                    noProductRow.innerHTML = `
                    <td>1</td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted"><i class="fa fa-trash-alt"></i></span></td>
                `;
                    tableBody.appendChild(noProductRow);
                    rowIndex = 1;
                }

            }
        });

        document.getElementById('firmCashSaleBulkDiv-productDetailsBody').addEventListener('click', function(event) {

            if (event.target && event.target.classList.contains('bulkRemoveProductBtn')) {
                const row = event.target.closest('tr');
                row.remove();

                // Recalculate row indices
                const rows = document.querySelectorAll('#firmCashSaleBulkDiv-productDetailsBody tr');
                rows.forEach((row, index) => {
                    row.cells[0].textContent = index + 1;
                });

                // Add "No Product" row if table is empty
                if (rows.length === 0) {
                    const tableBody = document.getElementById('firmCashSaleBulkDiv-productDetailsBody');
                    const noProductRow = document.createElement('tr');
                    noProductRow.id = 'noProductRow';
                    noProductRow.innerHTML = `
                    <td>1</td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted"><i class="fa fa-trash-alt"></i></span></td>
                `;
                    tableBody.appendChild(noProductRow);
                    rowIndex = 1;
                }

            }
        });

        document.getElementById('cashSaleShopFormDiv-productDetailsBody').addEventListener('click', function(event) {


            if (event.target && event.target.classList.contains('cashShopSaleRemoveProductBtn')) {
                const row = event.target.closest('tr');
                row.remove();

                // Recalculate row indices
                const rows = document.querySelectorAll('#cashSaleShopFormDiv-productDetailsBody tr');
                rows.forEach((row, index) => {
                    row.cells[0].textContent = index + 1;
                });

                // Add "No Product" row if table is empty
                if (rows.length === 0) {
                    const tableBody = document.getElementById('cashSaleShopFormDiv-productDetailsBody');
                    const noProductRow = document.createElement('tr');
                    noProductRow.id = 'cashSaleShopnoProductRow';
                    noProductRow.innerHTML = `
                    <td>1</td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted"><i class="fa fa-trash-alt"></i></span></td>
                `;
                    tableBody.appendChild(noProductRow);
                    rowIndex = 1;
                }

            }
        });
        document.getElementById('wholeSellCashFormDiv-productDetailsBody').addEventListener('click', function(event) {


            if (event.target && event.target.classList.contains('wholeSellCashRemoveProductBtn')) {
                const row = event.target.closest('tr');
                row.remove();

                // Recalculate row indices
                const rows = document.querySelectorAll('#wholeSellCashFormDiv-productDetailsBody tr');
                rows.forEach((row, index) => {
                    row.cells[0].textContent = index + 1;
                });

                // Add "No Product" row if table is empty
                if (rows.length === 0) {
                    const tableBody = document.getElementById('wholeSellCashFormDiv-productDetailsBody');
                    const noProductRow = document.createElement('tr');
                    noProductRow.id = 'wholeSellCashnoProductRow';
                    noProductRow.innerHTML = `
        <td>1</td>
        <td><span class="text-muted">N/A</span></td>
        <td><span class="text-muted">N/A</span></td>
        <td><span class="text-muted">N/A</span></td>
        <td><span class="text-muted">N/A</span></td>
        <td><span class="text-muted">N/A</span></td>
        <td><span class="text-muted"><i class="fa fa-trash-alt"></i></span></td>
    `;
                    tableBody.appendChild(noProductRow);
                    rowIndex = 1;
                }

            }
        });
    </script>



    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "একটি নির্বাচন করুন",
                allowClear: true,
                width: '100%'
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $("#toggleNewCustomer").on("click", function() {

                let selectedPartyType = $("#distribution_party_id_customer").val();

                if (!selectedPartyType) {
                    alert("Please select a customer.");
                    return;
                }
                $("#newCustomerFields").show();
                $("#customer_type_id").prop("disabled", true);
                if (selectedPartyType == 3) {
                    $('.shop-field').show();
                } else {
                    $('.shop-field').hide();
                }
            });

            $("#closeNewCustomer").on("click", function() {
                $("#newCustomerFields").hide(); // Hide the new customer fields
                $("#customer_type_id").prop("disabled", false); // Make the Customer Type field editable
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $("#distribution_party_id_customer").on("change", function() {
                // Get the selected option text
                const selectedOptionText = $(this).val();

                // Check if the selected option matches "Shop Cash Sales"
                if (selectedOptionText == 3) {
                    $('.shop-field').show();
                } else {
                    $('.shop-field').hide();
                }
            });
            $("#customer_type_id").on("change", function() {
                const selectedOptionText = $(this).val();

                let toggleNewCustomer = $("#toggleNewCustomer");
                if (selectedOptionText !== '') {
                    toggleNewCustomer.prop('disabled', true); // Disable the select
                } else {
                    toggleNewCustomer.prop('disabled', false);
                }
            });

        });
    </script>





    @push('script_js')
        <!-- Select2 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

        <!-- jQuery (required by Select2) -->


        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    @endpush
@endsection
