<!-- Modal Header -->
<div class="modal-header bg-info">
    <h6 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">হিট প্রদান তথ্য এডিট</h6>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
            aria-hidden="true">&times;</span></button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')

        @php
            // Pending (1) chara onno status-e বীজের নাম change kora jabe na
            $semenLocked = $data->status != 1;
        @endphp

        <div class="row">
            <!-- গবাদি পশু (change kora jabe na) -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">গবাদি পশু: <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-light" readonly value="{{ $data->cattel->code ?? '' }}">
                <input type="hidden" name="cattel_id" value="{{ $data->cattel_id }}">
                <div class="invalid-feedback cattel-error"></div>
            </div>

            <!-- হিট নং (change kora jabe na) -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">হিট নং: <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-light" readonly value="{{ $data->heat->heat_no ?? '' }}">
                <input type="hidden" name="heat_id" value="{{ $data->heat_id }}">
                <div class="invalid-feedback heat-error"></div>
            </div>

            <!-- বীজের নাম (Pending chara lock) -->
            <div class="col-md-12 mb-3">
                <label for="edit_semen_information_id" class="form-label fw-bold text-dark">বীজের নাম:</label>
                <select name="semen_information_id" id="edit_semen_information_id"
                    class="form-control {{ $semenLocked ? 'bg-light' : '' }}" {{ $semenLocked ? 'disabled' : '' }}>
                    <option value="">Select One</option>
                    @foreach ($semens as $semen)
                        <option value="{{ $semen->id }}" data-breed="{{ $semen->breed->name ?? '' }}"
                            data-percentage="{{ rtrim(rtrim(number_format($semen->semen_percentage, 2), '0'), '.') }}"
                            {{ $data->semen_information_id == $semen->id ? 'selected' : '' }}>
                            {{ $semen->company_name }}
                        </option>
                    @endforeach
                </select>

                @if (!$data->semen_information_id && $data->insemination_name)
                    <br><small class="text-muted">আগের বীজ: {{ $data->insemination_name }}</small>
                @endif
                <div class="invalid-feedback semen-error"></div>
            </div>

            <!-- জাত + সিমেন % (auto) -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">গবাদি পশুর জাত:</label>
                <input type="text" id="edit_semen_breed_name" class="form-control bg-light" readonly
                    placeholder="গবাদি পশুর জাত">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">সিমেন %:</label>
                <input type="text" id="edit_semen_percentage_show" class="form-control bg-light" readonly
                    placeholder="সিমেন %">
            </div>

            <!-- বীজ প্রদান তারিখ -->
            <div class="col-md-6 mb-3">
                <label for="edit_date" class="form-label fw-bold text-dark">বীজ প্রদান তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="datetime-local" class="form-control" id="edit_date" name="date"
                    value="{{ $data->date ? \Carbon\Carbon::parse($data->date)->format('Y-m-d\TH:i') : '' }}">
                <div class="invalid-feedback date-error"></div>
            </div>

            <!-- স্ট্যাটাস -->
            <div class="col-md-6 mb-3">
                <label for="edit_status" class="form-label fw-bold text-dark">স্ট্যাটাস: <span
                        class="text-danger">*</span></label>
                <select name="status" id="edit_status" class="form-control">
                    <option value="">Select One</option>
                    <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Pending</option>
                    {{-- Pregnancy Confirmed option sudhu current status 2 hole dekhabe --}}
                    @if ($data->status == 2)
                        <option value="2" selected>Pregnancy Confirmed</option>
                    @endif
                    <option value="3" {{ $data->status == 3 ? 'selected' : '' }}>Miscarriage</option>
                </select>
                <div class="invalid-feedback status-error"></div>
            </div>

            <!-- গর্ভপাত (status 3 hole dekhabe) -->
            <div class="col-md-6 mb-3 miscarriage-fields d-none">
                <label for="edit_miscarriage_date" class="form-label fw-bold text-dark">গর্ভপাতের তারিখ <span
                        class="text-danger">*</span></label>
                <input type="date" name="miscarriage_date" id="edit_miscarriage_date" class="form-control"
                    value="{{ $data->miscarriage_date ?? '' }}">
                <div class="invalid-feedback miscarriage-date-error"></div>
            </div>

            <div class="col-md-12 mb-3 miscarriage-fields d-none">
                <label for="edit_miscarriage_note" class="form-label fw-bold text-dark">গর্ভপাতের কারণ</label>
                <textarea name="miscarriage_note" id="edit_miscarriage_note" class="form-control" rows="3"
                    placeholder="গর্ভপাতের কারণ লিখুন">{{ $data->miscarriage_note ?? '' }}</textarea>
            </div>
        </div>

        <input type="hidden" value="{{ $data->id }}" id="insemination_edit_id">

        <div class="text-end">
            <button type="submit" class="btn submit-btn btn-primary">আপডেট</button>
        </div>
    </form>
</div>

<!-- Modal Footer -->
<div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>

<script>
    $(document).ready(function() {

        // ---------- Semen breed + % ----------
        function showSemenInfo() {
            let select = $('#edit_semen_information_id');
            let opt = select.find('option:selected');

            if (!select.val()) {
                $('#edit_semen_breed_name').val('');
                $('#edit_semen_percentage_show').val('');
                return;
            }
            $('#edit_semen_breed_name').val(opt.attr('data-breed') || '');
            $('#edit_semen_percentage_show').val(opt.attr('data-percentage') + ' %');
        }

        showSemenInfo();
        $('#edit_semen_information_id').on('change', showSemenInfo);

        // ---------- Miscarriage fields ----------
        function toggleMiscarriageFields(status) {
            if (status == 3) {
                $('.miscarriage-fields').removeClass('d-none');
                $('#edit_miscarriage_date').prop('required', true);
            } else {
                $('.miscarriage-fields').addClass('d-none');
                $('#edit_miscarriage_date').prop('required', false).val('');
                $('#edit_miscarriage_note').val('');
            }
        }

        toggleMiscarriageFields($('#edit_status').val());
        $('#edit_status').on('change', function() {
            toggleMiscarriageFields($(this).val());
        });

        // ---------- Submit ----------
        $("#dataEditModalForm").on("submit", function(e) {
            e.preventDefault();

            let form = $(this);
            let formData = new FormData(this);
            let id = $("#insemination_edit_id").val();

            $.ajax({
                url: "{{ route('insemination.update', ':id') }}".replace(':id', id),
                type: "POST", // _method=PUT formData er moddhe ache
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
                            "{{ route('insemination.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.cattel_id) {
                            form.find(".cattel-error").text(errors.cattel_id[0]).show();
                        }
                        if (errors.heat_id) {
                            form.find(".heat-error").text(errors.heat_id[0]).show();
                        }
                        if (errors.semen_information_id) {
                            form.find(".semen-error").text(errors.semen_information_id[0])
                                .show();
                        }
                        if (errors.date) {
                            form.find(".date-error").text(errors.date[0]).show();
                        }
                        if (errors.status) {
                            form.find(".status-error").text(errors.status[0]).show();
                        }
                        if (errors.miscarriage_date) {
                            form.find(".miscarriage-date-error").text(errors
                                .miscarriage_date[0]).show();
                        }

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
