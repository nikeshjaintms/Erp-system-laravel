<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Issue Challan {{ $issue->issue_no }}</title>
    <style>
        @page {
            margin: 12mm 15mm 12mm 15mm;
            size: a4 portrait;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
            line-height: 1.3;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }

        .doc-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .company-header {
            margin-bottom: 12px;
        }
        .company-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .company-detail {
            font-size: 9.5px;
            line-height: 1.35;
        }

        .goods-banner {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.8px;
            margin: 10px 0 8px 0;
        }

        /* Two Column Box for Receiver and Challan */
        .box-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000;
            margin-bottom: 0;
        }
        .box-table td {
            vertical-align: top;
            padding: 0;
        }
        .box-col-left {
            width: 55%;
            border-right: 1.5px solid #000;
        }
        .box-col-right {
            width: 45%;
        }

        .box-header {
            background-color: #d1d5db;
            font-weight: bold;
            font-size: 10.5px;
            padding: 4px 6px;
            border-bottom: 1px solid #000;
        }

        .inner-meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .inner-meta-table td {
            padding: 3px 6px;
            font-size: 10px;
            vertical-align: top;
        }
        .inner-meta-table .label {
            font-weight: bold;
            width: 90px;
            white-space: nowrap;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            border-left: 1.5px solid #000;
            border-right: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
        }
        .items-table th {
            background-color: #d1d5db;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            border-right: 1px solid #000;
            padding: 5px 6px;
            font-size: 10.5px;
            font-weight: bold;
            text-align: left;
        }
        .items-table th:last-child {
            border-right: none;
        }
        .items-table td {
            padding: 5px 6px;
            font-size: 10.5px;
            border-bottom: 1px solid #000;
            border-right: 1px solid #000;
            vertical-align: middle;
        }
        .items-table td:last-child {
            border-right: none;
        }
        .items-table tfoot td {
            font-weight: bold;
            padding: 5px 6px;
            border-top: 1px solid #000;
            border-bottom: none;
            background-color: #f3f4f6;
            font-size: 10.5px;
        }

        /* Transport Grid */
        .transport-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 10px;
        }
        .transport-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }
        .transport-table .lbl {
            font-weight: bold;
            width: 130px;
        }
        .transport-table .val {
            font-weight: normal;
        }

        /* Terms Section */
        .terms-block {
            margin-top: 35px;
            font-size: 9.5px;
            line-height: 1.45;
        }
        .terms-title {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 4px;
        }
        .terms-list {
            margin: 0;
            padding-left: 14px;
        }
        .terms-list li {
            margin-bottom: 2px;
        }

        /* Signatures */
        .signature-table {
            width: 100%;
            margin-top: 45px;
            border-collapse: collapse;
            font-size: 10px;
            font-weight: bold;
        }
        .signature-table td {
            vertical-align: bottom;
            padding: 0;
        }
        .pdf-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.08;
            z-index: -1;
            width: 340px;
            text-align: center;
        }
        .pdf-watermark img {
            width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    @if(file_exists(public_path('Kamdhenu industries logo.png')))
        <div class="pdf-watermark">
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('Kamdhenu industries logo.png'))) }}" alt="Watermark">
        </div>
    @endif

    <!-- Document Title -->
    <div class="doc-title">ISSUE CHALLAN</div>

    <!-- Company Header (Godown / Central Header) -->
    <div class="company-header">
        <div class="company-name">{{ $issue->godown ?: 'KAMDHENU SHUTTERING STORE' }}</div>
        <div class="company-detail">SURVEY NO 80-A AND 80-B, MOTA SANJA, Jhagadiya Industrial Area</div>
        <div class="company-detail">DISTT: - Bharuch, GJ-393110</div>
        <div class="company-detail">GST NO:24ABGFK5390N1ZU Dt. (16.12.2026) STATE CODE 24 (GJ)</div>
        <div class="company-detail">HSN CODE 73084000 SAC CODE:997313</div>
        <div class="company-detail">PH NO: 7065023600,9899272586</div>
    </div>

    <!-- Goods Slogan -->
    <div class="goods-banner">GOODS FOR HIRE NOT FOR SALE</div>

    <!-- Receiver & Challan Details Box -->
    <table class="box-table">
        <tr>
            <!-- Left: Details Of Receiver -->
            <td class="box-col-left">
                <div class="box-header">Details Of Receiver</div>
                <table class="inner-meta-table">
                    <tr>
                        <td class="label">Name</td>
                        <td class="fw-bold uppercase">{{ $issue->client->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Billing Address</td>
                        <td>{{ $issue->billing_address ?: ($issue->client->permanent_address ?: $issue->client->site_address) }}</td>
                    </tr>
                    <tr>
                        <td class="label">State Code</td>
                        <td>{{ substr($issue->client->gst_number ?? '24', 0, 2) ?: '24' }}</td>
                    </tr>
                    <tr>
                        <td class="label">GSTIN No</td>
                        <td class="fw-bold">{{ $issue->client->gst_number ?: ($issue->transporter_gst_no ?: '24ABKFS3673C1Z7') }}</td>
                    </tr>
                </table>
            </td>

            <!-- Right: Challan & Site Details -->
            <td class="box-col-right">
                <div class="box-header" style="border-bottom: 1px solid #000;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="font-weight: bold; padding: 0;">Challan No.</td>
                            <td style="font-weight: bold; text-align: right; padding: 0;">{{ $issue->issue_no }}</td>
                        </tr>
                    </table>
                </div>
                <table class="inner-meta-table">
                    <tr>
                        <td class="label">Date</td>
                        <td>{{ $issue->date->format('d-M-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Site Address</td>
                        <td>{{ $issue->site_address ?: ($issue->client->site_address ?: '—') }}</td>
                    </tr>
                    <tr>
                        <td class="label">State Code</td>
                        <td>{{ substr($issue->client->gst_number ?? '24', 0, 2) ?: '24' }}</td>
                    </tr>
                    <tr>
                        <td class="label">GSTIN No</td>
                        <td class="fw-bold">{{ $issue->client->gst_number ?: ($issue->transporter_gst_no ?: '24ABKFS3673C1Z7') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Line Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 45px;" class="text-center">SNo.</th>
                <th>LEASING SERVICES</th>
                <th style="width: 90px;" class="text-center">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($issue->items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold uppercase">{{ $item->item_name }}</td>
                    <td class="text-center fw-bold">{{ (float) $item->quantity == (int) $item->quantity ? (int) $item->quantity : number_format((float) $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-left">
                    Total Qty : <span style="margin-left: 15px;">{{ $totalQtyInWords }}</span>
                </td>
                <td class="text-center">
                    <span style="float: left; font-weight: bold;">Total</span>
                    <span>{{ (float) $issue->total_quantity == (int) $issue->total_quantity ? (int) $issue->total_quantity : number_format((float) $issue->total_quantity, 2) }}</span>
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Vehicle & Transport Details Grid -->
    <table class="transport-table">
        <tr>
            <td class="lbl">Vehicle No.</td>
            <td class="val" style="width: 250px;">{{ $issue->vehicle_number ?: 'GJ16AX2027' }}</td>
            <td class="lbl">Weight</td>
            <td class="val">{{ number_format((float) ($issue->total_weight_actual ?: ($issue->total_weight_kg ?: $issue->total_weight_manual)), 2) }}</td>
        </tr>
        <tr>
            <td class="lbl">Transporter</td>
            <td class="val" colspan="3">{{ $issue->transporter_name ?: 'SELF PARTY' }}</td>
        </tr>
        <tr>
            <td class="lbl">Driver Name</td>
            <td class="val">{{ $issue->driver_name ?: 'CHTRSI BHAI' }}</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td class="lbl">Mode of Transport</td>
            <td class="val">{{ strtoupper($issue->mode_of_transport ?: 'BY ROAD') }}</td>
            <td class="lbl">Driver Mob No</td>
            <td class="val">{{ $issue->driver_mobile_no ?: '9724260359' }}</td>
        </tr>
    </table>

    <!-- Terms & Conditions Block -->
    <div class="terms-block">
        <div class="terms-title">TERMS</div>
        <ol class="terms-list">
            <li>The Customer is responsible for loss of material.</li>
            <li>The customer will receive &amp; return material at his own expense and responsibility.</li>
            <li>There will be holiday on sunday.</li>
            <li>Taking of goods will be till 4 P.M.</li>
            <li>All disputes are subject to gurgaon jurisdiction only.</li>
            <li>If material is unreturned to Sumit Shuttering Store, loss charge would be applicable.</li>
        </ol>
    </div>

    <!-- Signature Block -->
    <table class="signature-table">
        <tr>
            <td style="width: 40%; text-align: left;">
                Clerk Signature ________________________
            </td>
            <td style="width: 35%; text-align: center;">
                Please pay truck fare ________________
            </td>
            <td style="width: 25%; text-align: right;">
                Receiver Signature _________
            </td>
        </tr>
    </table>

</body>
</html>
