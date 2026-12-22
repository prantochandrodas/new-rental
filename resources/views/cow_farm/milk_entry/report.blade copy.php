@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Milk Entries Report</h4>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('milk_entries.report') }}" class="row g-3 align-items-end mb-4">
                        <div class="col-md-5">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="Start Date">
                        </div>
                        <div class="col-md-5">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="End Date">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </form>

                    <!-- Alert Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <!-- Report Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    @foreach($dailyMilks as $dailyMilk)
                                        <th>{{ $dailyMilk->name }}</th>
                                    @endforeach
                                    <th>Total Liter</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $groupedEntries = $milkEntries->groupBy('date');
                                @endphp

                                @foreach($groupedEntries as $date => $entries)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $date }}</td>
                                        @foreach($dailyMilks as $dailyMilk)
                                            <td>
                                                @php
                                                    $liter = $entries->where('dailymilk_id', $dailyMilk->id)->sum('liter');
                                                @endphp
                                                {{ $liter > 0 ? $liter . ' Liters' : 0 }}
                                            </td>
                                        @endforeach
                                        <td>{{ $entries->sum('liter') }} Liters</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Report Summary -->
                    <div class="row mt-4 mb-1">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded shadow-sm">
                                <h5 class="mb-0">Total Entries</h5>
                                <p class="mb-0 text-muted">{{ $milkEntries->count() }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded shadow-sm">
                                <h5 class="mb-0 text-right">Total Milk Collected</h5>
                                <p class="mb-0 text-right text-muted">{{ $totalMilkCollected }} Liters</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-muted">
                    <!-- Generated on {{ now()->format('Y-m-d H:i:s') }} -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
