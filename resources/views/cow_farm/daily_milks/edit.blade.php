@extends('layouts.app')

@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                       Daily Milk
                    </h3> 
                </div> <!-- /.card-body -->
                <div class="card-body">
                    <form action="{{ route('daily_milks.update', $dailyMilk->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $dailyMilk->name }}">
                        <input type="number" step="0.01" name="quantity" value="{{ $dailyMilk->quantity }}">
                        <input type="date" name="date" value="{{ $dailyMilk->date }}">
                        <button type="submit">Update</button>
                    </form>
                </div><!-- /.card-body -->
              </div>
        </div>
    </div>
</div>


@endsection