@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $productItem->name }}</h1>
    <p><strong>Price:</strong> {{ $productItem->price }}</p>
    <p><strong>Status:</strong> {{ $productItem->status == 1 ? 'Active' : 'Inactive' }}</p>
    <a href="{{ route('product-items.index') }}" class="btn btn-secondary">Back to List</a>
</div>
@endsection
