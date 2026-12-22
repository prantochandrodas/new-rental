@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            Create Milk Adjust Entry
                        </h3>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <form action="{{ route('milk_adjust_entries.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="milkstockadjusts_id">Milk Stock Adjust</label>
                                <select name="milkstockadjusts_id" id="milkstockadjusts_id" class="form-control">
                                    <option value="">Select Please</option>
                                    @foreach ($milkStockAdjusts as $adjust)
                                        <option value="{{ $adjust->id }}">{{ $adjust->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="product_items_id">Product Item</label>
                                <select name="product_items_id" id="product_items_id" class="form-control">
                                    <option value="">Select Please</option>
                                    @foreach ($productItems as $productItem)
                                        <option value="{{ $productItem->id }}">{{ $productItem->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="total_milk_collected">Total Milk Stock</label>
                                <input type="number" id="total_milk_collected" class="form-control"
                                    value="{{ $totalMilkCollected }}" readonly>
                            </div>

                            <div class="form-group">
                                <label for="liter_loss">Liter Loss</label>
                                <input type="number" name="liter_loss" id="liter_loss" class="form-control" step="0.01"
                                    required>
                            </div>
                            @php
                                $currentMonthStart = now()->startOfMonth()->toDateString();
                                $currentMonthEnd = now()->endOfMonth()->toDateString();
                            @endphp
                            <div class="form-group">
                                <label for="date">Date</label>
                                <input type="date" name="date" id="date" class="form-control"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>

                            <button type="submit" class="btn btn-success mt-2">Save</button>
                            <a href="{{ route('milk_adjust_entries.index') }}" class="btn btn-info mt-2">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
@endpush
