@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Customer Type</h1>
        <form action="{{ route('customer_types.update', $customerType) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="distribution_party_id" class="form-label">Distribution Party</label>
                <select name="distribution_party_id" id="distribution_party_id" class="form-control" required>
                    <option value="" disabled>Select Distribution Party</option>
                    @foreach($distributionParties as $party)
                        <option value="{{ $party->id }}" {{ $customerType->distribution_party_id == $party->id ? 'selected' : '' }}>
                            {{ $party->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Customer Type Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $customerType->name) }}" required>
            </div>
            <div class="mb-3">
                <label for="number" class="form-label">Number</label>
                <input type="text" name="number" id="number" class="form-control" value="{{ old('number', $customerType->number) }}" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $customerType->address) }}" required>
            </div>
            <div class="mb-3">
                <label for="shop_name" class="form-label">Shop Name</label>
                <input type="text" name="shop_name" id="shop_name" class="form-control" value="{{ old('shop_name', $customerType->shop_name) }}" required>
            </div>
            <div class="mb-3">
                <label for="shop_address" class="form-label">Shop Address</label>
                <input type="text" name="shop_address" id="shop_address" class="form-control" value="{{ old('shop_address', $customerType->shop_address) }}" required>
            </div>
            <!-- <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="1" {{ $customerType->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $customerType->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div> -->
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control">{{ old('description', $customerType->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
