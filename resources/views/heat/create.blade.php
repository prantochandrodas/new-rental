<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    হিট তথ্য যোগ করুন</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="dataCreateModalForm" action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- cattel_id -->
                        <div class="col-md-12 mb-3">
                            <label for="create_cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                                    class="text-danger">*</span></label>
                            <select name="cattel_id" id="create_cattel_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($cattels as $item)
                                    <option value="{{ $item->id }}">{{ $item->code }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback cattel-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="create_date" class="form-label fw-bold text-dark">হিট তারিখ: <span
                                    class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="create_date" name="date">
                            <div class="invalid-feedback date-error"></div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-right">
                        <button type="submit" class="btn submit-btn btn-primary">
                            যোগ করুন
                        </button>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        // Select2 inside modal
        $('#create_cattel_id').select2({
            dropdownParent: $('#dataCreateModal'),
            placeholder: "Select Please",
            allowClear: true,
            width: '100%'
        });

        // Modal bondho hole form + select2 reset
        $('#dataCreateModal').on('hidden.bs.modal', function() {
            $("#dataCreateModalForm")[0].reset();
            $('#create_cattel_id').val('').trigger('change');
            $("#dataCreateModalForm .invalid-feedback").text("").hide();
        });

        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('heat.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#dataCreateModalForm .invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");

                        window.location.href =
                            "{{ route('heat.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.cattel_id) {
                            $("#dataCreateModalForm .cattel-error").text(errors.cattel_id[
                                0]).show();
                        }
                        if (errors.date) {
                            $("#dataCreateModalForm .date-error").text(errors.date[0])
                            .show();
                        }

                        setTimeout(function() {
                            $("#dataCreateModalForm .invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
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
