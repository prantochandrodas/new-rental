@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Milk Entry Details</h1>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $milkEntry->id }}</td>
        </tr>
        <tr>
            <th>Daily Milk</th>
            <td>{{ $milkEntry->dailyMilk->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ $milkEntry->date }}</td>
        </tr>
        <tr>
            <th>Liters</th>
            <td>{{ $milkEntry->liter }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $milkEntry->status ? 'Active' : 'Inactive' }}</td>
        </tr>
    </table>
    <a href="{{ route('milk_entries.index') }}" class="btn btn-secondary">Back to List</a>
</div>
@endsection
