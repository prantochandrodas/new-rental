@php
    use Carbon\Carbon;

@endphp

@extends('layouts.app')
<style>
    .td {}

    .text-red {
        color: rgb(145, 12, 12);
    }

    .text-green {
        color: rgb(19, 99, 8);
    }

    .text-blue {
        color: rgb(3, 47, 53);
    }

    .styled-hr {
        border: none;
        height: 5px;
        background-color: rgb(8, 71, 3);
        margin: 20px 0;
    }
</style>
<script>
    function printPage(itemId, companyName) {
        var printContents = document.getElementById('print_body_' + itemId).innerHTML;
        var today = new Date();
        var formattedDate = today.getDate() + '/' + (today.getMonth() + 1) + '/' + today.getFullYear();

        var printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Print</title>');
        printWindow.document.write('<style>');
        printWindow.document.write('body { font-family: Arial, sans-serif; }');
        printWindow.document.write('table { width: 100%; border-collapse: collapse; }');
        printWindow.document.write('th, td { border: 1px solid black; padding: 8px; text-align: left; }');
        printWindow.document.write('.header { text-align: center; margin-bottom: 20px; }');
        printWindow.document.write('</style></head><body>');
        printWindow.document.write('<div class="header">');
        printWindow.document.write('<h1>' + companyName + '</h1>');
        printWindow.document.write('<p>Date: ' + formattedDate + '</p>');
        printWindow.document.write('</div>');
        printWindow.document.write(printContents);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }
</script>


