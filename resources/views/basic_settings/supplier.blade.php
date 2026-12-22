@extends('layouts.app')

@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        সার্ভিস প্রোভাইডার লিস্ট
                        <button class="btn btn-sm btn-success pull-right" data-toggle="modal" data-target="#modal-add">
                            <i class="fa fa-plus" aria-hidden="true"></i>  সার্ভিস প্রোভাইডার যোগ করুন
                        </button>
                    </h3> 
                </div> <!-- /.card-body -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-right">
                            <a href="{{url('supplier-print')}}" target="_blank" class="btn btn-warning float-end m-2">
                                <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট 
                            </a>
                            <a href="{{url('supplier-pdf')}}" target="_blank" class="btn  btn-danger float-end m-2">
                                <i class="fas fa-file-pdf" aria-hidden="true"></i> পিডিএফ 
                            </a>
                        </div>
                    </div>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-info text-center">
                                <th>আইডি</th>
                                <th>নাম</th>
                                <th>কোম্পানি</th>
                                <th>মোবাইল</th>
                                <th>যোগাযোগকৃত ব্যক্তির নাম</th>
                                <th>যোগাযোগকৃত ব্যক্তির মোবাইল</th>
                                <th>ইমেইল</th>
                                <th>ঠিকানা</th>
                                <th>অন্যান্য বিবরণ</th>
                                <th>নোট</th>
                                <th>স্ট্যাটাস</th>
                                <th>অ্যাকশান</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($supplier_data as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->company->name }}</td>
                                <td>{{ $item->mobile }}</td>
                                <td>{{ $item->contact_person_name }}</td>
                                <td>{{ $item->contact_person_mobile }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->address }}</td>
                                <td>{{ $item->other_details }}</td>
                                <td>{{ $item->note }}</td>
                                <td>
                                    @if ($item->status == '1')
                                        <a href="{{ route('change-supplier-status',['0',$item->id]) }}" class="text-success text-bold">Active</a>
                                    @else
                                        <a href="{{ route('change-supplier-status',['1',$item->id]) }}" class="text-danger text-bold">Inactive</a>
                                    @endif
                                </td>
                                <td>
                                    <button data-toggle="modal" onclick="load_edit_body('{{$item->id}}','{{$item->name}}','{{$item->mobile}}','{{$item->email}}','{{$item->address}}','{{$item->other_details}}','{{$item->contact_person_name}}','{{$item->contact_person_mobile}}','{{$item->note}}')" data-target="#modal-edit" class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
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
          <h4 class="modal-title">সার্ভিস প্রোভাইডার যোগ করুন</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{ route('save-supplier') }}" method="post" enctype="multipart/form-data">
            @csrf
        <div class="modal-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">নাম <i
                            class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="name"
                            placeholder=" সার্ভিস প্রোভাইডার  নাম" required>
                    </div>
                </div>
                
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">মোবাইল <i
                            class="text-danger">*</i></label>
                        <input type="number" class="form-control" name="mobile"
                            placeholder="মোবাইল নম্বর" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">ইমেইল</label>
                        <input type="email" class="form-control" name="email"
                            placeholder="ইমেইল">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">ঠিকানা</label>
                        <input type="text" class="form-control" name="address"
                            placeholder="ঠিকানা">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">অন্যান্য বিবরণ</label>
                        <input type="text" class="form-control" name="other_details"
                            placeholder="অন্যান্য বিবরণ">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">যোগাযোগকৃত ব্যক্তির নাম<i
                            class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="contact_person_name"
                            placeholder="যোগাযোগকৃত ব্যক্তির নাম" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">যোগাযোগকৃত ব্যক্তির মোবাইল <i
                            class="text-danger">*</i></label>
                        <input type="number" class="form-control" name="contact_person_mobile"
                            placeholder="যোগাযোগকৃত ব্যক্তির মোবাইল" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">নোট</label>
                        <textarea type="text" cols="3" rows="3" class="form-control" name="note"
                            placeholder="নোট"></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ</button>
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
          <h4 class="modal-title">আপডেট  সার্ভিস প্রোভাইডার </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{ route('update-supplier') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id"  id="supplier_id">
        <div class="modal-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">নাম<i
                            class="text-danger">*</i></label>
                        <input type="text" id="name" class="form-control" name="name"
                            placeholder="সার্ভিস প্রোভাইডার  নাম" required>
                    </div>
                </div>
                
                
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">মোবাইল<i
                            class="text-danger">*</i></label>
                        <input type="number" class="form-control" name="mobile"
                            placeholder="মোবাইল নাম্বার" id="mobile" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">ইমেইল</label>
                        <input type="email" class="form-control" name="email" id="email"
                            placeholder="ইমেইল">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">ঠিকানা</label>
                        <input type="text" class="form-control" name="address"
                            placeholder="ঠিকানা" id="address">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">অন্যান্য বিবরণ</label>
                        <input type="text" class="form-control" name="other_details"
                            placeholder="অন্যান্য বিবরণ" id="other_details">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">যোগাযোগকৃত ব্যক্তির নাম<i
                            class="text-danger">*</i></label>
                        <input type="text" class="form-control" name="contact_person_name" id="contact_person_name"
                            placeholder="যোগাযোগকৃত ব্যক্তির নাম" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">যোগাযোগকৃত ব্যক্তির মোবাইল<i
                            class="text-danger">*</i></label>
                        <input type="number" class="form-control" name="contact_person_mobile" id="contact_person_mobile"
                            placeholder="যোগাযোগকৃত ব্যক্তির মোবাইল" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="mb-3">
                        <label class="form-label">নোট</label>
                        <textarea id="note" type="text" cols="3" rows="3" class="form-control" name="note"
                            placeholder="নোট"></textarea>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ</button>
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
    function load_edit_body(supplier_id, name, mobile, email, address, other_details, contact_person_name, contact_person_mobile, note) {
        $('#supplier_id').val(supplier_id);
        $('#name').val(name);
        $('#mobile').val(mobile);
        $('#email').val(email);
        $('#address').val(address);
        $('#other_details').val(other_details);
        $('#contact_person_name').val(contact_person_name);
        $('#contact_person_mobile').val(contact_person_mobile);
        $('#note').val(note);
    }
</script>

@endsection

