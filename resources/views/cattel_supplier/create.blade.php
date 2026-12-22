<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    সরবরাহকারী যোগ করুন</h6>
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
                        <!-- type -->
                        <div class="col-md-12 mb-3">
                            <label for="type" class="form-label fw-bold text-dark">সরবরাহকারীর ধরণ: <span
                                    class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-control">
                                <option value="">সরবরাহকারীর ধরণ নির্বাচন করুন</option>
                                @foreach ($type as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback type-error"></div>
                        </div>
                        <!-- name -->
                        <div class="col-md-12 mb-3">
                            <label for="name" class="form-label fw-bold text-dark">নাম: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="নাম">
                            <div class="invalid-feedback name-error"></div>
                        </div>
                        <!-- email -->
                        <div class="col-md-12 mb-3">
                            <label for="email" class="form-label fw-bold text-dark">ইমেইল: <span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="ইমেইল">
                            <div class="invalid-feedback email-error"></div>
                        </div>
                        <!-- Contact Number -->
                        <div class="col-md-12 mb-3">
                            <label for="contact_number" class="form-label fw-bold text-dark">যোগাযোগ নম্বর: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="contact_number" name="contact_number"
                                placeholder="যোগাযোগ নম্বর">
                            <div class="invalid-feedback contact-number-error"></div>
                        </div>

                        <!-- Address-->
                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label fw-bold text-dark">ঠিকানা:</label>
                            <textarea name="address" id="address" cols="30" rows="5" class="form-control" placeholder="ঠিকানা"></textarea>
                            <div class="invalid-feedback address-error"></div>
                        </div>
                        <!-- image-->
                        {{-- <div class="col-md-12 mb-3">
                            <label for="image" class="form-label fw-bold text-dark">ছবি:</label>
                            <input type="file" name="image" id="image" class="form-control">
                            <div class="invalid-feedback image-error"></div>
                        </div> --}}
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
                url: "{{ route('cattel-supplier.store') }}", // Laravel route for storing data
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
                            "{{ route('cattel-supplier.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors
                        if (errors.type) {
                            $(".type-error").text(errors.type[0]).show();
                        }
                        if (errors.image) {
                            $(".image-error").text(errors.image[0]).show();
                        }
                        if (errors.name) {
                            $(".name-error").text(errors.name[0]).show();
                        }
                        if (errors.email) {
                            $(".email-error").text(errors.email[0]).show();
                        }
                        if (errors.contact_number) {
                            $(".contact-number-error").text(errors.contact_number[0])
                                .show();
                        }
                        if (errors.address) {
                            $(".address-error").text(errors.address[0]).show();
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
