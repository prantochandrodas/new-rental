@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <a href="{{ route('milk_adjust_entries.create') }}" class="btn btn-success pull-right"><i
                                class="fa fa-plus" aria-hidden="true"></i> যোগ করুন</a>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                স্টক এডজাষ্টমেন্ট এন্ট্রি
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
                        <form action="{{ route('milk_adjust_entries.index') }}" method="POST">
                            @csrf
                            <div class="row p-3">

                                <div class="col-lg-3 my-2">
                                    <label class="" for="type_id">এডজাষ্টমেন্ট টাইপ</label>
                                    <select class="form-control " name="type_id" id="type_id">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($adjustment_type as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('type_id', request('type_id')) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-3  my-2">
                                    <label class="" for="start_date">শুরুর তারিখ</label>
                                    <input value="{{ old('start_date', request('start_date')) }}" type="date"
                                        id="start_date" class="form-control" name="start_date" />

                                </div>
                                <div class="col-lg-3  my-2">
                                    <label class="" for="end_date">শেষ তারিখ</label>
                                    <input value="{{ old('end_date', request('end_date')) }}" type="date" id="end_date"
                                        class="form-control" name="end_date" />
                                </div>


                                <div class="col-lg-1 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success btn-block" id="filter">
                                        <i class="fa fa-search"></i> সার্চ
                                    </button>
                                </div>
                                <div class="col-lg-2 mb-3 d-flex align-items-end">
                                    <button onClick="printArea('printableArea');" class="btn btn-warning float-end ">
                                        <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                    </button>
                                </div>

                            </div>
                        </form>


                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div id="printableArea">
                            <div class="row">
                                <div class="col-sm-12 text-center">
                                    <h2 class="font-weight-bold text-primary">{{ $company_name }}</h2>
                                    <h5 class="text-muted"><strong>স্টক এডজাষ্টমেন্ট রিপোর্ট</strong></h5>
                                    <p class="text-muted">
                                        {{ \Carbon\Carbon::parse($start_date)->format('F j, Y') }} -
                                        {{ \Carbon\Carbon::parse($end_date)->format('F j, Y') }}
                                    </p>
                                </div>
                            </div>
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr class="bg-info text-center">
                                        <th>#</th>
                                        <th>Milk Stock Adjust</th>
                                        <th>Date</th>
                                        <th>Product Item</th>
                                        <th>Liter Loss</th>
                                        <th class="no-print-column">Status</th>
                                        <th class="no-print-column">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    @php
                                        $serial =
                                            ($milkAdjustEntries->currentPage() - 1) * $milkAdjustEntries->perPage();
                                        $totalLoss = 0;
                                    @endphp
                                    @forelse($milkAdjustEntries as $entry)
                                        @php
                                            $totalLoss += $entry->liter_loss;
                                        @endphp
                                        <tr>
                                            <td>{{ ++$serial }}</td>
                                            <td>{{ $entry->milkStockAdjust->name }}</td>
                                            <td>{{ $entry->date }}</td>
                                            <td>{{ $entry->productItem->name }}</td>
                                            <td>{{ $entry->liter_loss }}</td>
                                            <td class="no-print-column">
                                                <button
                                                    class="btn btn-sm {{ $entry->status ? 'btn-success' : 'btn-danger' }}"
                                                    id="status-btn-{{ $entry->id }}"
                                                    onclick="changeStatus('{{ $entry->id }}')">
                                                    {{ $entry->status ? 'Active' : 'Inactive' }}
                                                </button>
                                            </td>
                                            <td class="no-print-column">
                                                <a href="{{ route('milk_adjust_entries.edit', $entry) }}"
                                                    class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</a>
                                                <!-- <form action="{{ route('milk_adjust_entries.destroy', $entry) }}" method="POST" style="display:inline;">
                                                                                                                                                                                                                                                        @csrf
                                                                                                                                                                                                                                                        @method('DELETE')
                                                                                                                                                                                                                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                                                                                                                                                                                                                    </form> -->
                                                <!-- <a href="{{ route('milk_adjust_entries.show', $entry) }}" class="btn btn-info">View</a> -->
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">No Milk Adjust Entries found.</td>
                                        </tr>
                                    @endforelse
                                    <tr>
                                        <td colspan="4">মোট </td>
                                        <td>{{ $totalLoss }}</td>
                                        <td class="no-print-column"></td>
                                        <td class="no-print-column"> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4">সর্বমোট: </td>
                                        <td>{{ $totalMillk }}</td>
                                        <td class="no-print-column"></td>
                                        <td class="no-print-column"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{ $milkAdjustEntries->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function printArea(divId) {
            var printContents = document.getElementById(divId).innerHTML;
            var printStyles = `
            <style>
                @media print {
                    .no-print-column {
                        display: none;
                    }
                }
            </style>
        `;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printStyles + printContents;


            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>

    <script>
        function changeStatus(id) {
            if (confirm('Are you sure you want to change the status?')) {
                fetch(`/milk_adjust_entries/${id}/status`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const button = document.getElementById(`status-btn-${id}`);
                            if (data.status) {
                                button.innerHTML = 'Active';
                                button.classList.remove('btn-danger');
                                button.classList.add('btn-success');
                            } else {
                                button.innerHTML = 'Inactive';
                                button.classList.remove('btn-success');
                                button.classList.add('btn-danger');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Something went wrong!');
                    });
            }
        }
    </script>
@endsection
