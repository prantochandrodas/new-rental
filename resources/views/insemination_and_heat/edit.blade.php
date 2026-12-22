<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">বীজ প্রদান তথ্য এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <!-- name -->
            <div class="col-md-12 mb-3">
                <label for="cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                        class="text-danger">*</span></label>
                <select name="cattel_id" id="cattel_id" class="form-control">
                    <option value="">Select One</option>
                    @foreach ($cattels as $item)
                        <option value="{{ $item->id }}" {{ $data->cattel_id == $item->id ? 'selected' : '' }}>
                            {{ $item->code }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback cattel-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="date" class="form-label fw-bold text-dark">বীজ প্রদান তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="date" class="form-control" id="date" name="date"
                    value="{{ $data->insemination_date }}">
                <div class="invalid-feedback date-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="time" class="form-label fw-bold text-dark">বীজ প্রদান সময়: <span
                        class="text-danger">*</span></label>
                <input type="time" class="form-control" id="time" name="time"
                    value="{{ $data->insemination_time }}">
                <div class="invalid-feedback time-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="heat_date" class="form-label fw-bold text-dark">হিট প্রদান তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="date" class="form-control" id="heat_date" name="heat_date"
                    value="{{ $data->heat_date }}">
                <div class="invalid-feedback heat-date-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="heat_time" class="form-label fw-bold text-dark">হিট প্রদান সময়: <span
                        class="text-danger">*</span></label>
                <input type="time" class="form-control" id="heat_time" name="heat_time"
                    value="{{ $data->heat_time }}">
                <div class="invalid-feedback heat-time-error"></div>
            </div>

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
                url: "{{ route('insemination-heat.update', ':id') }}".replace(':id', sliderId),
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
                            "{{ route('insemination-heat.index') }}?added-successfully=" +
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
                        if (errors.time) {
                            $(".time-error").text(errors.time[0]).show();
                        }
                        if (errors.heat_date) {
                            $(".heat-date-error").text(errors.heat_date[0]).show();
                        }
                        if (errors.heat_time) {
                            $(".heat-time-error").text(errors.heat_time[0]).show();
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
