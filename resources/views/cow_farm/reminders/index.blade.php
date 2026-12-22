@extends('layouts.app')

@section('content')
    <div class="container-fluid pt-3">

        {{-- Vaccine Reminders --}}
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-syringe mr-1"></i>
                    ভ্যাকসিন রিমাইন্ডার
                    <span class="badge badge-warning ml-2">{{ $vaccineReminders->count() }}</span>
                </h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>গবাদিপশু কোড</th>
                            <th>ভ্যাকসিন</th>
                            <th>রিমাইন্ডার তারিখ</th>
                            <th>পরবর্তী ভ্যাকসিন তারিখ</th>
                            <th>অবস্থা</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vaccineReminders as $record)
                            @php
                                $next = $record->next_apply_date
                                    ? \Carbon\Carbon::parse($record->next_apply_date)
                                    : null;
                                $overdue = $next && $next->lt($today);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $record->cattel->code ?? 'N/A' }}</td>
                                <td>{{ $record->item->name ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($record->reminder_apply_date)->format('d M Y') }}</td>
                                <td>{{ $next ? $next->format('d M Y') : '-' }}</td>
                                <td>
                                    @if ($overdue)
                                        <span class="badge badge-danger">সময় পার হয়েছে</span>
                                    @else
                                        <span class="badge badge-warning">শীঘ্রই</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">কোন ভ্যাকসিন রিমাইন্ডার নেই</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Stock Reminders --}}
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-box mr-1"></i>
                    স্টক রিমাইন্ডার
                    <span class="badge badge-danger ml-2">{{ $stockReminders->count() }}</span>
                </h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>আইটেম</th>
                            <th>বর্তমান স্টক</th>
                            <th>ন্যূনতম স্টক</th>
                            <th>ঘাটতি</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockReminders as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <a href="{{ route('item.index') }}">{{ $item->name ?? 'Item' }}</a>
                                </td>
                                <td>
                                    <span class="badge {{ $item->current_stock <= 0 ? 'badge-danger' : 'badge-warning' }}">
                                        {{ $item->current_stock }}
                                    </span>
                                </td>
                                <td>{{ $item->minimum_stock }}</td>
                                <td>{{ max($item->minimum_stock - $item->current_stock, 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">কোন স্টক রিমাইন্ডার নেই</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
