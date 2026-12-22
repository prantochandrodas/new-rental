<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    আইটেম যোগ করুন</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button> --}}
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="dataCreateModalForm" action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- ক্যাটাগরি -->
                        <div class="col-md-12 mb-3">
                            <label for="category_id" class="form-label fw-bold text-dark">ক্যাটাগরি: <span
                                    class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback unit-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="name" class="form-label fw-bold text-dark">নাম: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="নাম">
                            <div class="invalid-feedback name-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="price" class="form-label fw-bold text-dark">মূল্য (প্রতি ইউনিট): </label>
                            <input type="text" class="form-control" id="price" name="price"
                                placeholder="মূল্য">
                            <div class="invalid-feedback price-error"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="minimum_stock" class="form-label fw-bold text-dark">সর্বনিম্ন মজুদ: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="minimum_stock" name="minimum_stock"
                                placeholder="সর্বনিম্ন মজুদ">
                            <div class="invalid-feedback minimumstock-error"></div>
                        </div>
                    </div>



                    <!-- Submit Button -->
                    <div class="text-end">
                        <button type="submit" class="btn submit-btn  btn-primary">
                            যোগ করুন
                        </button>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ
                    করুন</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();


            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('item.store') }}", // Laravel route for storing data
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
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");


                        window.location.href =
                            "{{ route('item.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors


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
                        // $('#dataCreateModal').modal('hide');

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
