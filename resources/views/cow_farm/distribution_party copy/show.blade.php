@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Distribution Party Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Name: {{ $distributionParty->name }}</h5>
            <p class="card-text">Status: {{ $distributionParty->status ? 'Active' : 'Inactive' }}</p>
            <p class="card-text">Description: {{ $distributionParty->description }}</p>
            <p class="card-text">Daily Milk: {{ $distributionParty->dailyMilk->name ?? 'N/A' }}</p>
        </div>
    </div>
    <a href="{{ route('distribution_parties.index') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
@endsection
