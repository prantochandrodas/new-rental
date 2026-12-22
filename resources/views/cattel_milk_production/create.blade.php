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
                        <h3 class="card-title"> গবাদি পশুর দুধ উৎপাদন</h3>
                    </div>

                    <div class="card-body p-3">
                        <form action="{{ route('cattel-milk-production.store') }}" method="POST">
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
                                        <th>সকালের উৎপাদন</th>
                                        <th>বিকেল উৎপাদন</th>
                                        <th>রাতের উৎপাদন</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($cattels as $cattel)
                                        @php
                                            $key = $cattel->id;
                                            $lastMorningQty = isset($lastFeeds[$key])
                                                ? $lastFeeds[$key]->last()->morning_production
                                                : '';
                                            $lastAfternooQty = isset($lastFeeds[$key])
                                                ? $lastFeeds[$key]->last()->afternoon_production
                                                : '';
                                            $lastNightQty = isset($lastFeeds[$key])
                                                ? $lastFeeds[$key]->last()->night_production
                                                : '';
                                        @endphp
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="rowCheck" data-row="{{ $cattel->id }}"
                                                    name="cattel_id[]" value="{{ $cattel->id }}">
                                            </td>
                                            <td>{{ $cattel->code ?? '' }}</td>
                                            <td>{{ $cattel->category->name ?? '' }}</td>
                                            <td>{{ $cattel->breed->name ?? '' }}</td>
                                            <td>
                                                <input type="number" class="form-control rowInput-{{ $cattel->id }}"
                                                    name="morning_production[{{ $cattel->id }}]" disabled
                                                    value="{{ $lastMorningQty ?? 0 }}" step="any">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control rowInput-{{ $cattel->id }}"
                                                    name="after_noon[{{ $cattel->id }}]" disabled
                                                    value="{{ $lastAfternooQty ?? 0 }}" step="any">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control rowInput-{{ $cattel->id }}"
                                                    name="night[{{ $cattel->id }}]" disabled
                                                    value="{{ $lastNightQty ?? 0 }}" step="any">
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
                    if (!checked) input.value = '';
                });
            });
        });

        // Per Row Check
        document.querySelectorAll('.rowCheck').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                let rowId = this.getAttribute('data-row');

                document.querySelectorAll('.rowInput-' + rowId).forEach(function(input) {
                    input.disabled = !checkbox.checked;
                    if (!checkbox.checked) input.value = '';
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
