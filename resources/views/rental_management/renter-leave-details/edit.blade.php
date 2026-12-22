<div class="modal-header bg-info text-center">
    <h5>বাসিন্দা প্রস্থান সংক্রান্ত তথ্য</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<div class="modal-body">
    <form action="{{ route('update_leave_details', $info_id) }}" method="POST" enctype="multipart/form-data">
        <div class="row">
            @csrf
            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="update_property">সম্পত্তি <i class="text-danger">*</i></label>
                <select name="update_property" id="update_property" class="form-control input-div-height form-select"
                    disabled required>
                    <option value="">সম্পত্তি যোগ করুন</option>
                    @foreach ($properties as $item)
                        <option value="{{ $item->id }}" {{ $selectedPropertyId == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="update_floor">ফ্লোর<i class="text-danger">*</i></label>
                <select name="update_floor" id="update_floor" class="form-control input-div-height form-select" required
                    disabled>
                    <option value=""> ফ্লোর নির্বাচন করুন</option>

                    @foreach ($floors as $item)
                        <option value="{{ $item->id }}" {{ $selectedFloorId == $item->id ? 'selected' : '' }}>
                            {{ $item->floor_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="update_unit">ইউনিট<i class="text-danger">*</i></label>
                <select name="update_unit" id="update_unit" class="form-control input-div-height form-select" required
                    disabled>
                    <option value="">ইউনিট যোগ করুন</option>
                    @foreach ($units as $item)
                        <option value="{{ $item->id }}" {{ $selectedUnit == $item->id ? 'selected' : '' }}>
                            {{ $item->unit_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="update_renter">বাসিন্দা</label>
                <select class="form-control input-div-height" name="update_renter" id="update_renter" disabled>
                    <option value="">একটি নির্বাচন করুন</option>
                    @foreach ($renters as $item)
                        <option value="{{ $item->id }}" {{ $selectedRenterId == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="filter_renter_id">ভাড়া শুরুর তারিখ</label>
                <input type="date" name="rent_start_date" class="form-control input-div-height" disabled
                    value="{{ $info->rent_start_date }}">
                <input type="hidden" name="hidden_rent_start_date">
            </div>


            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="rent_end_date">ভাড়া শেষ হওয়ার তারিখ</label>
                <input type="date" name="rent_end_date" class="form-control input-div-height"
                    value="{{ $info->rent_end_date }}">
            </div>

            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="advance_left">অগ্রিমের পরিমাণ</label>
                <input type="text" placeholder="অগ্রিমের পরিমাণ" name="advance_left"
                    class="form-control input-div-height" disabled value="{{ $info->renter->advance_left }}">
                <input type="hidden" name="hidden_advance_left">
            </div>
            <div class="col-lg-6 mb-3 input-parent-div">
                <label class="input-label-div" for="current_due">বর্তমান বকেয়া</label>
                <input type="text" placeholder="বর্তমান বকেয়া" name="current_due"
                    class="form-control input-div-height" disabled value="{{ $currentDue }}">
                <input type="hidden" name="hidden_current_due">
            </div>

        </div>
        <button type="submit" class="btn btn-success  text-center mb-3"><i class="fa fa-check"></i>
            আপডেট</button>
    </form>





</div>
