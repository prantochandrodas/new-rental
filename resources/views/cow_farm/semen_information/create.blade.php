<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">বীজের তথ্য যোগ করুন</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body">
                <form id="dataCreateModalForm" action="javascript:void(0)" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="company_name" class="form-label fw-bold text-dark">কোম্পানির নাম: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="company_name" name="company_name"
                                placeholder="কোম্পানির নাম">
                            <div class="invalid-feedback company_name-error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cattel_breed_id" class="form-label fw-bold text-dark">গবাদি পশুর জাত: <span
                                    class="text-danger">*</span></label>
                            <select class="form-control" id="cattel_breed_id" name="cattel_breed_id">
                                <option value="">-- নির্বাচন করুন --</option>
                                @foreach ($breeds as $breed)
                                    <option value="{{ $breed->id }}">{{ $breed->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback cattel_breed_id-error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="semen_percentage" class="form-label fw-bold text-dark">সিমেন %: <span
                                    class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control"
                                id="semen_percentage" name="semen_percentage" placeholder="সিমেন %">
                            <div class="invalid-feedback semen_percentage-error"></div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn submit-btn btn-primary">যোগ করুন</button>
                    </div>
                </form>
            </div>

            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();
            let form = $(this);
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('semen-information.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    form.find(".invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        form[0].reset();
                        $("#dataCreateModal").modal("hide");
                        window.location.href =
                            "{{ route('semen-information.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            form.find("." + field + "-error").text(messages[0])
                                .show();
                        });
                        setTimeout(function() {
                            form.find(".invalid-feedback").fadeOut();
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
