@extends('layouts.app')

@section('content')
    <style>
        :root {
            --primary: #007bff;
            --success: #28a745;
            --info: #17a2b8;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
        }
    </style>

    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <h3 class="card-title"> খাদ্য প্রদান</h3>
                    </div>
                    <form action="{{ route('daily-feed-entry') }}">
                        <div class="card-body p-3">
                            <div class="row mb-3">

                                <div class="col-md-3">
                                    <label class="form-label">আইটেম ক্যাটাগরি</label>
                                    <select name="food_item_id" id="food_item_id" class="form-control">
                                        <option value="">Select One</option>
                                        @foreach ($itemCategories as $item)
                                            <option value="{{ $item->id }}"
                                                {{ request('food_item_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3" style="display: flex; align-items: end">
                                    <button type="submit" class="btn btn-success ">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    @if ($items->isNotEmpty())
                        <div class="card-body p-3">
                            <form action="{{ route('daily-feed-entry.store') }}" method="POST">
                                @csrf

                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label">তারিখ</label>
                                        <input type="date" name="record_date" class="form-control"
                                            value="{{ date('Y-m-d') }}" required>
                                    </div>

                                </div>

                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="checkAll">
                                            </th>
                                            <th>পশুর নাম / কোড</th>
                                            <th>পশুর লিঙ্গ/প্রকারভেদ</th>
                                            <th>পশুর জাত</th>
                                            @foreach ($items as $item)
                                                @php $stock = $stocks[$item->id] ?? 0; @endphp
                                                <th>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span>{{ $item->name }} ({{ $item->unit->name ?? '' }})</span>
                                                        <span>
                                                            (স্টক:
                                                            {{ rtrim(rtrim(number_format($stock, 2, '.', ''), '0'), '.') }})
                                                        </span>
                                                    </div>
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($cattels as $cattel)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="rowCheck" data-row="{{ $cattel->id }}">
                                                </td>

                                                <td>{{ $cattel->code ?? '' }}</td>
                                                <td>{{ $cattel->category->name ?? '' }}</td>
                                                <td>{{ $cattel->breed->name ?? '' }}</td>

                                                @foreach ($items as $item)
                                                    @php
                                                        $key = $cattel->id . '_' . $item->id;
                                                        $lastQty = isset($lastFeeds[$key])
                                                            ? $lastFeeds[$key]->first()->quantity
                                                            : '';
                                                    @endphp

                                                    <td>
                                                        <input type="number"
                                                            name="food[{{ $cattel->id }}][{{ $item->id }}]"
                                                            class="form-control rowInput rowInput-{{ $cattel->id }}"
                                                            min="0" step="any" value="{{ $lastQty }}"
                                                            disabled>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-success">
                                        সংরক্ষণ করুন
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif



                </div>
            </div>
        </div>
    </div>

    {{-- JS --}}
    <script>
        // Check All
        document.getElementById('checkAll').addEventListener('change', function() {
            let checked = this.checked;

            document.querySelectorAll('.rowCheck').forEach(function(checkbox) {
                checkbox.checked = checked;
                let rowId = checkbox.getAttribute('data-row');

                document.querySelectorAll('.rowInput-' + rowId).forEach(function(input) {
                    input.disabled = !checked;
                });
            });
        });

        // Per Row
        document.querySelectorAll('.rowCheck').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                let rowId = this.getAttribute('data-row');

                document.querySelectorAll('.rowInput-' + rowId).forEach(function(input) {
                    input.disabled = !checkbox.checked;
                });
            });
        });
    </script>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif
    </script>
@endsection
