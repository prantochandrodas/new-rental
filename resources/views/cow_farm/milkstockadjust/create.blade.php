@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Create Milkstockadjust</h1>

        <form action="{{ route('milkstockadjust.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <!-- <div class="form-group">
                <label for="status">Status</label>
                <input type="number" name="status" class="form-control" required>
            </div> -->

            <button type="submit" class="btn btn-success">Save</button>
        </form>
    </div>
@endsection


















