@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Customer Type Details</h1>
        <div class="mb-3">
            <strong>Distribution Party:</strong> {{ $customerType->distributionParty->name }}
        </div>
        <div class="mb-3">
            <strong>Customer Type Name:</strong> {{ $customerType->name }}
        </div>
        <div class="mb-3">
            <strong>Number:</strong> {{ $customerType->number }}
        </div>
        <div class="mb-3">
            <strong>Address:</strong> {{ $customerType->address }}
        </div>
        <div class="mb-3">
            <strong>Shop Name:</strong> {{ $customerType->shop_name }}
        </div>
        <div class="mb-3">
            <strong>Shop Address:</strong> {{ $customerType->shop_address }}
        </div>
        <div class="mb-3">
            <strong>Status:</strong> {{ $customerType->status == 1 ? 'Active' : 'Inactive' }}
        </div>
        <div class="mb-3">
            <strong>Description:</strong> {{ $customerType->description }}
        </div>

        <a href="{{ route('customer_types.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('customer_types.edit', $customerType) }}" class="btn btn-warning">Edit</a>
    </div>
@endsection
