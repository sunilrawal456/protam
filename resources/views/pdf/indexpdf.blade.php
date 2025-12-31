<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Quotation #{{ $quote->folio ?? '' }}</title>
    <style>
        /* Reset default margins and padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12pt;
            line-height: 1.4;
        }

        /* Set page size and margins for PDF */
        @page {
            size: A4;
            margin: 20mm;
        }

        .container {
            width: 100%;
            max-width: 210mm; /* A4 width */
            margin: 0 auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 10pt;
            word-wrap: break-word;
        }

        .table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .text-primary {
            color: #007bff;
        }

        .text-right {
            text-align: right;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .col-8 {
            width: 66.66%;
            padding-right: 10px;
        }

        .col-4 {
            width: 33.33%;
        }

        .total-section {
            border: 1px solid #dee2e6;
            padding: 10px;
            background-color: #f8f9fa;
        }

        /* Ensure long content wraps properly */
        td, th {
            max-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Avoid page breaks inside table rows */
        tr {
            page-break-inside: avoid;
        }
        .quatation_text h1{
            margin:auto !important;
            text-align:center !important;
        }
        .quatation_text p{
            margin-left:40px;
        }
        
    </style>
</head>
<body>
    <div class="container">
       <div class="row mb-4">
            <div class="col-12 text-center quatation_text">
                <h1 class="text-primary ">Quotation #{{ $quote->folio }}</h1>
                <p class="mb-1"><strong>Date:</strong> {{ date('d-M-Y', strtotime($quote->quote_date)) }}</p>
                <p class="mb-1"><strong>Customer:</strong> {{ $quote->name }}</p>
                <p class="mb-1"><strong>Company:</strong> {{ $quote->company }}</p>
            </div>
        </div>


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Element</th>
                    <th>Dimensions</th>
                    <th>Glass A</th>
                    <th>Glass B</th>
                    <th>Separator (Type / Thickness(mm) / Color)</th>
                    <th>Pieced (Thickness(mm))</th>
                    <th>Circular Cut (Thickness(mm))</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotes as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->element == 1 ? 'Vidrio' : 'Thermopanel' }}</td>
                    <td>{{ $item->height }}mm x {{ $item->width }}mm</td>
                    <td>{{ $item->glasstype->name ?? '-' }} x {{ $item->glass_A_thickness ?? '-' }}mm</td>
                    <td>{{ $item->glasstype->name ?? '-' }} x {{ $item->glass_B_thickness ?? '-' }}mm</td>
                    <td>
                        {{ $item->seprator->name ?? '-' }} /
                        {{ $item->thickness_separator ?? '-' }} /
                        {{ $item->color_separator ?? '-' }}
                    </td>
                    <td>{{ $item->shapecut->name ?? '-' }} ({{ $item->piecedthickness ?? '-' }})</td>
                    <td>{{ $item->circularcutdetail->name ?? '-' }} ({{ $item->circularthickness ?? '-' }})</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row mt-4">
            <div class="col-8">
                <p><strong>Notes:</strong></p>
                <p>This quotation is valid for 30 days from the date of issue.</p>
            </div>
            <div class="col-4 text-right" style="margin-right:15px;">
                <div class="total-section">
                    <h4 class="text-primary">
                        Total: ${{ number_format($total, 2) }}
                    </h4>
                </div>
            </div>

        </div>
    </div>
</body>
</html>