@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                {{-- @if ($landSaleCount > 0)
                    <h5 class="bg-warning p-3 text-center"> <strong>Need to pay {{ $landSaleCount }} installment in this
                            week!</strong> </h5>
                @endif --}}
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            Land Sale Details List
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">

                        {{-- search / Filter options --}}

                        <table class="table table-bordered table-striped">
                            <thead class="bg-info">
                                <tr>
                                    <th>#</th>
                                    {{-- <th class="text-center">Application Date</th> --}}
                                    <th width="10%" class="text-center">Voucher No</th>
                                    <th width="10%" class="text-center">Project</th>
                                    <th width="10%" class="text-center">Type</th>
                                    <th width="10%" class="text-center">Plot No</th>
                                    <th width="10%" class="text-center">Flat No</th>
                                    <th width="10%" class="text-center">Applicant's Name</th>
                                    <th width="11%" class="text-center">Installment Amount</th>
                                    <th width="11%" class="text-center">Due Amount (Full Payment)</th>
                                    <th width="5%" class="text-center">Installment Number</th>
                                    <th width="11%" class="text-center">Total Paid</th>
                                    {{-- <th class="text-center">Status</th> --}}
                                    {{-- <th>Change Status</th> --}}
                                    <th width="25%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @dd($land_sale_list) --}}
                                @foreach ($land_sale_list as $item)
                                    {{-- @dd($item) --}}
                                    <tr>
                                        @php
                                            $installment = \App\Models\Installment::where('land_sale_id', $item->id)
                                                ->where(['company_id' => Session::get('company_id')])
                                                ->with('landSale')
                                                ->first();
                                            // dd($installment);

                                            $paymentsMade = \App\Models\LandPayment::where(
                                                'land_sale_id',
                                                $installment->land_sale_id ?? 0,
                                            )
                                                ->where('payment_option', '!=', 'initial')
                                                ->count();
                                            $withoutInstallmentPaymentsMade = \App\Models\LandPayment::where(
                                                'land_sale_id',
                                                $item->id ?? 0,
                                            )
                                                ->where(['company_id' => Session::get('company_id')])
                                                ->where('payment_option', 'initial')
                                                ->sum('amount');
                                            // dd($withoutInstallmentPaymentsMade);
                                            $totalInstallmentAmountPaid = \App\Models\LandPayment::where(
                                                'land_sale_id',
                                                $installment->land_sale_id ?? 0,
                                            )->sum('amount');

                                            $remainingInstallments =
                                                ($installment->total_installment_number ?? 0) - $paymentsMade;
                                        @endphp
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        {{-- <td class="text-center">{{ $item->application_date ?? '' }}</td> --}}
                                        <td class="text-center">{{ $item->voucher_no ?? '' }}</td>
                                        <td class="text-center">{{ $item->customer->project->name ?? '' }}</td>
                                        <td class="text-center">{{ $item->type ?? '' }}</td>
                                        <td class="text-center">{{ $item->plot->plot_no ?? '' }}</td>
                                        <td class="text-center">{{ $item->flat->flat_no ?? '' }}</td>
                                        <td class="text-center">{{ $item->customer->customer_name ?? '' }}</td>
                                        <td class="text-center">{{ $installment->monthly_installment ?? 0 }}</td>
                                        {{-- <td class="text-center">
                                            {{ optional($item->land_payments->first())->due_amount ? $item->land_payments->first()->due_amount ?? '' : '' }}
                                        </td> --}}
                                        <td class="text-center">
                                            {{ $item->payment_option == 'initial' ? $item->remaining_amount ?? 0 : 0 }}
                                        </td>



                                        <td class="text-center">{{ $installment->total_installment_number ?? 0 }}</td>
                                        <td class="text-center">
                                            {{ $item->payment_option == 'initial' ? $withoutInstallmentPaymentsMade : $totalInstallmentAmountPaid }}
                                        </td>
                                        {{-- <td class="text-center">
                                            @if ($item->status == 'Pending')
                                                <span class="label label-danger text-red">Pending</span>
                                            @elseif ($item->status == 'Approve')
                                                <span class="label label-success text-green">Approved</span>
                                            @else
                                                <span class="label label-success text-blue">Processing</span>
                                            @endif
                                        </td> --}}
                                        <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-details-modal-{{ $item->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('land_sale_bill_generate', $item->id) }}" target="_blank"><i
                                                    class="fa fa-print" style="color: rgb(28, 145, 199)"></i></a>

                                            @if ($item->remaining_amount == 0 || ($installment && $installment->total_installment_number == 0))
                                                <span class="label label-success text-green"><b>Paid</b></span>
                                            @else
                                                <a data-toggle="modal"
                                                    data-target=".installment-payment-modal-{{ $item->id }}"
                                                    style="padding:2px; color:white" class="btn btn-xs btn-primary  mr-1">
                                                    <i class="fa fa-credit-card"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- </tr> --}}
                                @endforeach

                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Land Sale Details View Modal -->
    @foreach ($land_sale_list as $item)
        <div class="modal fade view-details-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center d-flex justify-content-between align-items-center">
                        <h5>View Sale Details</h5>
                        <div>
                            <button type="button"
                                class="btn btn-secondary"onclick="printPage({{ $item->id }}, '{{ Session::get('company_name') }}')">
                                <i class="fa fa-print"></i> Print
                            </button>
                            <button type="button" class="close ml-2" data-dismiss="modal">&times;</button>
                        </div>
                    </div>
                    <div class="modal-body" id="print_body_{{ $item->id }}">
                        <div class="row">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th colspan="6" style="text-align: center; color: green;">Applicant Details
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th width="20%">Applicant Code: </th>
                                        <td>{{ $item->customer->customer_code ?? '' }}</td>

                                        <th width="20%">Applicant Name: </th>
                                        <td>{{ $item->customer->customer_name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Father Name: </th>
                                        <td>{{ $item->customer->father_name ?? '' }}</td>

                                        <th width="20%">Mother Name: </th>
                                        <td>{{ $item->customer->mother_name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Spouse Name: </th>
                                        <td>{{ $item->customer->spouse_name ?? '' }}</td>

                                        <th width="20%">Present Address: </th>
                                        <td>{{ $item->customer->present_mailing_address ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Permanent Address: </th>
                                        <td>{{ $item->customer->permanent_address ?? '' }}</td>

                                        <th width="20%">Mobile No.: </th>
                                        <td>{{ $item->customer->mobile_no ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Phone No.: </th>
                                        <td>{{ $item->customer->phone_no ?? '' }}</td>

                                        <th width="20%">Email: </th>
                                        <td>{{ $item->customer->email ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Nationality: </th>
                                        <td>{{ $item->customer->nationality ?? '' }}</td>

                                        <th width="20%">Religion: </th>
                                        <td>{{ $item->customer->religion ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Date of Birth: </th>
                                        <td>{{ $item->customer->date_of_birth ?? '' }}</td>

                                        <th width="20%">Applicant's Photo: </th>
                                        <td class="text-center">
                                            @if (!empty($item->customer->customer_photo))
                                                <img src="{{ asset('/upload_images/customer_photo/' . $item->customer->customer_photo) }}"
                                                    height="80px" width="100px" />
                                            @endif
                                        </td>

                                    </tr>
                                    <tr>
                                        <th width="20%">National ID: </th>
                                        <td>{{ $item->customer->national_id ?? '' }}</td>
                                        @if ($item->passport_no)
                                            <th width="20%">Passport No: </th>
                                            <td>{{ $item->customer->passport_no ?? '' }}</td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <th width="20%">TIN No: </th>
                                        <td>{{ $item->customer->tin_no ?? '' }}</td>
                                    </tr>

                                    <thead>
                                        <tr>
                                            <th colspan="6" style="text-align: center;"> Profession/ Occupation</th>
                                        </tr>
                                    </thead>

                                    <tr>
                                        <th width="20%">Office Name: </th>
                                        <td>{{ $item->customer->office_name ?? '' }}</td>

                                        <th width="20%">Office Address: </th>
                                        <td>{{ $item->customer->office_address ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Designation: </th>
                                        <td>{{ $item->customer->designation ?? '' }}</td>

                                        <th width="20%">Cell: </th>
                                        <td>{{ $item->customer->customer_cell ?? '' }}</td>
                                    </tr>

                                </tbody>
                            </table>

                            <hr style="border: 1px solid #000;">

                            @if ($item->plot_id)
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th colspan="6" style="text-align: center; color: rgb(59, 66, 59);">Nominee
                                                Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th width="20%">Nominee Name: </th>
                                            <td>{{ $item->customer->nominee_name ?? '' }}</td>

                                            <th width="20%">Nominee Address: </th>
                                            <td>{{ $item->customer->nominee_address ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="20%">Relation With the Applicant: </th>
                                            <td>{{ $item->customer->relation ?? '' }}</td>

                                            <th width="20%">Cell: </th>
                                            <td>{{ $item->customer->nominee_cell ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="20%">Nominee's Photo: </th>
                                            <td class="text-center">
                                                @if (!empty($item->customer->nominee_photo))
                                                    <img src="{{ asset('/upload_images/nominee_photo/' . $item->customer->nominee_photo) }}"
                                                        height="80px" width="100px" />
                                                @endif
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            @endif

                            <hr style="border: 1px solid #000;">

                            @if ($item->plot_id)
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th colspan="6" style="text-align: center; color: green;">Plot Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th width="20%">Plot No: </th>
                                            <td>{{ $item->plot->plot_no ?? '' }}</td>

                                            <th width="20%">Sector No: </th>
                                            <td>{{ $item->plot->road->sector->sector_name ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="20%">Road No: </th>
                                            <td>{{ $item->plot->road->road_name ?? '' }}</td>

                                            <th width="20%">Block No: </th>
                                            <td>{{ $item->plot->block_no ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="20%">Measurement: </th>
                                            <td>{{ $item->plot->measurement ?? '' }}</td>

                                            <th width="20%">Facing: </th>
                                            <td>{{ $item->plot->facing ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="20%">Plot Size: </th>
                                            <td>{{ $item->plot->plot_size ?? '' }}</td>

                                            <th width="20%">Plot Type: </th>
                                            <td>{{ $item->plot->plot_type ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="20%">Rate Per Katha: </th>
                                            <td>{{ $item->rate_per_katha ?? '' }} Tk.</td>


                                        </tr>
                                        <tr>
                                            <th width="20%">Total Price:</th>
                                            <td style="color: green; font-weight: bold;">{{ $item->total_price ?? '' }}
                                                Tk.
                                            </td>
                                        </tr>


                                    </tbody>
                                </table>
                            @else
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th colspan="6" style="text-align: center; color: green;">Flat Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th width="20%">Flat No: </th>
                                            <td>{{ $item->flat->flat_no ?? '' }}</td>

                                            <th width="20%">Floor No: </th>
                                            <td>{{ $item->flat->flat_floor->floor_no ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <th width="20%">Total Amount:</th>
                                            <td style="color: green; font-weight: bold;">
                                                {{ $item->flat_total_price ?? '' }}
                                                Tk.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            @endif

                            <hr style="border: 1px solid #000;">

                            @php
                                $installment = \App\Models\Installment::where('land_sale_id', $item->id)
                                    ->where(['company_id' => Session::get('company_id')])
                                    ->with('landSale')
                                    ->first();
                                // dd($installment);
                            @endphp
                            @if ($installment)
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th colspan="6" style="text-align: center; color: green;">Installment
                                                Details
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th width="20%">Monthly Installment: </th>
                                            <td style="color: green; font-weight: bold;">
                                                {{ $installment->monthly_installment ?? '' }} Tk.</td>

                                            {{-- <th width="20%">Installment Date: </th>
                                        <td>{{ $installment->installment_date ?? '' }}</td> --}}
                                        </tr>
                                        {{-- @if ($installment->adjustment_amount)
                                        <tr>
                                            <th width="20%">Adjustment Amount: </th>
                                            <td>{{ $installment->adjustment_amount ?? '' }} Tk.</td>

                                            <th width="20%">Adjustment Number: </th>
                                            <td>{{ $installment->adjustment_number ?? '' }}</td>
                                        </tr>
                                    @endif --}}
                                        <tr>
                                            <th width="20%">Total Installment Number: </th>
                                            <td style="color: green; font-weight: bold;">
                                                {{ $installment->total_installment_number ?? '' }}</td>

                                        </tr>
                                    </tbody>
                                </table>
                            @endif

                            <hr style="border: 1px solid #000;">

                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th colspan="6" style="text-align: center; color: green;">Payment Details
                                        </th>
                                    </tr>
                                </thead>
                                <thead>
                                    <tr>
                                        <th>Payment Date</th>
                                        <th>Amount Paid</th>
                                        <th>Fund</th>
                                        <th>Bank</th>
                                        <th>Account</th>
                                        <th>Branch</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($item->land_payments as $payment)
                                        <tr>
                                            <td>{!! $payment->pay_date != null ? $payment->pay_date : '' !!}</td>
                                            <td>{!! $payment->amount != null ? $payment->amount : '' !!}</td>
                                            <td>{!! $payment->fund->name != null ? $payment->fund->name : '' !!}</td>
                                            @if ($payment->bank && $payment->account)
                                                <td>{!! $payment->bank->name != null ? $payment->bank->name : '' !!}</td>
                                                <td>{!! $payment->account->account_no != null ? $payment->account->account_no : '' !!}</td>
                                                <td>{!! $payment->account->branch != null ? $payment->account->branch : '' !!}</td>
                                            @else
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    @endforeach
    <!-- /.modal -->


    <!-- Installment Payment Modal -->
    @foreach ($land_sale_list as $item)
        {{-- @dd($item) --}}
        <div class="modal fade installment-payment-modal-{{ $item->id }}" id="exampleModal-{{ $item->id }}"
            tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center d-flex justify-content-between align-items-center">
                        @if ($item->payment_option == 'initial')
                            <h5>Pay Remaining Amount</h5>
                        @else
                            <h5>Pay Installment</h5>
                        @endif
                        <div>
                            <button type="button" class="close ml-2" data-dismiss="modal">&times;</button>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <div class="row">
                                <!-- Existing form content -->
                                @php
                                    $installment = \App\Models\Installment::where('land_sale_id', $item->id)
                                        ->where(['company_id' => Session::get('company_id')])
                                        ->with('landSale')
                                        ->first();

                                    $paymentsMade = \App\Models\LandPayment::where(
                                        'land_sale_id',
                                        $installment->land_sale_id ?? 0,
                                    )
                                        ->where('payment_option', '!=', 'initial')
                                        ->count();
                                    $withoutInstallmentPaymentsMade = \App\Models\LandPayment::where(
                                        'land_sale_id',
                                        $item->id ?? 0,
                                    )
                                        ->where(['company_id' => Session::get('company_id')])
                                        ->where('payment_option', 'initial')
                                        ->sum('amount');
                                    // dd($withoutInstallmentPaymentsMade);
                                    $totalInstallmentAmountPaid = \App\Models\LandPayment::where(
                                        'land_sale_id',
                                        $installment->land_sale_id ?? 0,
                                    )->sum('amount');

                                    // $remainingInstallments =
                                    //     ($installment->total_installment_number ?? 0) - $paymentsMade;

                                @endphp
                                @if ($item->payment_option == 'notMade')
                                    <div class="col-md-4">
                                        <label class="form-label">Total Installment Number:<span style="color: red;">
                                                {{ $installment->total_installment_number ?? '' }}</span>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Monthly Installment: <span
                                                style="color: red;">{{ $installment->monthly_installment ?? '' }}
                                                Tk.</span>
                                        </label>
                                    </div>
                                    {{-- <div class="col-md-4">
                                        <label class="form-label">Remaining Installment Number: <span
                                                style="color: red;">{{ $remainingInstallments ?? '' }}</span>
                                        </label>
                                    </div> --}}
                                    <div class="col-md-4">
                                        <label class="form-label">Total Amount Paid:
                                            <span style="color: #0c5a1d;">{{ $totalInstallmentAmountPaid }} Tk.</span>
                                        </label>
                                    </div>
                                @else
                                    <div class="col-md-4">
                                        <label class="form-label">Total Amount Paid:
                                            <span style="color: #0c5a1d;">{{ $withoutInstallmentPaymentsMade }} Tk.</span>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Remaining Amount: <span
                                                style="color: red;">{{ $item->payment_option == 'initial' ? $item->remaining_amount ?? 0 : 0 }}
                                                Tk</span>
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <hr>
                    </div>
                    <form action="{{ route('store_land_sale_payment') }}" method="post" enctype="multipart/form-data"
                        target="_blank">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}" name="land_sale_id">
                                <input type="hidden" value="{{ $item->payment_option }}" name="payment_option">
                                @if ($item->payment_option == 'notMade')
                                    <input type="hidden" id="monthly_installment-{{ $item->id }}"
                                        value="{{ $installment->monthly_installment }}">
                                    <div class="col-md-12">
                                        <label for="amount">Installment Amount(Tk.)</label>
                                        <input type="number" id="monthly_installment_amount-{{ $item->id }}"
                                            name="amount" class="form-control" placeholder="" required readonly>
                                    </div>
                                @else
                                    <div class="col-md-12">
                                        <label for="amount">Remaining Amount(Tk.)</label>
                                        <input type="number" id="remaining_amount-{{ $item->id }}" name="amount"
                                            class="form-control" placeholder="" required
                                            max="{{ $item->remaining_amount }}">
                                    </div>
                                @endif
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <label for="fund">Fund<i class="text-danger">*</i></label>
                                            <select name="fund_id" id="fund-{{ $item->id }}" class="form-control"
                                                required onchange="showBankInfo({{ $item->id }})">
                                                <option value="">Select a Fund </option>
                                                @foreach ($fund_types as $fund)
                                                    <option value="{{ $fund->id }}">{{ $fund->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 bank-{{ $item->id }}" style="display: none;">
                                            <label for="">Bank <i class="text-danger">*</i></label>
                                            <select name="bank_id" id="bank_id-{{ $item->id }}" class="form-control"
                                                onchange="filterAccount({{ $item->id }})">
                                                <option value="">Select a Bank</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 bank-{{ $item->id }}" style="display: none;">
                                            <label for="account">Account <i class="text-danger">*</i></label>
                                            <select name="account_id" id="account_id-{{ $item->id }}"
                                                class="form-control" onchange="showAccountBranch({{ $item->id }})">
                                                <option value="">Select An Account</option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">
                                                        {{ $account->account_no }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 bank-{{ $item->id }}" style="display: none;">
                                            <label for="branch">Branch <i class="text-danger">*</i></label>
                                            <input type="text" id="branch-{{ $item->id }}" class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <label for="payment_type_id">Payment Method<i
                                                    class="text-danger">*</i></label>
                                            <select name="payment_type_id" id="payment_type_id-{{ $item->id }}"
                                                required class="form-control">
                                                <option value="">Select a Method</option>
                                                @foreach ($payment_types as $payment_type)
                                                    <option value="{{ $payment_type->id }}">
                                                        {{ $payment_type->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-12">
                                            <label for="pay_date">Pay Date<i class="text-danger">*</i></label>
                                            <input type="date" name="pay_date" value="{{ date('Y-m-d') }}"
                                                class="form-control" placeholder="" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="remaining_amount_cheque_no">Cash/ Cheque/ Pay Order No.
                                                <i class="text-danger">*</i></label>
                                            <input type="text" name="remaining_amount_cheque_no" class="form-control"
                                                id="remaining_amount_cheque_no-{{ $item->id }}" placeholder=""
                                                required>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="note">Note
                                                <i class="text-danger">*</i></label>
                                            <input type="text" name="remarks"
                                                class="form-control" id="note"
                                                placeholder="">
                                        </div>

                                    </div>
                                    {{-- <div class="row">
                                        <div class="col-md-12">
                                            <label for="payment_month">Payment Month<i class="text-danger">*</i></label>
                                            <input type="month" value="{{ date('Y-m') }}" name="payment_month"
                                                class="form-control" placeholder="" required>
                                        </div>
                                    </div> --}}

                                    {{-- @if ($installment->adjustment_number - $left_adjustment != 0)
                                        <hr class="styled-hr">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="adjustment_amount">Adjustment Amount <span
                                                        style="color: #ff0000;">(</span>if any<span
                                                        style="color: #ff0000;">)</span></label>
                                                <input type="number" name="adjustment_amount" class="form-control"
                                                    max="{{ $installment->adjustment_amount - $adjustment }}"
                                                    placeholder="Adjustment Amount">
                                            </div>
                                        </div>
                                    @endif --}}
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    @endforeach
    <!-- /.modal -->
@endsection
@push('script_js')
    <script>
        $(document).ready(function() {
            $('.bank').hide();

            @foreach ($land_sale_list as $item)
                var installment = parseFloat($('#monthly_installment-{{ $item->id }}').val());
                $('#monthly_installment_amount-{{ $item->id }}').val(installment);
            @endforeach
        });

        function showBankInfo(id) {
            var fund_id = document.getElementById('fund-' + id).value;
            console.log(fund_id);
            if (fund_id == 1) {
                $('.bank-' + id).show();
                $('#bank_id-' + id).prop('required', true);
                $('#account_id-' + id).prop('required', true);
            } else {
                $('.bank-' + id).hide();
            }

        }

        function filterAccount(id) {
            var bank_id = document.getElementById('bank_id-' + id).value;
            var url = "{{ route('filter-bank-fund') }}";
            $.ajax({
                type: "GET",
                url: url,
                data: {
                    bank_id
                },
                success: function(data) {
                    $('#account_id-' + id).html('<option value="">Select One</option>');
                    $.each(data, function(key, value) {
                        $('#account_id-' + id).append('<option value="' + value.id + '">' + value
                            .account_no +
                            '</option>');
                    });
                },
            });
        }

        function showAccountBranch(id) {
            var account_id = document.getElementById('account_id-' + id).value;
            console.log(account_id);
            var url = "{{ route('getAccountBranch') }}";

            $.ajax({
                type: "GET",
                url: url,
                data: {
                    account_id: account_id
                },
                dataType: "json",
                success: function(response) {
                    if (response) {
                        $('#branch-' + id).val(response.branch);
                    } else {
                        alert('No data found for the selected account.');
                    }
                },
                error: function() {
                    alert('An error occurred while fetching the account data.');
                }
            });
        }
    </script>
@endpush
