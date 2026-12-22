@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <h3 class="card-title">
                            তারিখ অনুযায়ী খাদ্য গ্রহণ রিপোর্ট
                        </h3>
                    </div>

                    <div class="card-body p-3">

                        {{-- Date Range Filter --}}
                        <form method="GET" class="row mb-3">
                            <div class="col-md-3">
                                <label>শুরু তারিখ</label>
                                <input type="date" name="from_date" class="form-control" value="{{ $from }}">
                            </div>

                            <div class="col-md-3">
                                <label>শেষ তারিখ</label>
                                <input type="date" name="to_date" class="form-control" value="{{ $to }}">
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary w-100">
                                    দেখুন
                                </button>
                            </div>
                        </form>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>পশুর নাম / কোড</th>
                                    @foreach ($items as $item)
                                        <th>
                                            {{ $item->name }}
                                            ({{ $item->unit->name ?? '' }})
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($cattels as $cattel)
                                    <tr>
                                        <td>{{ $cattel->code }}</td>

                                        @foreach ($items as $item)
                                            <td>
                                                {{ $feedMatrix[$cattel->id][$item->id] ?? 0 }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if (empty($feedMatrix))
                            <div class="alert alert-warning mt-3">
                                এই তারিখ রেঞ্জে কোনো তথ্য পাওয়া যায়নি
                            </div>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
