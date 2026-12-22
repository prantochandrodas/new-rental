<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    মৃত্যু তথ্য যোগ করুন</h6>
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
                        <!-- cattel -->
                        <div class="col-md-12 mb-3">
                            <label for="cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                                    class="text-danger">*</span></label>
                            <select name="cattel_id" id="cattel_id" class="form-control select2">
                                <option value="">Select One</option>
                                @foreach ($cattels as $item)
                                    <option value="{{ $item->id }}">{{ $item->code }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback cattel-error"></div>
                        </div>



                        <div class="col-md-12 mb-3">
                            <label for="date" class="form-label fw-bold text-dark"> মৃত্যু তারিখ: <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date" name="date" placeholder="তারিখ"
                                value="{{ date('Y-m-d') }}">
                            <div class="invalid-feedback date-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="reason" class="form-label fw-bold text-dark">মৃত্যু কারণ: </label>
                            <input type="text" class="form-control" id="reason" name="reason"
                                placeholder="মৃত্যু কারণ">
                            <div class="invalid-feedback reason-error"></div>
                        </div>

                    </div>



                    <!-- Submit Button -->
                    <div class="text-end mt-2">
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
                url: "{{ route('cattel-death-list.store') }}", // Laravel route for storing data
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
                            "{{ route('cattel-death-list.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors


                        if (errors.cattel_id) {
                            $(".cattel-error").text(errors.cattel_id[0]).show();
                        }
                        if (errors.date) {
                            $(".date-error").text(errors.date[0]).show();
                        }
                        if (errors.reason) {
                            $(".reason-error").text(errors.reason[0])
                                .show();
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
