@extends('layouts.app')
@section('content')
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #e6f7ff;
        margin: 0;
        padding: 0;
    }

    .container-voucher {
        /* width: 800px;
        margin: 50px auto; */
        padding: 20px;
        background-color: #89d8e6;
        /* border: 2px solid #000; */
        /* border-radius: 10px; */
    }

    .with-margin {
        margin-bottom: -8px !important;
    }

    .with-margin-address {
        margin-bottom: -1px !important;
    }

    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-section .logo img {
        height: 100px;
        width: auto;
    }

    .mr-6 {
        margin-right: 16.4rem !important;
    }

    .company-info {
        text-align: center;
    }

    .company-info h1 {
        font-size: 3rem !important;
        margin: 0;
    }

    .company-info h5 {
        font-size: 16px;
        margin: 0;
    }

    .company-info h6 {
        font-size: 14px;
        margin: 0;
    }

    .voucher-show-info {
        text-align: center;
    }

    .voucher-show-info h3 {
        font-size: 18px;
        margin: 0;
    }

    .voucher-show-info h5 {
        font-size: 14px;
        margin: 0;
    }

    .voucher-info {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
    }

    .details-section {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .dotted-container {
        display: flex;
        align-items: center;
        font-size: 14px;
        margin: 5px 0;
    }

    .dotted-line-voucher {
        flex-grow: 1;
        border-bottom: 1px dotted #000;
        margin-left: 10px;
        padding: 0 5px;
    }

    .details-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .details-table th,
    .details-table td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
    }

    .details-table th {
        background-color: #161616;
        color: #fff;
    }

    .amount-words {
        margin-top: 10px;
        font-size: 14px;
        font-weight: bold;
    }

    .footer-section {
        display: flex;
        justify-content: space-between;
        margin-top: 21px;
    }

    .footer-box {
        text-align: center;
        font-size: 14px;
        padding-top: 20px;
        /* border-top: 1px solid #000; */
        width: 18%;
    }

    .modal-body {
        background-color: #89d8e6 !important;
    }
