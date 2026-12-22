@extends('layouts.print')
@section('content')
    <h4 style="text-align: center; margin-bottom: 20px;">
        Others Income
        @if ($category_name != '')
            / {{ $category_name }}
        @endif
        @if ($head_name != '')
            / {{ $head_name }} /
        @endif
        @if ($start_date != null && $end_date != null)
            <br>
            From {{ \Carbon\Carbon::parse($start_date)->format('d F Y') }} To
            {{ \Carbon\Carbon::parse($end_date)->format('d F Y') }}
        @endif
    </h4>

    <table class="table table-bordered table-striped" width="100%" style="padding: 15px!important; margin-top: 10px;">
        <thead class="bg-info">
            <tr style="text-transform: uppercase; text-align: left;">
                <th style="padding: 8px;">SL NO.</th>
                <th style="padding: 8px;">Date</th>
                <th style="padding: 8px;">Details</th>
                <th style="padding: 8px; text-align: left;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                $i = 0;
            @endphp
            @foreach ($income_data as $item)
                <tr>
                    <td style="padding: 10px;">
                        @php
                            $i =
                                $income_data instanceof \Illuminate\Pagination\LengthAwarePaginator
                                    ? $loop->iteration + $income_data->perPage() * ($income_data->currentPage() - 1)
                                    : ++$i;
                        @endphp
                        {{ $i }}
                    </td>
                    <td style="padding: 10px;">{{ date('d/m/Y', strtotime($item->payment_date)) }}</td>
                    <td style="font-size:12px; padding: 10px;">
                        {{ $item->remarks ? $item->remarks : '' }}
                    </td>
                    <td class="text-right" style="font-weight: 700; padding: 10px;"> {{ $item->amount }}</td>
                </tr>

                @if ($item->bank)
                    <tr>
                        <td colspan="4" class="text-center"
                            style="padding: 15px; text-align:center; background-color: #f9f9f9;">
                            @if ($item->receive_by)
                                <p style="margin-bottom: 5px;">Receiver Name: {{ $item->receive_by }}</p>
                            @endif

                            @if ($item->cheque_no)
                                <p style="margin-bottom: 5px;">Check Number: {{ $item->cheque_no }}</p>
                            @endif
                            @if ($item->cheque_issue_date)
                                <p style="margin-bottom: 5px;">Check Issue Date: {{ $item->cheque_issue_date }}</p>
                            @endif
                            @if ($item->bank)
                                <p style="margin-bottom: 5px;">Bank Name: {{ $item->bank->name }}</p>
                            @endif
                            @if ($item->account)
                                <p style="margin-bottom: 5px;">Bank Account Name: {{ $item->account->account_no }}</p>
                                <p style="margin-bottom: 5px;">Bank Holder Name: {{ $item->account->account_holder_name }}
                                </p>
                            @endif
                        </td>
                    </tr>
                @endif

                @php
                    $total += $item->amount;
                @endphp
            @endforeach
            <tr style="font-size: 18px; font-weight: 700;">
                <th colspan="3" style="padding: 12px;">Total</th>
                <th style="text-align: left; padding: 12px;"> {{ $total }}</th>
            </tr>
        </tbody>
    </table>
@endsection
