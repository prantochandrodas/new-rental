@extends('layouts.app')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice__display{
        padding-left: 15px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover{
        background: transparent;
        color: white;
    }
</style>
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title col-sm-11">
                        Capital List
                    </h3>
                    <button class="text-end col-sm-1 btn btn-success btn-sm"  data-toggle="modal"
                    data-target="#exampleModal" >+Add</button> 
                </div> <!-- /.card-body -->
                <div class="card-body p-3">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-info">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Capital Amount</th>
                                <th>Entry Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; @endphp
                          @foreach($capitals as $v_capital)
                          <tr>
                            <td>{{++$i}}</td>
                            <td>{{$v_capital->category->category_name}}</td>
                            <td>{{$v_capital->capital_amount}}</td>
                            <td>{{$v_capital->date}}</td>
                            <td>
                                <a data-toggle="modal"
                                    data-target=".update-modal-{{$v_capital->id}}"
                                    style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                   <i class="fas fa-edit"></i>
                                </a>
                                {{-- <a href="{{route('category-delete',$v_capital->id)}}"
                                    onclick="return confirm('Are you sure you want to delete?');"
                                    style="padding: 2px;" class="delete btn btn-xs btn-danger  mr-1">
                                    <i class="fas fa-trash"></i>
                                </a> --}}
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                    </table>

                    <div class="row pt-3">
                        <div class="col-lg-12">
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade create_modal" id="exampleModal"
    tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-center">
                <h5 >Add Capital</h5>
                <button type="button" class="close"
                data-dismiss="modal">&times;</button>
            </div>
            <form action="{{route('capital-store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body"> 
                   <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Category Name</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <select name="category_id" id="" class="form-control">
                                <option value="">Select A Category</option>
                                @foreach($categories as $category)
                                    <option value="{{$category->id}}">{{$category->category_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                   <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Bank Name</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <select name="bank_id" id="bank_id" class="form-control" onchange="filterAccount()">
                                <option value="">Select A Bank</option>
                                @foreach($banks as $bank)
                                    <option value="{{$bank->id}}">{{$bank->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                   <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Bank Account</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <select name="account_id" id="account_id" class="form-control">
                                <option value="">Select An Account </option>
                                @foreach($accounts as $account)
                                    <option value="{{$account->id}}">{{$account->account_no}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                   <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Capital Amount</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <input type="text" name="capital_amount" class="form-control">
                        </div>
                    </div>
                   <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Date</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <input type="date" name="entry_date" class="form-control" value="{{date('Y-m-d')}}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>

@foreach($capitals as $capital)
<div class="modal fade update update-modal-{{$capital->id}}" id="exampleModal"
    tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-center">
                <h5 >Edit Capital Information</h5>
                <button type="button" class="close"
                data-dismiss="modal">&times;</button>
            </div>
            <form action="{{route('capital-update',$capital->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body"> 
                   <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Category Name</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <select name="category" id="" class="form-control">
                                @foreach($categories as $v_category)
                                <option value="{{$v_category->id}}" @if($v_category->id == $capital->category_id) selected @endif >{{$v_category->category_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Capital Amount</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <input type="text" name="edit_capital_amount" class="form-control" value="{{$capital->capital_amount}}">
                        </div>
                    </div>
                   <div class="form-group row pt-3">
                        <label for="category_name" class="col-sm-3 col-form-label">Date</label>
                        <label for="" class="col-sm-1 col-form-label">:</label>
                        <div class="col-sm-8">
                            <input type="date" name="date" class="form-control" value="{{$capital->date}}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endforeach
@endsection
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
<script>
    $(document).ready(function() {
        $('.create_modal').on('shown.bs.modal', function () {
            $('.js-example-basic-multiple').select2();
        });
        $('.update').on('shown.bs.modal', function () {
            $('.js-example-basic-multiple').select2();
        });
    });

    function filterAccount(){
            var bank_id = document.getElementById('bank_id' ).value;
            var url = "{{route('filter-bank-account')}}";
            $.ajax({
                type:"GET",
                url:url,
                data:{bank_id},
                success:function(data){
                    $('#account_id').html('<option value="">Select One</option>');
                    $.each(data, function(key, value) {
                        $('#account_id').append('<option value="' + value.id + '">' + value.account_no +
                            '</option>');
                    });
                },
            });
       }
</script>