</style>
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        পেমেন্ট লিস্ট 
                    </h3> 
                </div> <!-- /.card-body -->
                <div class="card-body p-3">
                    <form action="{{ route('supplier-payment-list') }}" method="get">
                    <div class="row pb-3">
                        {{-- <div class="col-lg-3">
                            <label for="Project">Project</label>
                            <select name="project_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($project_data as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="col-lg-3">
                            <label for="Project">সার্ভিস প্রোভাইডার</label>
                            <select name="supplier_id" class="form-control">
                                <option value="">একটি নির্বাচন করুন</option>
                                @foreach ($supplier_data as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label for="Project">ফান্ড</label>
                            <select name="fund_id" class="form-control">
                                <option value="">একটি নির্বাচন করুন</option>
                                @foreach ($fund_data as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label for="start_date">শুরুর তারিখ</label>
                            <input type="date" class="form-control" name="start_date"/>
                        </div>
                        <div class="col-lg-3">
                            <label for="start_date">
                                শেষ তারিখ</label>
                            <input type="date" class="form-control" name="end_date"/>
                        </div>
                        
                        <div class="col-lg-3 pt-2">
                            <label for="action">অ্যাকশান</label> <br/>
                            <button class="btn btn-success btn-block">
                                <i class="fa fa-search"></i> সার্চ
                            </button>
                        </div>
                    </div>
                    </form>
                    <div class="row">
                        <div class="col-12 text-right">
                            <a href="{{url('supplier-payment-print?supplier_id='.request()->get('supplier_id').'&fund_id='.request()->get('fund_id').'&start_date='.request()->get('start_date').'&end_date='.request()->get('end_date'))}}" target="_blank" class="btn btn-warning float-end m-2">
                                <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট 
                            </a>
                            <a href="{{url('supplier-payment-pdf?supplier_id='.request()->get('supplier_id').'&fund_id='.request()->get('fund_id').'&start_date='.request()->get('start_date').'&end_date='.request()->get('end_date'))}}" target="_blank" class="btn  btn-danger float-end m-2">
                                <i class="fas fa-file-pdf" aria-hidden="true"></i> পিডিএফ 
                            </a>
                        </div>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead class="bg-info">
                            <tr>
                                <th>আইডি</th>
                                <th>তারিখ</th>
                                <th>সার্ভিস প্রোভাইডার</th>
                                <th>ওয়ার্ক অর্ডার/পারচেজ</th>
                                <th>ফান্ড</th>
                                <th>পরিমাণ</th>
                                <th>ভিউ এবং প্রিন্ট</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                            @endphp
                            @foreach ($payments as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ date('d/m/Y',strtotime($item->payment_date)) }}</td>
                                <td>{{ $item->supplier->name }}</td>
                                <td>{{$item->bill ? $item->bill->invoice_no : ''}}</td>
                                <td>{{ $item->fund->name }}</td>
                                <td class="text-right">Tk. {{ $item->amount }}</td>
                                {{-- <td>
                                    @if ($item->payment_details->attachment != null)
                                        <a href="{{ asset('attachment/'.$item->payment_details->attachment)}}" target="_blank" class="btn btn-info">
                                                <i class="fa fa-download"></i>
                                        </a>
                                    @endif
                                </td> --}}
                                <td>
                                    <a data-toggle="modal" data-target="#view-modal-{{ $item['id'] }}"><i
                                            class="fa fa-eye pr-2 pl-2" style="color: rgb(78, 151, 78)"></i></a>
                                    <a href="{{ route('print-service-provider-debit-voucher', $item->id) }}" target="_blank"><i
                                            class="fa fa-print" style="color: rgb(28, 145, 199)"></i></a>
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="7" class="text-center">
                                    {{-- @if($item->payment_details->receiver_name){!!($item->payment_details->receiver_name != null)?'Receiver Name:'.$item->payment_details->receiver_name.'<br/>':''!!}@endif --}}
                                    {{-- @if($item->payment_details->mobile_no){!!($item->payment_details->mobile_no!=null)?'Receiver Mobile No:'.$item->payment_details->mobile_no.'<br/>':''!!}@endif
                                    @if($item->payment_details->check_number){!!($item->payment_details->check_number!=null)?'Check Number:'.$item->payment_details->check_number.'<br/>':''!!}@endif
                                    @if($item->payment_details->check_issue_date){!!($item->payment_details->check_issue_date!=null)?'Check Issue Date:'.date('d/m/Y',strtotime($item->payment_details->check_issue_date)).'<br/>':''!!}@endif
                                    @if($item->payment_details->bank_id){!!($item->payment_details->bank_id !=null)?'Bank Name:'.$item->payment_details->bank->name.'<br/>':''!!}@endif
                                    @if($item->payment_details->account_id){!!($item->payment_details->account_id!=null)?'Bank Account Name:'.$item->payment_details->account->account_no.'<br/>':''!!}@endif
                                    @if($item->payment_details->account_holder_name){!!($item->payment_details->account_holder_name!=null)?'Bank Holder Name:'.$item->payment_details->account_holder_name.'<br/>':''!!}@endif --}}

                                </td>
                            </tr>
                            @php
                                $total += $item->amount;
                            @endphp
                            @endforeach
                            <tr>
                                <th colspan="6">Total</th>
                                <th class="text-right">Tk. {{$total}}</th>
                            </tr>
                        </tbody>
                    </table>

                    <div class="row pt-3">
                        <div class="col-lg-12">
                            {{$payments->links();}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@foreach ($payments as $model)
@php
    // $detail_array = App\Models\IncomeDetails::where('income_id',$v_data->id)->get();
    $company_info = App\Models\Company::where(
        'id',
        $model->other_company_id ? $model->other_company_id : $model->company_id,
    )->first();
@endphp
<div class="modal fade" id="view-modal-{{ $model['id'] }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content custom-modal">
            <div class="d-flex justify-content-end">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-voucher">
                    <!-- Header Section -->
                    <div class="header-section">
                        <div class="logo ml-5">
                            <img src="{{ asset('upload_images/company_logo/' . $company_info->logo) }}"
                                alt="Logo">
                        </div>
                        <div class="company-info">
                            <h1>{{ $company_info->name }}</h1>
                            <h6 class="with-margin-address">{{ $company_info->address }}</h6>
                            <h6 class="with-margin-address">E-Mail: {{ $company_info->email }}, Phone:
                                {{ $company_info->phone }} </h6>
                        </div>
                        <div class="voucher-show-info">
                            <h5>Voucher No.:</h5>
                            <div
                                style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center;">
                                <h3 style="margin: 0; font-size: 16px;"><strong>{{ $model->voucher_no }}</strong>
                                </h3>
                            </div>
                            <div class="mt-1"
                                style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center; font-size: 15px;">
                                <p style="margin: 0;"><strong>Debit Voucher</strong></p>
                            </div>
                        </div>

                    </div>

                    <div class="voucher-info">
                        <div><strong><i class="fas fa-globe"
                                    style="margin-right: 5px;"></i>https://rental.softwaresale.xyz/</strong></div>
                        <div><input type="checkbox" {{ $model->payment_type == 'Cash' ? 'checked' : '' }}><strong>
                                Cash</strong>
                        </div>
                        <div><input type="checkbox" {{ $model->payment_type == 'Bank' ? 'checked' : '' }}><strong>
                                Bank</strong>
                        </div>
                        
                        <div><strong>Date: {{ date('d/m/Y', strtotime($model->payment_date)) }}</strong></div>
                    </div>
                    
                    <!-- Head of Accounts and Received From Section -->
                    <div class="details-section">
                        <div class="dotted-container"><strong>Service Name:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->bill)
                                    {{ $model->bill->service_name }}
                                @endif
                            </span>
                        </div>
                        {{-- <div class="dotted-container"><strong>Paid To:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->expense_by)
                                    {{ $model->employee->name }}
                                @else
                                    {{ $model->expenser_name }}
                                @endif
                            </span>
                        </div> --}}
                        <div class="dotted-container"><strong>Property Name:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->bill)
                                    {{ $model->bill->property->name  }}
                                @else
                                  ''
                                @endif
                            </span>
                        </div>
                        <div class="dotted-container"><strong>Unit Name:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->bill)
                                    {{ $model->bill->unit->unit_name }}
                                @else
                                    ''
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Table for Particulars and Amounts -->
                    <table class="details-table">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Description</th>
                                <th>Amount (BDT)</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @foreach ($detail_array as $index => $model) --}}
                            <tr>
                                <td>1</td>
                                <td>
                                    {{-- Bring the amount Paid Against:<br> --}}
                                    <strong>{{ $model->remarks }}</strong>
                                </td>
                                <td>{{ number_format($model->amount, 2) }}</td>
                            </tr>
                            {{-- @endforeach --}}
                        </tbody>
                        <tfoot>
                            <tr>
                                @php
                                    // $f = new NumberFormatter('en', NumberFormatter::SPELLOUT);
                                    $amount = getBangladeshCurrency($model->amount);
                                    //echo $f->format($model->amount);
                                @endphp
                                <td colspan="2" class="amount-words">
                                    <strong>In Words:</strong> {{ $amount }} Only
                                </td>
                                <td>{{ number_format($model->amount, 2) }}</td>
                            </tr>

                        </tfoot>
                    </table>

                    <!-- Footer Section -->
                    <div class="footer-section">
                        <div class="footer-box">Received By</div>
                        <div class="footer-box">Accountant</div>
                        <div class="footer-box">Director Admin</div>
                        <div class="footer-box">Director Finance</div>
                        <div class="footer-box">Managing Director / Chairman</div>
                    </div>
                </div>

                <div class="container-voucher mt-5" style="margin-top: 120px;">
                    <!-- Header Section -->
                    <div class="header-section">
                        <div class="logo ml-5">
                            <img src="{{ asset('upload_images/company_logo/' . $company_info->logo) }}"
                                alt="Logo">
                        </div>
                        <div class="company-info">
                            <h1>{{ $company_info->name }}</h1>
                            <h6 class="with-margin-address">{{ $company_info->address }}</h6>
                            <h6 class="with-margin-address">E-Mail: {{ $company_info->email }}, Phone:
                                {{ $company_info->phone }} </h6>
                        </div>
                        <div class="voucher-show-info">
                            <h5>Voucher No.:</h5>
                            <div
                                style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center;">
                                <h3 style="margin: 0; font-size: 16px;"><strong>{{ $model->voucher_no }}</strong>
                                </h3>
                            </div>
                            <div class="mt-1"
                                style="border: 1px solid black; padding: 5px; border-radius: 8px; width: 135px; text-align: center; font-size: 15px;">
                                <p style="margin: 0;"><strong>Debit Voucher</strong></p>
                            </div>
                        </div>

                    </div>

                    <div class="voucher-info">
                        <div><strong><i class="fas fa-globe"
                                    style="margin-right: 5px;"></i>https://rental.softwaresale.xyz/</strong></div>
                        <div><input type="checkbox" {{ $model->payment_type == 'Cash' ? 'checked' : '' }}><strong>
                                Cash</strong>
                        </div>
                        <div><input type="checkbox" {{ $model->payment_type == 'Bank' ? 'checked' : '' }}><strong>
                                Bank</strong>
                        </div>
                      
                        <div><strong>Date: {{ date('d/m/Y', strtotime($model->payment_date)) }}</strong></div>
                    </div>

                    <!-- Head of Accounts and Received From Section -->
                    <div class="details-section">
                        <div class="dotted-container"><strong>Service Name:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->bill)
                                    {{ $model->bill->service_name }}
                                @endif
                            </span>
                        </div>
                        {{-- <div class="dotted-container"><strong>Paid To:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->expense_by)
                                    {{ $model->employee->name }}
                                @else
                                    {{ $model->expenser_name }}
                                @endif
                            </span>
                        </div> --}}
                        <div class="dotted-container"><strong>Property Name:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->bill)
                                    {{ $model->bill->property->name  }}
                                @else
                                  ''
                                @endif
                            </span>
                        </div>
                        <div class="dotted-container"><strong>Unit Name:</strong>
                            <span class="dotted-line-voucher">
                                @if ($model->bill)
                                    {{ $model->bill->unit->unit_name }}
                                @else
                                    ''
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Table for Particulars and Amounts -->
                    <table class="details-table">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Description</th>
                                <th>Amount (BDT)</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @foreach ($detail_array as $index => $model) --}}
                            <tr>
                                <td>1</td>
                                <td>
                                    {{-- Bring the amount Paid Against:<br> --}}
                                    <strong>{{ $model->remarks }}</strong>
                                </td>
                                <td>{{ number_format($model->amount, 2) }}</td>
                            </tr>
                            {{-- @endforeach --}}
                        </tbody>
                        <tfoot>
                            <tr>
                                @php
                                    // $f = new NumberFormatter('en', NumberFormatter::SPELLOUT);
                                    $amount = getBangladeshCurrency($model->amount);
                                    //echo $f->format($model->amount);
                                @endphp
                                <td colspan="2" class="amount-words">
                                    <strong>In Words:</strong> {{ $amount }} Only
                                </td>
                                <td>{{ number_format($model->amount, 2) }}</td>
                            </tr>

                        </tfoot>
                    </table>



                    <!-- Footer Section -->
                    <div class="footer-section">
                        <div class="footer-box">Received By</div>
                        <div class="footer-box">Accountant</div>
                        <div class="footer-box">Director Admin</div>
                        <div class="footer-box">Director Finance</div>
                        <div class="footer-box">Managing Director / Chairman</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addAttachment-{{ $model['id'] }}" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content custom-modal ">
            <div class="d-flex justify-content-between p-3">
                <h5 class="modal-title" id="exampleModalLabel">Add Attachment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('add-attachment', $model->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="file" name="attachment" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach


@endsection