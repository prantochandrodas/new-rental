@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Milk Entry</h1>
    <form action="{{ route('milk_entries.update', $milkEntry->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="dailymilk_id" class="form-label">Daily Milk</label>
            <select name="dailymilk_id" id="dailymilk_id" class="form-control">
                @foreach($dailyMilks as $dailyMilk)
                    <option value="{{ $dailyMilk->id }}" {{ $milkEntry->dailymilk_id == $dailyMilk->id ? 'selected' : '' }}>
                        {{ $dailyMilk->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ $milkEntry->date }}">
        </div>
        <div class="mb-3">
            <label for="liter" class="form-label">Liters</label>
            <input type="number" step="0.01" name="liter" id="liter" class="form-control" value="{{ $milkEntry->liter }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
