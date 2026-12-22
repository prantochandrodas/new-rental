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
                        সার্ভিস প্রোভাইডার বিল লিস্ট 
                    </h3> 
                </div> <!-- /.card-body -->
                <div class="card-body p-3">
                    <form action="{{ route('service-provider-bill-list') }}" method="get">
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
                            <a href="{{url('service-provider-bill-print?supplier_id='.request()->get('supplier_id').'&start_date='.request()->get('start_date').'&end_date='.request()->get('end_date'))}}" target="_blank" class="btn btn-warning float-end m-2">
                                <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট 
                            </a>
                            <a href="{{url('service-provider-bill-pdf?supplier_id='.request()->get('supplier_id').'&fund_id='.request()->get('fund_id').'&start_date='.request()->get('start_date').'&end_date='.request()->get('end_date'))}}" target="_blank" class="btn  btn-danger float-end m-2">
                                <i class="fas fa-file-pdf" aria-hidden="true"></i> পিডিএফ 
                            </a>
                        </div>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead class="bg-info">
                            <tr>
                                <th>সিরিয়াল নং</th>
                                <th>ইনভয়েস নং</th>
                                <th>বিলের তারিখ</th>
                                <th>সম্পত্তি</th>
                                <th>ইউনিট</th>
                                <th>সার্ভিস প্রোভাইডার</th>
                                <th>সার্ভিসের নাম</th>
                                <th>সার্ভিসের মূল্য</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                                
                            @endphp
                           @foreach ($payments as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->invoice_no ? $item->invoice_no : '' }}</td>
                                <td>{{ date('d/m/Y',strtotime($item->bill_date)) }}</td>
                                <td>{{ $item->property ? $item->property->name : '' }}</td>
                                <td>{{ $item->unit ? $item->unit->unit_name : '' }}</td>
                                <td>{{ $item->provider ? $item->provider->name : '' }}</td>
                                <td>{{ $item->service_name ? $item->service_name : '' }}</td>
                                <td>{{ $item->service_price ? $item->service_price : '' }}</td>
                              
                            </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection