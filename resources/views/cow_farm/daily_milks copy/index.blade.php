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
                    @foreach ($dailyMilks as $dailyMilk)
                        <tr>
                            <td>{{ $dailyMilk->name }}</td>
                            <!-- <td>{{ $dailyMilk->quantity }}</td>
                            <td>{{ $dailyMilk->date }}</td> -->
                            <td>
                                <a href="{{ route('daily_milks.show', $dailyMilk->id) }}">Show</a>
                                <a href="{{ route('daily_milks.edit', $dailyMilk->id) }}">Edit</a>
                                <form action="{{ route('daily_milks.destroy', $dailyMilk->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </div><!-- /.card-body -->
              </div>
        </div>
    </div>
</div>


@endsection