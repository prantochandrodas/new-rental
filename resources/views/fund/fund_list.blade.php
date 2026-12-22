@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <button class="btn btn-success pull-right" data-toggle="modal" data-target="#modal-add">
                            <i class="fa fa-plus" aria-hidden="true"></i> তহবিল যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                তহবিলের তালিকা
                            </h3>
                            <button class="btn btn-success" onclick="window.history.back();">
                                <svg style="width: 20px;" fill="#ffffff" viewBox="0 0 24 24" id="left-arrow"
                                    xmlns="http://www.w3.org/2000/svg" class="icon line">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path id="primary" d="M21,12H3M6,9,3,12l3,3"
                                            style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.5;">
                                        </path>
                                    </g>
                                </svg>
                                পিছনে
                            </button>
                        </div>

                    </div> <!-- /.card-body -->
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>ক্র/নং</th>
                                    <th>নাম</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fund_data as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            <button data-toggle="modal"
                                                onclick="load_edit_body('{{ $item->id }}','{{ $item->name }}','{{ $item->account_no }}','{{ $item->branch }}','{{ $item->details }}')"
                                                data-target="#modal-edit" class="btn btn-sm btn-info"><i
                                                    class="fas fa-edit"></i> Edit</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>





    <!-- Add Modal -->
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">তহবিল যোগ করুন</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save-fund') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">নাম</label>
                                    <input type="text" class="form-control input-div-height" name="name"
                                        placeholder="তহবিলের নাম">
                                </div>
                            </div>
                            {{-- <div class="col-lg-12">
                    <div class="mb-3 input-parent-div">
                        <label class="form-label input-label-div">Account No</label>
                        <input type="text" class="form-control input-div-height" name="account_no"
                            placeholder="Account No">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3 input-parent-div">
                        <label class="form-label input-label-div">Branch</label>
                        <input type="text" class="form-control input-div-height" name="branch"
                            placeholder="Your Branch">
                    </div>
                </div> --}}
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">বিস্তারিত</label>
                                    <input type="text" class="form-control input-div-height" name="details"
                                        placeholder="বিস্তারিত">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->



    <!-- Edit Modal -->
    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">তহবিলের আপডেট</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('update-fund') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="fund_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">নাম</label>
                                    <input type="text" id="name" class="form-control input-div-height"
                                        name="name" placeholder="নাম">
                                </div>
                            </div>
                            {{-- <div class="col-lg-12">
                    <div class="mb-3 input-parent-div">
                        <label class="form-label input-label-div">Account No</label>
                        <input type="text"  id="account_no" class="form-control input-div-height" name="account_no"
                            placeholder="Your account_no">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3 input-parent-div">
                        <label class="form-label input-label-div">Branch</label>
                        <input type="text" class="form-control input-div-height" id="branch" name="branch"
                            placeholder="Your branch">
                    </div>
                </div> --}}
                            <div class="col-lg-12">
                                <div class="mb-3 input-parent-div">
                                    <label class="form-label input-label-div">বিস্তারিত</label>
                                    <input type="text" class="form-control input-div-height" id="details"
                                        name="details" placeholder="বিস্তারিত">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <script>
        function load_edit_body(fund_id, name, account_no, branch, details) {
            $('#fund_id').val(fund_id);
            $('#name').val(name);
            $('#account_no').val(account_no);
            $('#branch').val(branch);
            $('#details').val(details);
        }
    </script>
@endsection
