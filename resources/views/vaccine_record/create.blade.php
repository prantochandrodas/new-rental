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
                        <h3 class="card-title"> ভ্যাকসিন প্রদান রেকর্ড এন্ট্রি</h3>
                    </div>
                    <form action="{{ route('vaccine-record-entry') }}">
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
                            <form action="{{ route('vaccine-record-store') }}" method="POST">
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
                                                <th>{{ $item->name }} ({{ $item->unit->name ?? '' }})</th>
                                            @endforeach
                                            <th>পরবর্তী ভ্যাকসিন তারিখ</th>
                                            <th>পরবর্তী রিমান্ডার তারিখ</th>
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

                                                <td>
                                                    <input type="date" name="next_apply_date[{{ $cattel->id }}]"
                                                        class="form-control rowInput rowInput-{{ $cattel->id }} next-date"
                                                        disabled>
                                                </td>
                                                <td>
                                                    <input type="date" name="reminder_apply_date[{{ $cattel->id }}]"
                                                        class="form-control rowInput rowInput-{{ $cattel->id }} reminder-date"
                                                        disabled>
                                                </td>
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
        const checkAll = document.getElementById('checkAll');

        // একটা row enable/disable করা
        function toggleRow(checkbox) {
            const rowId = checkbox.getAttribute('data-row');
            const checked = checkbox.checked;

            document.querySelectorAll('.rowInput-' + rowId).forEach(function(input) {
                input.disabled = !checked;
            });

            // নতুন check করলে, অন্য row তে যে date বসানো আছে সেটা এই row তেও বসবে
            if (checked) {
                fillFromExisting(rowId, 'next-date');
                fillFromExisting(rowId, 'reminder-date');
            }
        }

        // অন্য checked row থেকে প্রথম পাওয়া date এই row তে বসানো (যদি ফাঁকা থাকে)
        function fillFromExisting(rowId, cls) {
            const target = document.querySelector('.rowInput-' + rowId + '.' + cls);
            if (!target || target.value) return;

            const filled = Array.from(document.querySelectorAll('.' + cls)).find(function(el) {
                return el !== target && !el.disabled && el.value;
            });

            if (filled) target.value = filled.value;
        }

        // কোনো date input বদলালে checked সব row তে একই date বসবে
        function syncDates(cls) {
            document.querySelectorAll('.' + cls).forEach(function(input) {
                input.addEventListener('change', function() {
                    const value = this.value;
                    document.querySelectorAll('.rowCheck:checked').forEach(function(checkbox) {
                        const rowInput = document.querySelector(
                            '.rowInput-' + checkbox.getAttribute('data-row') + '.' + cls
                        );
                        if (rowInput) rowInput.value = value;
                    });
                });
            });
        }

        // Check All
        if (checkAll) {
            checkAll.addEventListener('change', function() {
                document.querySelectorAll('.rowCheck').forEach(function(checkbox) {
                    checkbox.checked = checkAll.checked;
                    toggleRow(checkbox);
                });
            });
        }

        // Per Row
        document.querySelectorAll('.rowCheck').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                toggleRow(this);
            });
        });

        syncDates('next-date');
        syncDates('reminder-date');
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
