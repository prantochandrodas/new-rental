<!DOCTYPE html>
<html>

<head>
    <title>Invoice</title>
    <link rel="stylesheet" href="styles.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <script>
        window.addEventListener("load", function() {
            window.print();
        });

        window.onafterprint = function() {
            window.close();
            window.location.href = document.referrer;
        };
    </script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }

        .invoice-container {
            background: #f5f5f5;
            padding: 25px;
            border-radius: 8px;
            max-width: 800px;
            margin: auto;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }

        .invoice-header h2 {
            font-weight: bold;
            color: #333;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        .invoice-details div {
            font-size: 14px;
        }

        .product-table {
            width: 100%;
            margin-top: 15px;
        }

        .product-table th,
        .product-table td {
            padding: 10px;
            text-align: center;
        }

        .product-table th {
            background: #b1b5b9 !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            /* Fallback in case background doesn't print */
        }

        .product-table tr:nth-child(even) {
            background-color: #eeeeee;
        }

        .total-section {
            margin-top: 20px;
            text-align: right;
            font-size: 16px;
        }

        .total-section p {
            font-weight: bold;
            margin: 5px 0;
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            margin-top: 20px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div>
                <h2>Invoice</h2>
                <p><strong>Bill No:</strong> {{ $sale->invoice_number }}</p>
                <p><strong>Date:</strong> {{ date('d/m/Y', strtotime($sale->date)) }}</p>
            </div>
            <div style="text-align: right;">
                <p><strong>Customer:</strong> {{ $sale->customer?->name }}</p>
                <p><strong>Mobile:</strong> {{ $sale->customer?->number }}</p>
                <p><strong>Address:</strong> {{ $sale->customer?->address }}</p>
            </div>
        </div>

        <table class="product-table">
            <thead>
                <tr>
                    <th>SL No.</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->saleInfo as $sale_detail)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $sale_detail->product?->name ?? 'N/A' }}</td>
                        <td>{{ floatval($sale_detail->quantity) }}</td>
                        <td>{{ number_format($sale_detail->price, 2) }}</td>
                        <td>{{ number_format($sale_detail->quantity * $sale_detail->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            @php
                $salePayAmount = (float) $sale_detail->price - (float) $sale_detail->due_amount;
            @endphp
            <p>Total Payable: {{ $sale_detail->price }}</p>
            <p>Paid Amount: {{ $salePayAmount }}</p>
            <p>Due Amount: {{ $sale_detail->due_amount }}</p>
        </div>

        <p class="footer-text">Thank you for your business!</p>
    </div>
</body>

</html>
