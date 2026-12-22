<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Cattle Purchase Invoice</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* =========================
   GLOBAL RESET
========================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* =========================
   PAGE SETUP (MOST IMPORTANT)
========================= */
        @page {
            size: A4;
            margin: 10mm;
        }

        /* =========================
   BODY
========================= */
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #000;
            background: #fff;
            width: 100%;
        }

        /* =========================
   MAIN WRAPPER
========================= */
        .container {
            width: 100%;
            max-width: 190mm;
            /* A4 safe width */
            margin: 0 auto;
            padding: 0;
        }

        /* =========================
   HEADER
========================= */
        .header-section {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .company-info {
            text-align: center;
        }

        .company-info h2 {
            font-size: 24px;
            margin-bottom: 3px;
        }

        .company-info p {
            font-size: 12px;
        }

        /* =========================
   INVOICE BOX
========================= */
        .invoice-box {
            text-align: center;
        }

        .invoice-box div {
            border: 1px solid #000;
            padding: 5px;
            font-size: 12px;
            margin-bottom: 4px;
        }

        /* =========================
   INFO ROW
========================= */
        .dotted-row {
            display: flex;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .dotted-row span {
            min-width: 140px;
            font-weight: bold;
        }

        .dotted-line {
            flex-grow: 1;
            border-bottom: 1px dotted #000;
            margin-left: 6px;
        }

        /* =========================
   TABLE
========================= */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 13px;
            word-wrap: break-word;
        }

        th {
            text-align: left;
        }

        /* =========================
   FOOTER
========================= */
        .footer-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .footer-box {
            width: 18%;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 6px;
            font-size: 12px;
        }

        /* =========================
   PRINT RULES (CRITICAL)
========================= */
        @media print {

            body {
                margin: 0;
                padding: 0;
            }

            .container {
                width: 100%;
                max-width: 190mm;
                margin: 0 auto;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }
        }
    </style>

    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.location.href = '/cattel';
            };
        };
    </script>
</head>

<body>
    @php
        $companyId = session('company_id') ?? ($model->other_company_id ?? $model->company_id);

        $company = \App\Models\Company::find($companyId);
    @endphp


    <div class="container">

        <!-- HEADER -->
        <div class="header-section">
            <div></div>

            <div class="company-info">
                <h2>{{ $company->name ?? 'Company Name' }}</h2>
                <p>{{ $company->address ?? '' }}</p>
                <p>Email: {{ $company->email ?? '' }} | Phone: {{ $company->phone ?? '' }}</p>
            </div>

            <div class="invoice-box">
                <div>Invoice No</div>
                <div>INV-{{ date('Ymd') }}-{{ $cattel->id }}</div>
                <div>Cattle Purchase Invoice</div>
            </div>
        </div>

        <!-- DATE -->
        <div class="voucher-info">
            Date: {{ date('d/m/Y', strtotime($cattel->purchase_date)) }}
        </div>

        <!-- SUPPLIER INFO -->
        <div class="dotted-row">
            <span>Supplier Name</span>
            <div class="dotted-line">{{ optional($cattel->supplier)->name }}</div>
        </div>
        <div class="dotted-row">
            <span>Supplier Phone Number</span>
            <div class="dotted-line">{{ optional($cattel->supplier)->contact_number }}</div>
        </div>



        <!-- TABLE -->
        <table>
            <thead>
                <tr>
                    <th>Particulars</th>
                    <th style="width: 25%; text-align:center;">Amount (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="height:100px;">
                        <strong>Cattle Code:</strong> {{ $cattel->code }} <br>
                        <strong>Category:</strong> {{ optional($cattel->category)->name }} <br>
                        <strong>Breed:</strong> {{ optional($cattel->breed)->name }} <br>
                        <strong>Weight:</strong> {{ $cattel->weight }}
                    </td>
                    <td rowspan="2" style="text-align:center; font-size:16px;">
                        <strong>{{ number_format($cattel->price, 2) }}</strong>
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Fund:</strong> {{ optional(optional($cattel->payment)->fund)->name ?? 'Cash' }} |
                        <strong>Bank:</strong> {{ optional(optional($cattel->payment)->bank)->name ?? 'N/A' }} |
                        <strong>Account:</strong>
                        {{ optional(optional($cattel->payment)->account)->account_no ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Note:</strong> {{ $cattel->note ?? 'N/A' }}
                    </td>
                    <td style="text-align:center;">
                        <strong>{{ number_format($cattel->price, 2) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- FOOTER -->
        <div class="footer-section">
            <div class="footer-box">Prepared By</div>
            <div class="footer-box">Accountant</div>
            <div class="footer-box">Checked By</div>
            <div class="footer-box">Approved By</div>
            <div class="footer-box">Received By</div>
        </div>

    </div>
    <div class="container">

        <!-- HEADER -->
        <div class="header-section">
            <div></div>

            <div class="company-info">
                <h2>{{ $company->name ?? 'Company Name' }}</h2>
                <p>{{ $company->address ?? '' }}</p>
                <p>Email: {{ $company->email ?? '' }} | Phone: {{ $company->phone ?? '' }}</p>
            </div>

            <div class="invoice-box">
                <div>Invoice No</div>
                <div>INV-{{ date('Ymd') }}-{{ $cattel->id }}</div>
                <div>Cattle Purchase Invoice</div>
            </div>
        </div>

        <!-- DATE -->
        <div class="voucher-info">
            Date: {{ date('d/m/Y', strtotime($cattel->purchase_date)) }}
        </div>

        <!-- SUPPLIER INFO -->
        <div class="dotted-row">
            <span>Supplier Name</span>
            <div class="dotted-line">{{ optional($cattel->supplier)->name }}</div>
        </div>
        <div class="dotted-row">
            <span>Supplier Phone Number</span>
            <div class="dotted-line">{{ optional($cattel->supplier)->contact_number }}</div>
        </div>

        <!-- TABLE -->
        <table>
            <thead>
                <tr>
                    <th>Particulars</th>
                    <th style="width: 25%; text-align:center;">Amount (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="height:100px;">
                        <strong>Cattle Code:</strong> {{ $cattel->code }} <br>
                        <strong>Category:</strong> {{ optional($cattel->category)->name }} <br>
                        <strong>Breed:</strong> {{ optional($cattel->breed)->name }} <br>
                        <strong>Weight:</strong> {{ $cattel->weight }}
                    </td>
                    <td rowspan="2" style="text-align:center; font-size:16px;">
                        <strong>{{ number_format($cattel->price, 2) }}</strong>
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Fund:</strong> {{ optional(optional($cattel->payment)->fund)->name ?? 'Cash' }} |
                        <strong>Bank:</strong> {{ optional(optional($cattel->payment)->bank)->name ?? 'N/A' }} |
                        <strong>Account:</strong>
                        {{ optional(optional($cattel->payment)->account)->account_no ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Note:</strong> {{ $cattel->note ?? 'N/A' }}
                    </td>
                    <td style="text-align:center;">
                        <strong>{{ number_format($cattel->price, 2) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- FOOTER -->
        <div class="footer-section">
            <div class="footer-box">Prepared By</div>
            <div class="footer-box">Accountant</div>
            <div class="footer-box">Checked By</div>
            <div class="footer-box">Approved By</div>
            <div class="footer-box">Received By</div>
        </div>

    </div>

</body>

</html>
