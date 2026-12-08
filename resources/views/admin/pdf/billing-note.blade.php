<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $billingNote->note_type }} - {{ $billingNote->note_no }}</title>
    <style>
        @page {
            margin: 7mm 9mm 7mm 9mm;
            size: a4 portrait;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 8.8pt;
            line-height: 1.3;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .page-frame {
            border: 1.5px solid #000;
            width: 100%;
            min-height: 274mm;
            position: relative;
        }
        .header-box {
            width: 100%;
            border-bottom: 1.5px solid #000;
            padding: 8px 10px 6px 10px;
            text-align: center;
        }
        .company-name {
            font-family: 'Times New Roman', Georgia, serif;
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .company-sub {
            font-size: 8.5pt;
            margin-top: 2px;
        }
        .doc-title-bar {
            background-color: #d9e2ef;
            border-bottom: 1.5px solid #000;
            padding: 5px 10px;
            text-align: center;
            font-size: 11.5pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .cancelled-watermark {
            background-color: #fdecea;
            color: #b42318;
            border-bottom: 1.5px solid #000;
            text-align: center;
            padding: 3px;
            font-weight: bold;
            font-size: 9pt;
            letter-spacing: 2px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5px solid #000;
            table-layout: fixed;
        }
        .meta-table td {
            vertical-align: top;
            padding: 6px 8px;
            font-size: 8.4pt;
        }
        .meta-left {
            width: 54%;
            border-right: 1px solid #000;
        }
        .meta-right {
            width: 46%;
        }
        .kv-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kv-table td {
            padding: 2px 3px;
            vertical-align: top;
            font-size: 8.4pt;
        }
        .kv-label {
            font-weight: bold;
            width: 42%;
            white-space: nowrap;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table th {
            background-color: #d9d9d9;
            border-bottom: 1.5px solid #000;
            border-right: 1px solid #000;
            padding: 5px 5px;
            font-size: 8.5pt;
            font-weight: bold;
        }
        .items-table th:last-child,
        .items-table td:last-child {
            border-right: none;
        }
        .items-table td {
            border-bottom: 1px solid #bbb;
            border-right: 1px solid #000;
            padding: 5px 5px;
            font-size: 8.4pt;
            vertical-align: top;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            table-layout: fixed;
        }
        .summary-left {
            width: 58%;
            vertical-align: top;
            padding: 8px;
            border-right: 1px solid #000;
        }
        .summary-right {
            width: 42%;
            vertical-align: top;
            padding: 0;
        }
        .tax-table {
            width: 100%;
            border-collapse: collapse;
        }
        .tax-table td {
            padding: 4px 8px;
            border-bottom: 1px solid #ccc;
            font-size: 8.6pt;
        }
        .tax-table tr.net-row td {
            background-color: #d9e2ef;
            border-top: 1.5px solid #000;
            border-bottom: none;
            font-weight: bold;
            font-size: 9.5pt;
            padding: 6px 8px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-table td {
            padding: 8px 10px;
            vertical-align: top;
            font-size: 8.2pt;
        }
        .sign-box {
            text-align: right;
            vertical-align: bottom;
        }
        .sign-space {
            height: 44px;
        }
    </style>
</head>
<body>
    @php
        $isCredit = $billingNote->note_type === 'Credit Note';
        $headingTitle = $isCredit ? 'TAX CREDIT NOTE' : 'TAX DEBIT NOTE';
    @endphp

    <div class="page-frame">
        {{-- Company Header --}}
        <div class="header-box">
            <div class="company-name">SUMIT SHUTTERING STORE(GJ)</div>
            <div class="company-sub">
                GSTIN: <strong>24ABAPG9040R1ZG</strong> &nbsp;|&nbsp; State Code: <strong>24 (Gujarat)</strong> &nbsp;|&nbsp; Godown: {{ $billingNote->godownModel?->name ?? $billingNote->godown ?? 'Main Godown' }}
            </div>
        </div>

        {{-- Document Title --}}
        <div class="doc-title-bar">{{ $headingTitle }}</div>

        @if ($billingNote->status === 'Cancelled')
            <div class="cancelled-watermark">*** CANCELLED {{ strtoupper($billingNote->note_type) }} ***</div>
        @endif

        {{-- Party & Note Meta --}}
        <table class="meta-table">
            <tr>
                <td class="meta-left">
                    <div class="fw-bold" style="margin-bottom: 3px; text-decoration: underline;">Details of Receiver / Party:</div>
                    <div class="fw-bold" style="font-size: 9.4pt;">{{ strtoupper($billingNote->client?->name ?? 'N/A') }}</div>
                    @if ($billingNote->billing_address)
                        <div style="margin-top: 2px;"><strong>Billing Addr:</strong> {{ $billingNote->billing_address }}</div>
                    @endif
                    @if ($billingNote->site_address)
                        <div style="margin-top: 2px;"><strong>Site Addr:</strong> {{ $billingNote->site_address }}</div>
                    @endif
                    <div style="margin-top: 4px;">
                        <strong>Party GSTIN:</strong> {{ $billingNote->client?->gst_number ?: 'Unregistered' }}
                        &nbsp;|&nbsp; <strong>State Code:</strong> {{ $clientStateCode }}
                    </div>
                </td>
                <td class="meta-right">
                    <table class="kv-table">
                        <tr>
                            <td class="kv-label">{{ $billingNote->note_type }} No:</td>
                            <td class="fw-bold">{{ $billingNote->note_no }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Note Date:</td>
                            <td>{{ $billingNote->date?->format('d-M-Y') }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Against Invoice No:</td>
                            <td class="fw-bold">{{ $billingNote->invoice?->bill_no ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Invoice Date:</td>
                            <td>{{ $billingNote->invoice?->date?->format('d-M-Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Reason:</td>
                            <td>{{ $billingNote->reason ?: '—' }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Tax Category:</td>
                            <td>{{ $billingNote->tax_category ?? 'GST' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Line Items --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 6%;" class="text-center">Sr.</th>
                    <th style="width: 38%; text-align: left;">Description of Goods / Services</th>
                    <th style="width: 12%;" class="text-center">SAC / HSN</th>
                    <th style="width: 10%;" class="text-right">Qty</th>
                    <th style="width: 8%;" class="text-right">Days</th>
                    <th style="width: 12%;" class="text-right">Rate</th>
                    <th style="width: 14%;" class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($billingNote->items as $idx => $line)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ strtoupper($line->item_name) }}</div>
                            @if ($line->item_code)
                                <div style="font-size: 7.8pt; color: #444;">Code: {{ $line->item_code }}</div>
                            @endif
                            @if ($line->description)
                                <div style="font-size: 7.8pt; color: #333;">{{ $line->description }}</div>
                            @endif
                        </td>
                        <td class="text-center">{{ $line->sac_no ?: '-' }}</td>
                        <td class="text-right">{{ number_format((float) $line->quantity, 2) }}</td>
                        <td class="text-right">{{ (int) $line->days }}</td>
                        <td class="text-right">{{ number_format((float) $line->rate, 2) }}</td>
                        <td class="text-right fw-bold">{{ number_format((float) $line->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 12px;">No items specified.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Totals & Tax Breakdown --}}
        <table class="summary-table">
            <tr>
                <td class="summary-left">
                    <div class="fw-bold" style="font-size: 8.2pt; text-transform: uppercase;">Total {{ $billingNote->note_type }} Amount In Words:</div>
                    <div class="fw-bold" style="margin-top: 3px; font-size: 8.8pt;">{{ $netAmountInWords }}</div>

                    @if ($billingNote->narration)
                        <div style="margin-top: 8px; font-size: 8.2pt;">
                            <strong>Narration:</strong> {{ $billingNote->narration }}
                        </div>
                    @endif

                    @if (! empty($qrCodeDataUri))
                        <div style="margin-top: 10px;">
                            <img src="{{ $qrCodeDataUri }}" alt="QR" style="width: 72px; height: 72px; border: 1px solid #000; padding: 2px;">
                        </div>
                    @endif
                </td>
                <td class="summary-right">
                    <table class="tax-table">
                        <tr>
                            <td>Taxable Subtotal</td>
                            <td class="text-right fw-bold">{{ number_format((float) $billingNote->subtotal_amt, 2) }}</td>
                        </tr>
                        @if ($billingNote->cgst_enabled)
                            <tr>
                                <td>Add: CGST @ {{ number_format((float) $billingNote->cgst_percent, 2) }}%</td>
                                <td class="text-right">{{ number_format((float) $billingNote->cgst_amt, 2) }}</td>
                            </tr>
                        @endif
                        @if ($billingNote->sgst_enabled)
                            <tr>
                                <td>Add: SGST @ {{ number_format((float) $billingNote->sgst_percent, 2) }}%</td>
                                <td class="text-right">{{ number_format((float) $billingNote->sgst_amt, 2) }}</td>
                            </tr>
                        @endif
                        @if ($billingNote->igst_enabled)
                            <tr>
                                <td>Add: IGST @ {{ number_format((float) $billingNote->igst_percent, 2) }}%</td>
                                <td class="text-right">{{ number_format((float) $billingNote->igst_amt, 2) }}</td>
                            </tr>
                        @endif
                        @if ($billingNote->round_off_enabled)
                            <tr>
                                <td>Round Off</td>
                                <td class="text-right">{{ number_format((float) $billingNote->round_off_amt, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="net-row">
                            <td>Net {{ $billingNote->note_type }} Amt</td>
                            <td class="text-right">&#8377; {{ number_format((float) $billingNote->net_amt, 2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Declaration & Signatory --}}
        <table class="footer-table">
            <tr>
                <td style="width: 60%;">
                    <div class="fw-bold">Declaration:</div>
                    <div>
                        Certified that the particulars given above are true and correct, and represent an adjustment against
                        Invoice No. <strong>{{ $billingNote->invoice?->bill_no ?? 'N/A' }}</strong>.
                    </div>
                </td>
                <td class="sign-box" style="width: 40%;">
                    <div class="fw-bold">For SUMIT SHUTTERING STORE(GJ)</div>
                    <div class="sign-space"></div>
                    <div>Authorised Signatory</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
