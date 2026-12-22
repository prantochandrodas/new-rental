@extends('layouts.app')

@section('content')

<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        Create Milk Sale
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('milk_sales.store') }}" method="POST" class="shadow-lg p-4 rounded-lg bg-light">
                        @csrf
                        <div class="row">
                            <!-- Main Form Content -->
                            <div class="col-md-9">
                                <div class="row mb-4" style="padding: 10px; background-color: aquamarine; border-radius: 5px;">
                                    <!-- Distribution Party -->
                                    <div class="col-md-6">
                                        <label for="distribution_party_id" class="form-label">Party Type</label>
                                        <select name="distribution_party_id" id="distribution_party_id" class="form-control select2">
                                            <option value="">Select Party</option>
                                            @foreach($distributionParties as $party)
                                                <option value="{{ $party->id }}" data-price="{{ $party->price }}">
                                                    {{ $party->name }} 
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Customer Type -->
                                    <div class="col-md-6">
                                        <label for="customer_type_id" class="form-label">Customer Type</label>
                                        <select name="customer_type_id" id="customer_type_id" class="form-control select2">
                                            <option value="">Select Customer</option>
                                            @foreach($customerTypes as $type)
                                                <option value="{{ $type->id }}" data-name="{{ $type->name }}" data-number="{{ $type->number }}">
                                                    {{ $type->id }} - {{ $type->name }} - {{ $type->number }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Product -->
                                    <div class="col-md-6 mt-2">
                                        <label for="product_items_id" class="form-label">Product</label>
                                        <select name="product_items_id" id="product_items_id" class="form-control select2">
                                            <option value="">Select Product</option>
                                            @foreach($productItems as $item)
                                                <option value="{{ $item->id }}" data-name="{{ $item->name }}" data-sku="{{ $item->product_sku }}">
                                                {{ $item->product_sku }} - {{ $item->name }} 
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-md-6 d-flex align-items-end justify-content-between">
                                        <button type="button" class="btn btn-outline-primary w-48" id="addProductBtn">Add Product</button>                       
                                        <button type="button" class="btn btn-outline-primary w-48" id="toggleNewCustomer">New Customer</button>
                                    </div>

                                    <!-- New Customer Fields -->
                                    <div id="newCustomerFields" class="col-md-12 mt-4" style="display: none;">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="addCustomerModalLabel">Add New Customer</h5>
                                            <!-- Close Button -->
                                            <button type="button" class="btn-close btn-close-white" id="closeNewCustomer" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="card shadow-sm p-3">
                                            <div class="modal-body bg-light">
                                                <div class="row g-3">
                                                    <!-- Party Type -->
                                                    <div class="col-md-6">
                                                        <label for="distribution_party_id" class="form-label fw-bold">Party Type</label>
                                                        <select name="distribution_party_id" id="distribution_party_id_customer" class="form-control">
                                                            <option value="" selected disabled>Select Party Type</option>
                                                            @foreach($distributionParties as $party)
                                                                @if($party->status == 1)
                                                                    <option value="{{ $party->id }}">{{ $party->name }}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <!-- Name -->
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Name</label>
                                                        <input type="text" class="form-control" name="name" placeholder="Customer name">
                                                    </div>
                                                    <!-- Number -->
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Number</label>
                                                        <input type="text" class="form-control" name="number" placeholder="Phone number">
                                                    </div>
                                                    <!-- Address -->
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Address</label>
                                                        <input type="text" class="form-control" name="address" placeholder="Customer address">
                                                    </div>
                                                    <!-- Shop Name -->
                                                    <div class="col-md-6 shop-field d-none">
                                                        <label class="form-label fw-bold">Shop Name</label>
                                                        <input type="text" class="form-control" name="shop_name" placeholder="Shop name">
                                                    </div>
                                                    <!-- Shop Address -->
                                                    <div class="col-md-6 shop-field d-none">
                                                        <label class="form-label fw-bold">Shop Address</label>
                                                        <input type="text" class="form-control" name="shop_address" placeholder="Shop address">
                                                    </div>
                                                    <!-- Description -->
                                                    <!-- <div class="col-md-12">
                                                        <label for="description" class="form-label fw-bold">Description</label>
                                                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Description"></textarea>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>  
                                    </div>
                                    
                                    <!-- Product Details Table -->
                                    <div class="col-12">
                                        <h4 class="mt-4 text-center text-white bg-secondary p-1">Product Details</h4>
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead class="thead-dark">
                                                <tr class="text-center">
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>SKU</th>
                                                    <th>Price</th>
                                                    <th>Liter</th>
                                                    <th>Stock</th>
                                                    <th>Total Price</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productDetailsBody">
                                                <!-- Default row showing "N/A" initially -->
                                                <tr class="text-center" id="noProductRow">
                                                    <td>1</td>
                                                    <td><span class="text-muted">N/A</span></td>
                                                    <td><span class="text-muted">N/A</span></td>
                                                    <td><span class="text-muted">N/A</span></td>
                                                    <td><span class="text-muted">N/A</span></td>
                                                    <td><span class="text-muted">N/A</span></td>
                                                    <td><span class="text-muted">N/A</span></td>
                                                    <td><i class="fa fa-trash-alt"></i></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Payment and Due Details -->
                                    <div class="col-md-12 mt-4">
                                        <h4 class="mt-4 text-center text-white bg-secondary p-1">Payment Details</h4>
                                        <div class="row">
                                           
                                            <div class="col-md-4 mt-2">
                                                <label for="milk_payments_id" class="form-label">Payment Method</label>
                                                <select name="milk_payments_id" id="milk_payments_id" class="form-control select2">
                                                    <option value="">Select Product</option>
                                                    @foreach($milkPayments as $milkPayment)
                                                        <option value="{{ $milkPayment->id }}" data-name="{{ $milkPayment->name }}">
                                                            {{ $milkPayment->name }} 
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <label for="payment" class="form-label">Amount</label>
                                                <input type="text" name="payment" id="payment" class="form-control" placeholder="Enter payment amount" value="{{ old('payment') }}">
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <label for="deu" class="form-label">Due Amount</label>
                                                <input type="text" name="deu" id="deu" class="form-control" placeholder="Enter due amount" value="{{ old('deu') }}">
                                            </div>

                                            
                                        </div>
                                    </div>

                                    <!-- Note Field -->
                                    <div class="col-md-12 mt-2">
                                        <div class="mb-3">
                                            <label for="note" class="form-label">Note</label>
                                            <textarea name="note" id="note" class="form-control" rows="4">{{ old('note') }}</textarea>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="col-md-12 text-center">
                                        <button type="submit" class="btn btn-success btn-lg">Save Milk Sale</button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Summary Section -->
                            <div class="col-md-3">
                                <div class="card p-3" style="background-color: aquamarine;">
                                    <h5 class="text-center">Summary</h5>
                                    <ul class="list-group">
                                        <!-- <li class="list-group-item"><b>Party:</b> <span id="summaryParty">N/A</span></li> -->
                                        <!-- <li class="list-group-item"><b>Customer:</b> <span id="summaryCustomer">N/A</span></li> -->
                                        <!-- <li class="list-group-item">Product: <span id="summaryProduct">N/A</span></li> -->
                                        <li class="list-group-item"><b>Total:</b> <span id="summaryTotal">0.00</span></li>
                                        <li class="list-group-item"><b>Payment:</b> <span id="summaryPayment">0.00</span></li>
                                        <li class="list-group-item"><b>Deu:</b> <span id="summaryDeu">0.00</span></li>
                                        <li class="list-group-item"><b>Change:</b> <span id="summaryChange">0.00</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>






<script>
    // let rowIndex = 1;

    // Add Product to Table
    // document.getElementById('addProductBtn').addEventListener('click', function () {
    //     const productSelect = document.getElementById('product_items_id');
    //     const partySelect = document.getElementById('distribution_party_id');
        
    //     const selectedProduct = productSelect.options[productSelect.selectedIndex];
    //     const selectedParty = partySelect.options[partySelect.selectedIndex];

    //     if (selectedProduct.value && selectedParty.value) {
    //         const productName = selectedProduct.getAttribute('data-name');
    //         const productSku = selectedProduct.getAttribute('data-sku');
    //         const partyPrice = parseFloat(selectedParty.getAttribute('data-price')) || 0;

    //         const tableBody = document.getElementById('productDetailsBody');

    //         // Remove "No Product" row if it exists
    //         const noProductRow = document.getElementById('noProductRow');
    //         if (noProductRow) noProductRow.remove();

    //         // Create new row
    //         const row = document.createElement('tr');
    //         row.innerHTML = `
    //             <td>${rowIndex}</td>
    //             <td>${productName}</td>
    //             <td>${productSku}</td>
    //             <td>
    //                 <input type="number" name="price" class="form-control price-input" style="max-width: 120px; height: 30px;" 
    //                     value="${partyPrice.toFixed(2)}" min="0" step="0.01">
    //             </td>
    //             <td>
    //                 <input type="number" name="liter" class="form-control liter-input" style="max-width: 120px; height: 30px;" 
    //                     placeholder="0" min="0" step="1">
    //             </td>
    //             <td>
    //                 <input type="text" name="total_price" class="form-control total-price-input" style="max-width: 120px; height: 30px;" 
    //                     placeholder="0.00" readonly>
    //             </td>
    //             <td>
    //                 <button type="button" class="btn btn-outline-danger btn-sm removeProductBtn">
    //                     <i class="fa fa-trash-alt"></i> Remove
    //                 </button>
    //             </td>
    //         `;

    //         rowIndex++;
    //         tableBody.appendChild(row);

    //         // Add event listeners for price and liter input changes
    //         const priceInput = row.querySelector('.price-input');
    //         const literInput = row.querySelector('.liter-input');
    //         const totalPriceInput = row.querySelector('.total-price-input');

    //         const updateTotalPrice = () => {
    //             const price = parseFloat(priceInput.value) || 0;
    //             const liter = parseFloat(literInput.value) || 0;
    //             totalPriceInput.value = (price * liter).toFixed(2);
    //             updateDueAmount();
    //         };

    //         priceInput.addEventListener('input', updateTotalPrice);
    //         literInput.addEventListener('input', updateTotalPrice);
    //     } else {
    //         alert("Please select a product and a distribution party.");
    //     }
    // });

    let rowIndex = 1;
    let totalMilkCollected = parseFloat({{ $totalMilkCollected }}) || 0;

    // Add Product to Table
    document.getElementById('addProductBtn').addEventListener('click', function () {
        const productSelect = document.getElementById('product_items_id');
        const partySelect = document.getElementById('distribution_party_id');
        
        const selectedProduct = productSelect.options[productSelect.selectedIndex];
        const selectedParty = partySelect.options[partySelect.selectedIndex];

        if (selectedProduct.value && selectedParty.value) {
            const productName = selectedProduct.getAttribute('data-name');
            const productSku = selectedProduct.getAttribute('data-sku');
            const partyPrice = parseFloat(selectedParty.getAttribute('data-price')) || 0;

            const tableBody = document.getElementById('productDetailsBody');

            // Remove "No Product" row if it exists
            const noProductRow = document.getElementById('noProductRow');
            if (noProductRow) noProductRow.remove();

            // Create new row
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${rowIndex}</td>
                <td>${productName}</td>
                <td>${productSku}</td>
                <td>
                    <input type="number" name="price" class="form-control price-input" style="max-width: 120px; height: 30px;" 
                        value="${partyPrice.toFixed(2)}" min="0" step="0.01">
                </td>
                <td>
                    <input type="number" name="liter" class="form-control liter-input" style="max-width: 120px; height: 30px;" 
                        placeholder="0" min="0" step="1">
                </td>
                <td>
                    <input type="text" name="stock" class="form-control stock-input" style="max-width: 120px; height: 30px;" 
                        value="${totalMilkCollected.toFixed(2)}" readonly>
                </td>
                <td>
                    <input type="text" name="total_price" class="form-control total-price-input" style="max-width: 120px; height: 30px;" 
                        placeholder="0.00" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-outline-danger btn-sm removeProductBtn">
                        <i class="fa fa-trash-alt"></i> Remove
                    </button>
                </td>
            `;

            rowIndex++;
            tableBody.appendChild(row);

            // Add event listeners for price and liter input changes
            const priceInput = row.querySelector('.price-input');
            const literInput = row.querySelector('.liter-input');
            const stockInput = row.querySelector('.stock-input');
            const totalPriceInput = row.querySelector('.total-price-input');

            const updateTotalPrice = () => {
                const price = parseFloat(priceInput.value) || 0;
                const liter = parseFloat(literInput.value) || 0;

                // Update Total Price
                totalPriceInput.value = (price * liter).toFixed(2);

                // Update Stock
                const remainingStock = totalMilkCollected - liter;
                stockInput.value = remainingStock >= 0 ? remainingStock.toFixed(2) : '0.00';

                if (remainingStock < 0) {
                    alert("Insufficient stock!");
                    literInput.value = "0";
                    stockInput.value = totalMilkCollected.toFixed(2);
                }

                updateDueAmount();
            };

            priceInput.addEventListener('input', updateTotalPrice);
            literInput.addEventListener('input', updateTotalPrice);
        } else {
            alert("Please select a product and a distribution party.");
        }
    });



    // Remove Product from Table
    document.getElementById('productDetailsBody').addEventListener('click', function (event) {
        if (event.target && event.target.classList.contains('removeProductBtn')) {
            const row = event.target.closest('tr');
            row.remove();

            // Recalculate row indices
            const rows = document.querySelectorAll('#productDetailsBody tr');
            rows.forEach((row, index) => {
                row.cells[0].textContent = index + 1;
            });

            // Add "No Product" row if table is empty
            if (rows.length === 0) {
                const tableBody = document.getElementById('productDetailsBody');
                const noProductRow = document.createElement('tr');
                noProductRow.id = 'noProductRow';
                noProductRow.innerHTML = `
                    <td>1</td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted">N/A</span></td>
                    <td><span class="text-muted"><i class="fa fa-trash-alt"></i></span></td>
                `;
                tableBody.appendChild(noProductRow);
                rowIndex = 1;
            }

            updateDueAmount();
        }
    });

    // Update Due Amount
    function updateDueAmount() {
        let totalAmount = 0;

        document.querySelectorAll('#productDetailsBody .total-price-input').forEach(input => {
            totalAmount += parseFloat(input.value) || 0;
        });

        const paymentInput = document.getElementById('payment');
        const paymentAmount = parseFloat(paymentInput.value) || 0;

        const dueAmount = Math.max(totalAmount - paymentAmount, 0);
        document.getElementById('deu').value = dueAmount.toFixed(2);
    }

    // Listen for Payment Input Change
    document.getElementById('payment').addEventListener('input', function () {
        if (isNaN(this.value)) {
            alert("Payment must be a number.");
            this.value = "0.00";
        }
        updateDueAmount();
    });

    // Initialize Due Amount
    updateDueAmount();

</script>


<script>
    // Update Due Amount, Change, and Summary
    function updateDueAmount() {
        const payment = parseFloat(document.getElementById('payment').value) || 0;
        const totalPrices = Array.from(document.querySelectorAll('.total-price-input'))
            .map(input => parseFloat(input.value) || 0);
        const totalAmount = totalPrices.reduce((sum, price) => sum + price, 0);

        // Calculate Due Amount
        const dueAmount = totalAmount > payment ? totalAmount - payment : 0;

        // Calculate Change
        const changeAmount = payment > totalAmount ? payment - totalAmount : 0;

        // Update Due and Change Fields
        document.getElementById('deu').value = dueAmount.toFixed(2);
        document.getElementById('summaryChange').textContent = changeAmount.toFixed(2);

        // Update Summary Section
        document.getElementById('summaryTotal').textContent = totalAmount.toFixed(2);
        document.getElementById('summaryPayment').textContent = payment.toFixed(2);
        document.getElementById('summaryDeu').textContent = dueAmount.toFixed(2);
    }

    // Event listener for payment input
    document.getElementById('payment').addEventListener('input', updateDueAmount);

    // Event listener for table row changes
    document.getElementById('productDetailsBody').addEventListener('input', function (event) {
        if (event.target && (event.target.classList.contains('price-input') || event.target.classList.contains('liter-input'))) {
            updateDueAmount();
        }
    });

    // Update Summary Section for Dropdown Selections
    document.getElementById('distribution_party_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('summaryParty').textContent = selectedOption.text || "N/A";  // If no selection, show "N/A"
    });

    document.getElementById('customer_type_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('summaryCustomer').textContent = selectedOption.text || "N/A";  // If no selection, show "N/A"
    });

    document.getElementById('product_items_id').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('summaryProduct').textContent = selectedOption.text || "N/A";  // If no selection, show "N/A"
    });
</script>

<script>
    $(document).ready(function() {
        // Initialize Select2 with search functionality
        $('.select2').select2({
            placeholder: "Select Please", // Placeholder text
            allowClear: true, // Allow clearing of selection
            width: '100%' // Full width
        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const newCustomerButton = document.getElementById("toggleNewCustomer");
        const newCustomerFields = document.getElementById("newCustomerFields");
        const customerTypeField = document.getElementById("customer_type_id");
        const closeNewCustomerButton = document.getElementById("closeNewCustomer");

        // Show "New Customer Fields" and make "Customer Type" readonly
        newCustomerButton.addEventListener("click", function () {
            newCustomerFields.style.display = "block"; // Show the new customer fields
            customerTypeField.disabled = true; // Make the Customer Type field readonly
        });

        // Hide "New Customer Fields" and make "Customer Type" editable
        closeNewCustomerButton.addEventListener("click", function () {
            newCustomerFields.style.display = "none"; // Hide the new customer fields
            customerTypeField.disabled = false; // Make the Customer Type field editable
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const partyTypeSelect = document.getElementById('distribution_party_id_customer');
        const shopFields = document.querySelectorAll('.shop-field');

        partyTypeSelect.addEventListener('change', function () {
            // Get the selected option text or value
            const selectedOptionText = this.options[this.selectedIndex].text;

            // Check if the selected option matches "Shop Cash Sales"
            if (selectedOptionText === 'Shop Cash Sales') {
                shopFields.forEach(field => field.classList.remove('d-none')); // Show fields
            } else {
                shopFields.forEach(field => field.classList.add('d-none')); // Hide fields
            }
        });
    });
</script>




@push('script_js')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery (required by Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
@endpush


@endsection
