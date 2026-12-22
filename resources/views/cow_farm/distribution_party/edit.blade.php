@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Distribution Party</h1>
    <form action="{{ route('distribution_parties.update', $distributionParty->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="dailymilk_id" class="form-label">Daily Milk</label>
            <select name="dailymilk_id" id="dailymilk_id" class="form-select" required>
                <option value="" disabled>Select Daily Milk</option>
                @foreach($dailyMilks as $dailyMilk)
                    <option value="{{ $dailyMilk->id }}" {{ $dailyMilk->id == $distributionParty->dailymilk_id ? 'selected' : '' }}>
                        {{ $dailyMilk->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $distributionParty->name }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{ $distributionParty->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
