@extends('layouts.app')

@section('content')

<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        Edit Milk Adjust Entry
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('milk_adjust_entries.update', $milkAdjustEntry) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="milkstockadjusts_id">Milk Stock Adjust</label>
                            <select name="milkstockadjusts_id" id="milkstockadjusts_id" class="form-control">
                                @foreach ($milkStockAdjusts as $adjust)
                                    <option value="{{ $adjust->id }}" {{ $milkAdjustEntry->milkstockadjusts_id == $adjust->id ? 'selected' : '' }}>{{ $adjust->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="product_items_id">Product Item</label>
                            <select name="product_items_id" id="product_items_id" class="form-control">
                                @foreach ($productItems as $item)
                                    <option value="{{ $item->id }}" {{ $milkAdjustEntry->product_items_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="liter_loss">Liter Loss</label>
                            <input type="text" name="liter_loss" id="liter_loss" class="form-control" value="{{ $milkAdjustEntry->liter_loss }}" required>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary mt-2">Update</button>
                            <a href="{{ route('milk_adjust_entries.index') }}"  class="btn btn-danger mt-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
