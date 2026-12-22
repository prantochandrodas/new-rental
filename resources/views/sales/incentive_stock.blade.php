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
                            Head Wise Incentive List
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">

                        {{-- search / Filter options --}}

                        <table class="table table-bordered table-striped">
                            <thead class="bg-info">
                                <tr>
                                    <th width="10%" class="text-center">#</th>
                                    <th width="10%" class="text-center">Account Head</th>
                                    <th width="10%" class="text-center">Director/Co-Ordinator/Shareholder</th>
                                    <th width="10%" class="text-center">Total Incentive Amount</th>
                                    {{-- <th width="25%" class="text-center">Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @dd($incentive_stock) --}}
                                @foreach ($incentive_stock as $item)
                                    {{-- @dd($item) --}}
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $item->employee->head->head_name ?? '' }}</td>
                                        <td class="text-center">{{ $item->employee->employee_name ?? '' }}</td>
                                        <td class="text-center">{{ $item->incentive_amount ?? '' }} TK.</td>
                                        {{-- <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-details-modal-{{ $item->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-success  mr-1">
                                                <i class="fas fa-eye"></i>
                                            </a> --}}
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


                                        {{-- </td> --}}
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
