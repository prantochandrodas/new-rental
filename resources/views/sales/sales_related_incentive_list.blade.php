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
                            Sale Related Incentive List
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">

                        {{-- search / Filter options --}}

                        <table class="table table-bordered table-striped">
                            <thead class="bg-info">
                                <tr>
                                    <th>#</th>
                                    <th width="10%" class="text-center">Project</th>
                                    <th width="10%" class="text-center">Type</th>
                                    <th width="10%" class="text-center">Plot No</th>
                                    <th width="10%" class="text-center">Flat No</th>
                                    <th width="10%" class="text-center">Director</th>
                                    <th width="11%" class="text-center">Incentive(%)</th>
                                    <th width="11%" class="text-center">Incentive Amount</th>
                                    <th width="11%" class="text-center">Left Amount</th>
                                    <th width="25%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @dd($sales_related_incentive) --}}
                                @foreach ($sales_related_incentive as $item)
                                    {{-- @dd($item) --}}
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $item->customer->project->name ?? '' }}</td>
                                        <td class="text-center">{{ $item->type ?? '' }}</td>
                                        <td class="text-center">{{ $item->plot->plot_no ?? '' }}</td>
                                        <td class="text-center">{{ $item->flat->flat_no ?? '' }}</td>
                                        <td class="text-center">{{ $item->director->employee_name ?? '' }}</td>
                                        <td class="text-center">{{ $item->directors_incentive ?? '' }}</td>
                                        <td class="text-center">{{ $item->directors_incentive_amount ?? 0 }}</td>
                                        <td class="text-center">{{ $item->directors_left_amount }}</td>
                                        <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-details-modal-{{ $item->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            {{-- <a href="{{ route('land_sale_bill_generate', $item->id) }}" target="_blank"><i
                                                    class="fa fa-print" style="color: rgb(28, 145, 199)"></i></a> --}}

                                            {{-- @if ($item->remaining_amount == 0)
                                            <span class="label label-success text-green"><b>Paid</b></span>
                                            @else --}}
                                            {{-- <a data-toggle="modal"
                                                data-target=".incentive-payment-modal-{{ $item->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-primary  mr-1">
                                                <i class="fa fa-credit-card"></i>
                                            </a> --}}
                                            {{-- @endif --}}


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

    <!-- Sale Details View Modal -->
    @foreach ($sales_related_incentive as $item)
        <div class="modal fade view-details-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center d-flex justify-content-between align-items-center">
                        <h5>View Sales Incentive Details</h5>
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
                                        <th colspan="6" style="text-align: center; color: green;">Sale Related Incentive
                                            Details
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th width="20%">Project: </th>
                                        <td style="color: green; font-weight: bold;">
                                            {{ $item->customer->project->name ?? '' }}</td>

                                        <th width="20%">Type: </th>
                                        <td>{{ $item->type ?? '' }}</td>
                                    </tr>
                                    @if ($item->type == 'Flat')
                                        <tr>
                                            <th width="20%">Floor No: </th>
                                            <td>{{ $item->flat->flat_floor->floor_no ?? '' }}</td>

                                            <th width="20%">Flat No: </th>
                                            <td>{{ $item->flat->flat_no ?? '' }}</td>

                                            <th width="20%">Total Amount: </th>
                                            <td style="color: green; font-weight: bold;">
                                                {{ $item->flat_total_price ?? '' }} Tk.</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th width="20%">Plot No: </th>
                                            <td>{{ $item->plot->plot_no ?? '' }}</td>

                                            <th width="20%">Rate Per Katha: </th>
                                            <td>{{ $item->rate_per_katha ?? '' }} Tk.</td>

                                            <th width="20%">Total Price: </th>
                                            <td style="color: green; font-weight: bold;">{{ $item->total_price ?? '' }} Tk.
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th width="20%">Director: </th>
                                        <td>{{ $item->director->employee_name ?? '' }}</td>

                                        <th width="20%">Incentive(%): </th>
                                        <td>{{ $item->directors_incentive ?? '' }}</td>

                                    </tr>
                                    <tr>
                                        <th width="20%">Incentive Amount: </th>
                                        <td style="color: green; font-weight: bold;">
                                            {{ $item->directors_incentive_amount ?? '' }} Tk.</td>

                                        <th width="20%">Left Amount: </th>
                                        <td style="color: green; font-weight: bold;">
                                            {{ $item->directors_left_amount ?? '' }} Tk.</td>
                                    </tr>
                                </tbody>
                            </table>

                            <hr style="border: 1px solid #000;">

                            @if ($item->incentive)
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th colspan="6" style="text-align: center; color: green;">
                                                Incentive Details
                                            </th>
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                            <th class="text-center" colspan="3">Co-Ordinator</th>
                                            <th class="text-center" colspan="3">Shareholder</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Co-Ordinator</th>
                                            <th class="text-center">Incentive (%)</th>
                                            <th class="text-center">Incentive Amount</th>
                                            <th class="text-center">Shareholder</th>
                                            <th class="text-center">Incentive (%)</th>
                                            <th class="text-center">Incentive Amount</th>
                                        </tr>
                                    </thead>
                                    

                                    <tbody>
                                        @foreach ($item->incentive as $incentive)
                                        {{-- @dump($incentive) --}}
                                            <tr>
                                                <td class="text-center">{{ $incentive->co_ordinator->employee_name ?? '' }}</td>
                                                <td class="text-center">{{ $incentive->coordinators_incentive ?? '' }}</td>
                                                <td class="text-center">{{ $incentive->coordinators_incentive_amount ?? '' }} Tk.</td>
                                                <td class="text-center">{{ $incentive->shareholder->employee_name ?? '' }}</td>
                                                <td class="text-center">{{ $incentive->shareholders_incentive ?? '' }}</td>
                                                <td class="text-center">{{ $incentive->shareholders_incentive_amount ?? '' }} Tk.</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>

                </div>

            </div>
        </div>
    @endforeach
    <!-- /.modal -->

    <!-- Sales Incentive Payment Modal -->
    @foreach ($sales_related_incentive as $item)
        {{-- @dd($item) --}}
        <div class="modal fade incentive-payment-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center d-flex justify-content-between align-items-center">
                        <h5>Pay Incentive Amount</h5>
                        <div>
                            <button type="button" class="close ml-2" data-dismiss="modal">&times;</button>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">

                        </div>
                        <hr>
                    </div>
                    {{-- @dd($item) --}}
                    <form action="{{ route('store_land_sale_payment') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <input type="hidden" value="{{ $item->id }}" name="land_sale_id">
                                @php
                                    $director_id = App\Models\LandSaleEmployee::where(
                                        'id',
                                        $item->director_id,
                                    )->first();

                                    $sales_executives = App\Models\SalesIncentive::with('co_ordinator')
                                        ->where('land_sale_id', $item->id)
                                        ->where('director_id', $item->director_id)
                                        ->get()
                                        ->map(function ($salesIncentive) {
                                            return [
                                                'employee_name' =>
                                                    $salesIncentive->sales_executive->employee_name ?? null,
                                                'designation' => $salesIncentive->sales_executive->designation ?? null,
                                            ];
                                        });

                                    // dd($sales_executive_id);

                                @endphp

                                <select name="type" id="type-{{ $item->id }}" class="form-control" required
                                    onchange="showType({{ $item->id }})" data-director='@json($director_id)'
                                    data-sales-executives='@json($sales_executives)'>
                                    <option value="">--Select One--</option>
                                    <option value="director">Director</option>
                                    <option value="sales_executive">Sales Executive</option>
                                </select>

                                <div class="col-lg-12">
                                    <label for="sales_incentive_id">Director/Sales Executive <i
                                            class="text-danger">*</i></label>
                                    <select name="sales_incentive_id" id="sales_incentive_id-{{ $item->id }}"
                                        class="form-control" required>
                                        <!-- Options will be dynamically populated here -->
                                    </select>
                                </div>



                                <div class="col-md-12">
                                    <label for="amount">Incentive Amount(Tk.)</label>
                                    <input type="number" id="amount" name="amount" class="form-control"
                                        placeholder="" value="{{ $item->directors_left_amount }}" readonly>
                                </div>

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
                                            <label for="cheque_no">Cash/ Cheque No.
                                                <i class="text-danger">*</i></label>
                                            <input type="text" name="cheque_no" class="form-control" placeholder="">
                                        </div>
                                    </div>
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
        });

        function showType(id) {
            const type = $('#type-' + id).val();
            const directorData = $('#type-' + id).data('director');
            const salesExecutivesData = $('#type-' + id).data('sales-executives');

            updateSalesIncentiveOptions(id, type, directorData, salesExecutivesData);
        }


        function updateSalesIncentiveOptions(id, type, directorData, salesExecutivesData) {
            const incentiveSelect = $('#sales_incentive_id-' + id);
            incentiveSelect.empty().append('<option value="">--Select One--</option>');

            if (type === 'director') {
                if (directorData) {
                    console.log(directorData);
                    incentiveSelect.append(
                        `<option value="${directorData.id}">${directorData.employee_name} - ${directorData.designation}</option>`
                    );
                }
            } else if (type === 'sales_executive') {
                salesExecutivesData.forEach(function(executive) {
                    incentiveSelect.append(
                        `<option value="${executive.employee_name}">${executive.employee_name} - ${executive.designation}</option>`
                    );
                });
            }
        }



        function showBankInfo(id) {
            const fundId = $('#fund-' + id).val();
            console.log(fundId);
            if (fundId == 1) {
                $('.bank-' + id).show();
                $('#bank_id-' + id).prop('required', true);
                $('#account_id-' + id).prop('required', true);
            } else {
                $('.bank-' + id).hide();
                $('#bank_id-' + id).prop('required', false);
                $('#account_id-' + id).prop('required', false);
            }
        }

        function filterAccount(id) {
            const bankId = $('#bank_id-' + id).val();
            const url = "{{ route('filter-bank-fund') }}";

            $.ajax({
                type: "GET",
                url: url,
                data: {
                    bank_id: bankId
                },
                success: function(data) {
                    $('#account_id-' + id).html('<option value="">Select One</option>');
                    $.each(data, function(key, value) {
                        $('#account_id-' + id).append(
                            `<option value="${value.id}">${value.account_no}</option>`);
                    });
                },
            });
        }

        function showAccountBranch(id) {
            const accountId = $('#account_id-' + id).val();
            const url = "{{ route('getAccountBranch') }}";

            $.ajax({
                type: "GET",
                url: url,
                data: {
                    account_id: accountId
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
