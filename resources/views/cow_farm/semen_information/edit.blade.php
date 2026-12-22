<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">বীজের তথ্য এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<div class="modal-body">
    <form id="dataEditModalForm" method="POST">
        @csrf
        @method('put')
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="edit_company_name" class="form-label fw-bold text-dark">কোম্পানির নাম: <span
                        class="text-danger">*</span></label>
                <input type="text" class="form-control" id="edit_company_name" name="company_name"
                    placeholder="কোম্পানির নাম" value="{{ $data->company_name }}">
                <div class="invalid-feedback company_name-error"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label for="edit_cattel_breed_id" class="form-label fw-bold text-dark">গবাদি পশুর জাত: <span
                        class="text-danger">*</span></label>
                <select class="form-control" id="edit_cattel_breed_id" name="cattel_breed_id">
                    <option value="">-- নির্বাচন করুন --</option>
                    @foreach ($breeds as $breed)
                        <option value="{{ $breed->id }}"
                            {{ $data->cattel_breed_id == $breed->id ? 'selected' : '' }}>
                            {{ $breed->name }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-feedback cattel_breed_id-error"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label for="edit_semen_percentage" class="form-label fw-bold text-dark">সিমেন %: <span
                        class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" max="100" class="form-control"
                    id="edit_semen_percentage" name="semen_percentage" placeholder="সিমেন %"
                    value="{{ $data->semen_percentage + 0 }}">
                <div class="invalid-feedback semen_percentage-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold text-dark">স্ট্যাটাস:</label><br>
                <label class="switch">
                    <input type="checkbox" id="status" name="status" value="1"
                        {{ $data->status == 1 ? 'checked' : '' }}>
                    <span class="slider round"></span>
                </label>
            </div>
        </div>

        <input type="hidden" value="{{ $data->id }}" id="semen_id">

        <div class="text-end">
            <button type="submit" class="btn submit-btn btn-primary">আপডেট</button>
        </div>
    </form>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>

<script>
    $(document).ready(function() {
        $("#dataEditModalForm").off("submit").on("submit", function(e) {
            e.preventDefault();
            let form = $(this);
            let formData = new FormData(this);
            let semenId = $("#semen_id").val();

            $.ajax({
                url: "{{ route('semen-information.update', ':id') }}".replace(':id', semenId),
                type: "POST", // _method=PUT is sent inside formData
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    form.find(".invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        $("#dataEditModal").modal("hide");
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
