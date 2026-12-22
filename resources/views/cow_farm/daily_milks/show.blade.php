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
                    <p>Name: {{ $dailyMilk->name }}</p>
                    <p>Quantity: {{ $dailyMilk->quantity }}</p>
                    <p>Date: {{ $dailyMilk->date }}</p>
                </div><!-- /.card-body -->
              </div>
        </div>
    </div>
</div>


@endsection