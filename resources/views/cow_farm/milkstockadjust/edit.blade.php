@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Milkstockadjust</h1>

        <form action="{{ route('milkstockadjust.update', $milkstockadjust->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control" value="{{ $milkstockadjust->name }}" required>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <input type="number" name="status" class="form-control" value="{{ $milkstockadjust->status }}" required>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
@endsection
