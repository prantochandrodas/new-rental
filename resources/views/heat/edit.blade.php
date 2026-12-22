<!-- Modal Header -->
<div class="modal-header bg-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">হিট তথ্য এডিট</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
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
                    <option value="">Select One</option>
                    @foreach ($cattels as $item)
                        <option value="{{ $item->id }}" {{ $data->cattel_id == $item->id ? 'selected' : '' }}>
                            {{ $item->code }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback cattel-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="edit_date" class="form-label fw-bold text-dark">হিট তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="datetime-local" class="form-control" id="edit_date" name="date"
                    value="{{ $data->date }}">
                <div class="invalid-feedback date-error"></div>
            </div>
        </div>

        <input type="hidden" value="{{ $data->id }}" id="slider_id">

        <!-- Submit Button -->
        <div class="text-right">
            <button type="submit" class="btn submit-btn btn-primary">
                আপডেট
            </button>
        </div>
    </form>
</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
</div>

<script>
    $(document).ready(function() {

        // Select2 inside edit modal
        $('#edit_cattel_id').select2({
            dropdownParent: $('#dataEditModal'),
            placeholder: "Select Please",
            allowClear: true,
            width: '100%'
        });

        $("#dataEditModalForm").on("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let sliderId = $("#slider_id").val();

            $.ajax({
                url: "{{ route('heat.update', ':id') }}".replace(':id', sliderId),
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#dataEditModalForm .invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        $("#dataEditModal").modal("hide");

                        window.location.href =
                            "{{ route('heat.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.cattel_id) {
                            $("#dataEditModalForm .cattel-error").text(errors.cattel_id[0])
                                .show();
                        }
                        if (errors.date) {
                            $("#dataEditModalForm .date-error").text(errors.date[0]).show();
                        }

                        setTimeout(function() {
                            $("#dataEditModalForm .invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
                        $("#dataEditModal").modal("hide");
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
