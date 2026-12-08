<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receive Challan {{ $receive->receive_no }}</title>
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

        /* Two Column Box */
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
            width: 95px;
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
            font-size: 10px;
            font-weight: bold;
            text-align: left;
        }
        .items-table th:last-child {
            border-right: none;
        }
        .items-table td {
            padding: 4px 6px;
            font-size: 10px;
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
            font-size: 10px;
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
            margin-top: 25px;
            font-size: 9px;
            line-height: 1.4;
        }
        .terms-title {
            font-weight: bold;
            font-size: 9.5px;
            margin-bottom: 3px;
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
            margin-top: 40px;
            border-collapse: collapse;
            font-size: 10px;
            font-weight: bold;
        }
        .signature-table td {
            vertical-align: bottom;
            padding: 0;
        }
    </style>
</head>
<body>

    <!-- Document Title -->
    <div class="doc-title">MATERIAL RECEIVE CHALLAN</div>

    <!-- Company Header -->
    <div class="company-header">
        <div class="company-name">{{ $receive->godown ?: 'SUMIT SHUTTERING STORE(GJ)' }}</div>
        <div class="company-detail">Plot No-02, Anant Industrial Taluka Ankleshwar, Naugama</div>
        <div class="company-detail">DISTT: - Bharuch, GJ-393001</div>
        <div class="company-detail">GST NO:24ABAPG9040R1ZG Dt. (06.03.2024) STATE CODE 24 (GJ)</div>
        <div class="company-detail">HSN CODE 73084000 SAC CODE:997313</div>
        <div class="company-detail">PH NO: 7065023600,9899272586</div>
    </div>

    <!-- Goods Slogan -->
    <div class="goods-banner">MATERIAL RETURNED FROM HIRE</div>

    <!-- Receiver & Sender Box -->
    <table class="box-table">
        <tr>
            <!-- Left: Client Info -->
            <td class="box-col-left">
                <div class="box-header">Received From Client</div>
                <table class="inner-meta-table">
                    <tr>
                        <td class="label">Name</td>
                        <td class="fw-bold uppercase">{{ $receive->client->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Site Address</td>
                        <td>{{ $receive->site_address ?: ($receive->client->site_address ?: '—') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Billing Address</td>
                        <td>{{ $receive->billing_address ?: ($receive->client->permanent_address ?: '—') }}</td>
                    </tr>
                    <tr>
                        <td class="label">GSTIN No</td>
                        <td class="fw-bold">{{ $receive->client->gst_number ?: '24ABKFS3673C1Z7' }}</td>
                    </tr>
                </table>
            </td>

            <!-- Right: Voucher Details -->
            <td class="box-col-right">
                <div class="box-header" style="border-bottom: 1px solid #000;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="font-weight: bold; padding: 0;">Receive No.</td>
                            <td style="font-weight: bold; text-align: right; padding: 0;">{{ $receive->receive_no }}</td>
                        </tr>
                    </table>
                </div>
                <table class="inner-meta-table">
                    <tr>
                        <td class="label">Date</td>
                        <td>{{ $receive->date->format('d-M-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Client Ref #</td>
                        <td>{{ $receive->client_ref_no ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Billing Code</td>
                        <td>{{ $receive->billing_code ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Receiving Godown</td>
                        <td class="fw-bold">{{ $receive->godown }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Line Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 40px;" class="text-center">SNo.</th>
                <th>Item Description</th>
                <th style="width: 75px;" class="text-center">Returned</th>
                <th style="width: 75px;" class="text-center">Rejected</th>
                <th style="width: 75px;" class="text-center">Accepted</th>
                <th style="width: 85px;" class="text-right">Breakage/Rep</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receive->items as $index => $item)
                @php
                    $accepted = max(0, (float) $item->quantity - (float) $item->rejected_qty);
                    $charge = (float) $item->breakage_amt + (float) $item->repair_amt;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold uppercase">{{ $item->item_name }} ({{ $item->item_code }})</td>
                    <td class="text-center fw-bold">{{ (float) $item->quantity == (int) $item->quantity ? (int) $item->quantity : number_format((float) $item->quantity, 2) }}</td>
                    <td class="text-center">{{ (float) $item->rejected_qty > 0 ? ((float) $item->rejected_qty == (int) $item->rejected_qty ? (int) $item->rejected_qty : number_format((float) $item->rejected_qty, 2)) : '0' }}</td>
                    <td class="text-center fw-bold">{{ $accepted == (int) $accepted ? (int) $accepted : number_format($accepted, 2) }}</td>
                    <td class="text-right">{{ $charge > 0 ? '₹' . number_format($charge, 2) : '—' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-left">
                    Total Qty : <span style="margin-left: 15px;">{{ $totalQtyInWords }}</span>
                </td>
                <td class="text-center">{{ (float) $receive->total_quantity == (int) $receive->total_quantity ? (int) $receive->total_quantity : number_format((float) $receive->total_quantity, 2) }}</td>
                <td class="text-center">{{ number_format((float) $receive->total_rejected_qty, 2) }}</td>
                <td class="text-center">{{ number_format(max(0, (float) $receive->total_quantity - (float) $receive->total_rejected_qty), 2) }}</td>
                <td class="text-right">₹{{ number_format((float) ($receive->total_breakage_amt + $receive->total_repair_amt), 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <!-- Vehicle & Transport Details Grid -->
    <table class="transport-table">
        <tr>
            <td class="lbl">Vehicle No.</td>
            <td class="val" style="width: 250px;">{{ $receive->vehicle_number ?: 'GJ16AX2027' }}</td>
            <td class="lbl">Weight</td>
            <td class="val">{{ number_format((float) ($receive->total_weight_actual ?: $receive->total_weight_manual), 2) }} kg</td>
        </tr>
        <tr>
            <td class="lbl">Transporter</td>
            <td class="val" colspan="3">{{ $receive->transporter_name ?: 'SELF PARTY' }}</td>
        </tr>
        <tr>
            <td class="lbl">Driver Name</td>
            <td class="val">{{ $receive->driver_name ?: '—' }}</td>
            <td class="lbl">Driver Mob No</td>
            <td class="val">{{ $receive->driver_mobile_no ?: '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Mode of Transport</td>
            <td class="val">{{ strtoupper($receive->mode_of_transport ?: 'BY ROAD') }}</td>
            <td class="lbl">Gate Entry No</td>
            <td class="val">{{ $receive->gate_entry_no ?: '—' }}</td>
        </tr>
    </table>

    <!-- Terms & Conditions Block -->
    <div class="terms-block">
        <div class="terms-title">TERMS &amp; INSPECTION POLICIES</div>
        <ol class="terms-list">
            <li>Material received subject to quality inspection, repair assessment, and physical verification at godown.</li>
            <li>Damaged, twisted, or lost parts are charged as per standard hire agreement terms.</li>
            <li>Rejected materials must be removed by the customer within 7 days.</li>
            <li>All disputes subject to local jurisdiction only.</li>
        </ol>
    </div>

    <!-- Signature Block -->
    <table class="signature-table">
        <tr>
            <td style="width: 40%; text-align: left;">
                Store Keeper Signature ________________
            </td>
            <td style="width: 35%; text-align: center;">
                Quality Inspector ________________
            </td>
            <td style="width: 25%; text-align: right;">
                Carrier Signature _________
            </td>
        </tr>
    </table>

</body>
</html>
