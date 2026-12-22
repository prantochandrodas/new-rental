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
            <!-- cattel -->
            <div class="col-md-12 mb-3">
                <label for="cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                        class="text-danger">*</span></label>
                <input type="text" name="cattel_id" id="cattel_id" class="form-control"
                    value="{{ $data->cattel->code ?? '' }}" readonly>
                <div class="invalid-feedback cattel-error"></div>
            </div>



            <div class="col-md-12 mb-3">
                <label for="date" class="form-label fw-bold text-dark">মৃত্যু তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="date" class="form-control" id="date" name="date" placeholder="তারিখ"
                    value="{{ $data->date ?? date('Y-m-d') }}">
                <div class="invalid-feedback date-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="reason" class="form-label fw-bold text-dark">মৃত্যু কারণ: </label>
                <input type="text" class="form-control" id="reason" value="{{ $data->reason }}" name="reason"
                    placeholder="মৃত্যু কারণ">
                <div class="invalid-feedback reason-error"></div>
            </div>


            <input type="hidden" value="{{ $data->id }}" id="slider_id">
            <!-- Submit Button -->
            <div class="text-end mt-2">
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
                url: "{{ route('cattel-death-list.update', ':id') }}".replace(':id', sliderId),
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
                            "{{ route('cattel-death-list.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;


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
