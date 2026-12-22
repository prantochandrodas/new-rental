@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Product Item</h1>

        <form action="{{ route('product-items.update', $productItem->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control" id="name" value="{{ $productItem->name }}"
                    required>
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" name="price" class="form-control" id="price" value="{{ $productItem->price }}"
                    step="0.01">
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" class="form-control" id="status" required>
                    <option value="1" {{ $productItem->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $productItem->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
