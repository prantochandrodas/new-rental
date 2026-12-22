@extends('layouts.app')

@section('content')
    <h1>Milk Adjust Entry Details</h1>
    <p><strong>Milk Stock Adjust:</strong> {{ $milkAdjustEntry->milkStockAdjust->name }}</p>
    <p><strong>Product Item:</strong> {{ $milkAdjustEntry->productItem->name }}</p>
    <p><strong>Liter Loss:</strong> {{ $milkAdjustEntry->liter_loss }}</p>
    <p><strong>Status:</strong> {{ $milkAdjustEntry->status == 1 ? 'Active' : 'Inactive' }}</p>
    <a href="{{ route('milk_adjust_entries.index') }}" class="btn btn-primary">Back to List</a>
@endsection
