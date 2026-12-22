@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Fund Current Balance</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>#</th>
                                    <th>Fund Type</th>
                                    <th>Fund Name</th>
                                    <th>Account Number</th>
                                    <th>Account Balance</th>
                                    <th>Total Fund Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $i => $row)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>

                                        {{-- Fund Type: always the fund name --}}
                                        <td>{{ $row['fund']->name ?? '' }}</td>

                                        {{-- Fund Name: bank name if bank_id exists, otherwise fund name --}}
                                        <td>
                                            @if ($row['bank_id'])
                                                {{ $row['bank']->name ?? '' }}
                                            @else
                                                {{ $row['fund']->name ?? '' }}
                                            @endif
                                        </td>

                                        <td>
                                            @foreach ($row['accounts'] as $acc)
                                                {{ $acc->account_no }}<br>
                                            @endforeach
                                        </td>

                                        <td>
                                            @foreach ($row['accounts'] as $acc)
                                                {{ number_format($acc->current_balance ?? 0, 2) }}<br>
                                            @endforeach
                                        </td>

                                        <td>{{ number_format($row['balance'], 2) }}</td>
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
