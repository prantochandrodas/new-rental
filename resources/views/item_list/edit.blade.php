<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;"> আইটেম ইউনিট এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <!-- ক্যাটাগরি -->
            <div class="col-md-12 mb-3">
                <label for="category_id" class="form-label fw-bold text-dark">ক্যাটাগরি: <span
                        class="text-danger">*</span></label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">Select One</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}" {{ $data->category_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback category-error"></div>
            </div>
            <!-- ইউনিট -->
            <div class="col-md-12 mb-3">
                <label for="unit_id" class="form-label fw-bold text-dark">ইউনিট: <span
                        class="text-danger">*</span></label>
                <select name="unit_id" id="unit_id" class="form-control">
                    <option value="">Select One</option>
                    @foreach ($units as $item)
                        <option value="{{ $item->id }}" {{ $data->unit_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback unit-error"></div>
            </div>
            <!-- name -->
            <div class="col-md-12 mb-3">
                <label for="name" class="form-label fw-bold text-dark">নাম: <span
                        class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" placeholder="নাম"
                    value="{{ $data->name }}">
                <div class="invalid-feedback name-error"></div>

            </div>

            <div class="col-md-12 mb-3">
                <label for="price" class="form-label fw-bold text-dark">মূল্য (প্রতি ইউনিট): </label>
                <input type="text" class="form-control" id="price" name="price" placeholder="মূল্য"
                    value="{{ $data->purchase_price }}">
                <div class="invalid-feedback price-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="minimum_stock" class="form-label fw-bold text-dark">সর্বনিম্ন মজুদ: <span
                        class="text-danger">*</span></label>
                <input type="text" class="form-control" id="minimum_stock" value="{{ $data->minimum_stock }}"
                    name="minimum_stock" placeholder="সর্বনিম্ন মজুদ">
                <div class="invalid-feedback minimumstock-error"></div>
            </div>

        </div>


        <div class="col-md-12 mb-3">
            <label for="status" class="form-label fw-bold text-dark">স্ট্যাটাস:</label><br>

            <label class="switch">
                <input type="checkbox" id="status" name="status" value="1"
                    {{ isset($data->status) && $data->status == 1 ? 'checked' : '' }}>
                <span class="slider round"></span>
            </label>

            <div class="invalid-feedback status-error"></div>
        </div>

        <input type="hidden" value="{{ $data->id }}" id="slider_id">
        <!-- Submit Button -->
        <div class="text-end">
            <button type="submit" class="btn submit-btn btn-primary">
                আপডেট
            </button>
        </div>
    </form>
</div>



</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>

<script>
    $(document).ready(function() {

        $("#dataEditModalForm").on("submit", function(e) {


            e.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);
            let sliderId = $("#slider_id").val();

            $.ajax({
                url: "{{ route('item.update', ':id') }}".replace(':id', sliderId),
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".invalid-feedback").text("").hide(); // Clear previous errors
                },
                success: function(response) {
                    if (response.success) {
                        // Success message


                        // Reset form and close modal
                        $("#dataEditModalForm")[0].reset();
                        $("#dataEditModal").modal("hide");


                        window.location.href =
                            "{{ route('item.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.category_id) {
                            $(".category-error").text(errors.category_id[0]).show();
                        }
                        if (errors.unit_id) {
                            $(".unit-error").text(errors.unit_id[0]).show();
                        }
                        if (errors.name) {
                            $(".name-error").text(errors.name[0]).show();
                        }
                        if (errors.price) {
                            $(".price-error").text(errors.price[0]).show();
                        }
                        if (errors.minimum_stock) {
                            $(".minimumstock-error").text(errors.minimum_stock[0]).show();
                        }

                        // Auto-hide error messages after 3 seconds
                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
                        // Other errors (server/network)
                        $("#dataEditModal").modal("hide"); // Close modal
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message ||
                                'Something went wrong!',
                        });
                    }
                }
            });
        });
    });
</script>
