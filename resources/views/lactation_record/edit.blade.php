<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">সরবরাহকারী এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">

            <div class="col-md-12 mb-3">
                <label for="edit_cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                        class="text-danger">*</span></label>
                <select name="cattel_id" id="edit_cattel_id" class="form-control">
                    <option value="">গবাদি পশু নির্বাচন করুন</option>
                    @foreach ($cattel as $item)
                        <option value="{{ $item->id }}" {{ $data->cattel_id == $item->id ? 'selected' : '' }}>
                            {{ $item->code }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback cattel-error"></div>
            </div>
            <!-- start date -->
            <div class="col-md-12 mb-3">
                <label for="start_date" class="form-label fw-bold text-dark">শুরুর তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="date" class="form-control" id="start_date" name="start_date"
                    value="{{ $data->start_date }}">
                <div class="invalid-feedback start-date-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="end_date" class="form-label fw-bold text-dark">শেষ তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $data->end_date }}">
                <div class="invalid-feedback start-date-error"></div>
            </div>

        </div>


        {{-- <div class="col-md-12 mb-3">
            <label for="status" class="form-label fw-bold text-dark">স্ট্যাটাস:</label><br>

            <label class="switch">
                <input type="checkbox" id="status" name="status" value="1"
                    {{ isset($data->status) && $data->status == 1 ? 'checked' : '' }}>
                <span class="slider round"></span>
            </label>

            <div class="invalid-feedback status-error"></div>
        </div> --}}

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
                url: "{{ route('lactation-record.update', ':id') }}".replace(':id', sliderId),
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
                            "{{ route('lactation-record.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.cattel_id) {
                            $(".cattel-error").text(errors.cattel_id[0]).show();
                        }
                        if (errors.start_date) {
                            $(".start-date-error").text(errors.start_date[0]).show();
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
