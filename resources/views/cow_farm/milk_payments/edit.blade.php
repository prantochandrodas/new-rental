@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Milk Payment</h2>
    <form action="{{ route('milk_payments.update', $milkPayment->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $milkPayment->name }}" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="1" {{ $milkPayment->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $milkPayment->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
