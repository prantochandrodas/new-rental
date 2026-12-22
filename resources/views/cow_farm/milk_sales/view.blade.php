<div class="modal-header bg-info">
    <h6 class="modal-title">বিক্রয়ের বিবরণ</h6>
    {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span>&times;</span>
    </button> --}}
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>
<div class="modal-body">
    <div class="modal-body">
        <div class="container mt-5 p-4 border rounded shadow-sm bg-white">
            <div class="row align-items-center">
                <!-- Logo and Company Info -->
                <div class="col-md-5 text-center text-md-start">
                    <img src="{{ asset('upload_images/company_logo/' . $salesMaster->company->logo) }}"
                        alt="Company Logo" class="img-fluid" style="max-width: 250px;">
                </div>
                <div class="col-md-7 text-md-end mt-3 mt-md-0">
                    <h2 class="fw-bold">{{ $salesMaster->company->name }}</h2>
                    <p class="mb-1"><strong>Phone:</strong> {{ $salesMaster->company->phone }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $salesMaster->company->email }}</p>
                    <p class="mb-0"><strong>Address:</strong> {{ $salesMaster->company->address }}</p>
                </div>
            </div>

            <!-- Invoice Info -->
            <div class="row mt-4">
                <div class="col text-md-end text-center">
                    <h5 class="fw-bold">Invoice No: #{{ $salesMaster->invoice_number }}</h5>
                </div>
            </div>

            <!-- Invoice Title -->
            <h4 class="text-center mt-4 fw-bold border-bottom pb-2">বিক্রয়ের বিবরণ</h4>

            <!-- Invoice Table -->
            <div class="table-responsive mt-3">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>পণ্য</th>
                            <th>পরিমাণ</th>
                            <th>মূল্য (৳)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total_price = 0; @endphp
                        @foreach ($salesMaster->saleInfo as $item)
                            @php $total_price += $item->price; @endphp
                            <tr>
                                <td>{{ $item->product ? $item->product->name : 'N/A' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 0) }}</td>
                            </tr>
                        @endforeach
                        <tr class="fw-bold table-secondary">
                            <td colspan="2" class="text-end">মোট মূল্য:</td>
                            <td>৳{{ number_format($total_price, 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- jQuery and Bootstrap JS (order matters) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- For Bootstrap 4: -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Or for Bootstrap 5 with jQuery support if available -->
