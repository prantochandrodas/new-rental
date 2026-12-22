@extends('layouts.app')
@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        সরবরাহকারীর প্রাপ্য তালিকা
                    </h3> 
                </div> <!-- /.card-body -->
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-12 text-right">
                            <a href="{{url('supplier-due-print')}}" target="_blank" class="btn btn-warning float-end m-2">
                                <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট 
                            </a>
                            <a href="{{url('supplier-due-pdf')}}" target="_blank" class="btn  btn-danger float-end m-2">
                                <i class="fas fa-file-pdf" aria-hidden="true"></i>পিডিএফ 
                            </a>
                        </div>
                    </div>

                    <table class="table table-bordered text-center">
                        <thead class="bg-info">
                            <tr>
                                {{-- <th>Project</th> --}}
                                <th>সার্ভিস প্রোভাইডার</th>
                                <th>বকেয়া পরিমাণ</th>
                                <th> অ্যাকশান</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($due_data as $item)
                            <tr>
                                {{-- <td>{{ $item->project->name }}</td> --}}
                                <td>{{ $item->provider ? $item->provider->name : ''}}</td>
                                <td  class="">Tk. {{ $item->due_amount }}</td>
                                <td class=" text-center">
                                    <a class="btn btn-info" href="{{url('supplier-log/'.$item->provider->id)}}">View Log</a>
                                </td>
                            </tr>
                            
                            @endforeach
                            
                        </tbody>
                    </table>

                    
                </div>
            </div>
        </div>
    </div>
</div>

@endsection