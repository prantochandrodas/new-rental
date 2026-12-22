@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Milk Entry</h1>
    <form action="{{ route('milk_entries.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="dailymilk_id" class="form-label">Daily Milk</label>
            <select name="dailymilk_id" id="dailymilk_id" class="form-control">
                <option value="">Select Daily Milk</option>
                @foreach($dailyMilks as $dailyMilk)
                    <option value="{{ $dailyMilk->id }}">{{ $dailyMilk->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" class="form-control">
        </div>
        <div class="mb-3">
            <label for="liter" class="form-label">Liters</label>
            <input type="number" step="0.01" name="liter" id="liter" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection
