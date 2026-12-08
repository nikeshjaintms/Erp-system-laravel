<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Work Order {{ $workOrder->work_order_no }}</title>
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
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        .doc-subtitle {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #444;
            margin-bottom: 10px;
        }

        .company-header {
            margin-bottom: 12px;
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }
        .company-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .company-detail {
            font-size: 9.5px;
            line-height: 1.35;
        }

        /* Two Column Box for Receiver and Work Order Details */
        .box-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000;
            margin-bottom: 10px;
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
            background-color: #e5e7eb;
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
            width: 100px;
            white-space: nowrap;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .items-table th {
            background-color: #e5e7eb;
            border: 1px solid #000;
            padding: 5px 6px;
            font-size: 10px;
            font-weight: bold;
            text-align: left;
        }
        .items-table td {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 10px;
        }

        .terms-box {
            border: 1px solid #000;
            padding: 8px;
            margin-bottom: 20px;
            font-size: 9.5px;
            background-color: #fafafa;
        }
        .terms-title {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .signatures-table td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
            font-size: 10px;
        }
        .signature-line {
            width: 70%;
            margin: 0 auto;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="company-header">
        <div class="company-name">{{ $workOrder->godown ?? 'SUMIT SHUTTERING STORE(GJ)' }}</div>
        <div class="company-detail">
            Specialist in Shuttering, Scaffolding &amp; Construction Equipment On Hire<br>
            Plot 14/A, GIDC Industrial Estate, Gujarat | GSTIN: 24AAAAA0000A1Z5 | Phone: +91 98765 43210
        </div>
    </div>

    <div class="doc-title">WORK ORDER &amp; HIRE RATE AGREEMENT</div>
    <div class="doc-subtitle">CONTRACT VOUCHER #{{ $workOrder->work_order_no }}</div>

    <table class="box-table">
        <tr>
            <td class="box-col-left">
                <div class="box-header">CLIENT &amp; SITE DETAILS</div>
                <div style="padding: 6px;">
                    <div class="fw-bold" style="font-size: 11px;">{{ $workOrder->client->name ?? '—' }}</div>
                    <div style="font-size: 9.5px; margin-top: 2px;">
                        <strong>Site Address:</strong> {{ $workOrder->effective_address }}
                    </div>
                    @if ($workOrder->billing_address)
                        <div style="font-size: 9.5px; margin-top: 2px;">
                            <strong>Billing Address:</strong> {{ $workOrder->billing_address }}
                        </div>
                    @endif
                    <div style="font-size: 9.5px; margin-top: 2px;">
                        <strong>Contact:</strong> {{ $workOrder->client->phone ?? '—' }} | 
                        <strong>GSTIN:</strong> {{ $workOrder->client->gst_number ?? '—' }}
                    </div>
                </div>
            </td>
            <td class="box-col-right">
                <div class="box-header">AGREEMENT PARAMETERS</div>
                <table class="inner-meta-table">
                    <tr>
                        <td class="label">Work Order No:</td>
                        <td class="fw-bold">{{ $workOrder->work_order_no }}</td>
                    </tr>
                    <tr>
                        <td class="label">Date:</td>
                        <td>{{ $workOrder->date?->format('d-M-Y') ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Client So.No:</td>
                        <td>{{ $workOrder->client_so_no ?: '—' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Godown:</td>
                        <td>{{ $workOrder->godown }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tonnage Rate:</td>
                        <td>
                            @if ($workOrder->is_tonnage_rate_used)
                                Rs. {{ number_format($workOrder->tonnage_rate, 2) }} / Ton
                            @else
                                Standard Item Rates
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Validity:</td>
                        <td>
                            @if ($workOrder->has_validity && $workOrder->validity_from_date && $workOrder->validity_to_date)
                                {{ $workOrder->validity_from_date->format('d/m/Y') }} to {{ $workOrder->validity_to_date->format('d/m/Y') }}
                            @else
                                Open / No Expiry
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">S.No</th>
                <th>Item Name / Description</th>
                <th style="width: 45px;" class="text-right">Days</th>
                <th style="width: 90px;">Item Code</th>
                <th style="width: 60px;" class="text-right">Qty</th>
                <th style="width: 85px;" class="text-right">Hire Rate (Rs.)</th>
                <th style="width: 95px;" class="text-right">Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workOrder->items as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td class="text-right">{{ $item->days > 0 ? $item->days : 1 }}</td>
                    <td class="fw-bold">{{ $item->item_code }}</td>
                    <td class="text-right fw-bold">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td class="text-right">Rs. {{ number_format((float) $item->hire_rate, 2) }}</td>
                    <td class="text-right fw-bold">Rs. {{ number_format((float) $item->calculated_amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f3f4f6; font-weight: bold;">
                <td colspan="4" class="text-right uppercase">Total Contracted Quantity:</td>
                <td class="text-right">{{ number_format((float) $workOrder->items->sum('quantity'), 2) }}</td>
                <td class="text-right uppercase">Total:</td>
                <td class="text-right">Rs. {{ number_format((float) $workOrder->total_calculated, 2) }}</td>
            </tr>
            <tr style="background-color: #fafafa;">
                <td colspan="6" class="text-right fw-bold uppercase">{{ $workOrder->gst_rate_label }}% GST:</td>
                <td class="text-right fw-bold">Rs. {{ number_format((float) $workOrder->gst_amount_calculated, 2) }}</td>
            </tr>
            <tr style="background-color: #e5e7eb; font-weight: bold; font-size: 10.5px;">
                <td colspan="6" class="text-right uppercase">Final Total:</td>
                <td class="text-right">Rs. {{ number_format((float) $workOrder->final_total_calculated, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    @if ($workOrder->description)
        <div class="terms-box">
            <div class="terms-title">Item Description</div>
            <div style="white-space: pre-line;">{{ $workOrder->description }}</div>
        </div>
    @endif

    <table class="signatures-table">
        <tr>
            <td>
                <div class="signature-line">
                    Client Authorized Signatory<br>
                    <span style="font-size: 8.5px; font-weight: normal; color: #555;">(With Seal &amp; Date)</span>
                </div>
            </td>
            <td>
                <div class="signature-line">
                    For {{ $workOrder->godown ?? 'SUMIT SHUTTERING STORE(GJ)' }}<br>
                    <span style="font-size: 8.5px; font-weight: normal; color: #555;">Authorized Signatory</span>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
