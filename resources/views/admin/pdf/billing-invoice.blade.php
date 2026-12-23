<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>GST Invoice {{ $billing->bill_no }}</title>
    <style>
        @page {
            margin: 7mm 9mm 7mm 9mm;
            size: a4 portrait;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            color: #000;
            line-height: 1.25;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .fw-normal { font-weight: normal; }
        .uppercase { text-transform: uppercase; }
        .serif { font-family: "Times New Roman", Times, Georgia, serif; }

        /* Page 1 Top Company Header (Exact Reference Match) */
        .gst-top-title {
            text-align: center;
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 11.5pt;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .statutory-right {
            text-align: right;
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 8.2pt;
            font-weight: bold;
            line-height: 1.3;
            margin-bottom: 1px;
        }
        .company-block {
            text-align: center;
            margin-bottom: 8px;
        }
        .company-title {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 19pt;
            font-weight: bold;
            letter-spacing: 0.2px;
            margin: 0 0 2px 0;
        }
        .company-sub-serif {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 9.5pt;
            line-height: 1.3;
        }
        .company-email-sans {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            margin-top: 2px;
        }

        /* Full-page outer bordered frame */
        .page-frame {
            position: relative;
            width: 100%;
            border: 1.5px solid #000;
        }
        .page-frame-first {
            height: 224mm;
        }
        .page-frame-next {
            height: 264mm;
        }

        /* Vertical column extension lines for intermediate pages (Page 1..N-1) */
        .col-guide-layer {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 18px;
            z-index: 1;
        }
        .col-guide-table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
        }
        .col-guide-table td {
            padding: 0;
            height: 100%;
        }

        /* Party & Bill Meta Split Box */
        .meta-split-table {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 2;
            background: #fff;
        }
        .meta-split-table > tbody > tr > td {
            vertical-align: top;
            padding: 3px 5px;
        }
        .meta-left {
            width: 51%;
            border-right: 1.5px solid #000;
        }
        .meta-right {
            width: 49%;
        }
        .kv-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kv-table td {
            padding: 1.5px 2px;
            vertical-align: top;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            font-weight: bold;
            line-height: 1.25;
        }
        .kv-label {
            white-space: nowrap;
            width: 86px;
        }
        .kv-label-sm {
            white-space: nowrap;
            width: 68px;
        }

        /* E-Invoice Details Row (Page 1 Only) */
        .einvoice-box {
            width: 100%;
            border-collapse: collapse;
            border-top: 1.5px solid #000;
            position: relative;
            z-index: 2;
            background: #fff;
            table-layout: fixed;
        }
        .einvoice-left {
            width: 65%;
            padding: 4px 8px 6px 6px;
            vertical-align: top;
        }
        .einvoice-right {
            width: 35%;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle;
        }
        .einvoice-heading {
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
            font-size: 9.5pt;
            margin-bottom: 8px;
        }
        .einvoice-kv {
            width: 100%;
            border-collapse: collapse;
        }
        .einvoice-kv td {
            padding: 3px 2px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            vertical-align: top;
        }
        .einvoice-kv .ek-lbl {
            font-weight: bold;
            width: 138px;
            white-space: nowrap;
        }
        .irn-value {
            word-break: break-all;
            font-size: 8.5pt;
            line-height: 1.25;
        }

        /* Hire Charges Line Items Table */
        .hire-table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1.5px solid #000;
            position: relative;
            z-index: 2;
        }
        .hire-table th {
            background-color: #c0c0c0;
            border-bottom: 1.5px solid #000;
            padding: 5px 5px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            font-weight: bold;
            vertical-align: middle;
        }
        .hire-table th.col-sep,
        .hire-table td.col-sep {
            border-left: 1px solid #000;
        }
        .hire-table td {
            padding: 1.2px 5px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            vertical-align: top;
            line-height: 1.22;
        }
        .item-title-cell {
            padding-top: 5px !important;
            padding-bottom: 1px !important;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8.8pt;
        }
        .slab-qty-cell {
            padding-left: 5px !important;
        }
        .slab-summary-cell {
            background-color: #c0c0c0;
            border: 1.2px solid #000;
            font-weight: bold;
            text-align: right;
            padding: 2px 5px !important;
            font-size: 8.8pt;
        }
        .slab-summary-cell-last {
            background-color: #c0c0c0;
            border-top: 1.2px solid #000;
            border-bottom: 1.2px solid #000;
            border-left: 1.2px solid #000;
            border-right: none;
            font-weight: bold;
            text-align: right;
            padding: 2px 5px !important;
            font-size: 8.8pt;
        }
        .item-spacer-cell {
            height: 6px;
            padding: 0 !important;
        }

        /* Bottom Anchored Footer Wrapper inside Full-Page Frame */
        .frame-bottom-wrap {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            background: #fff;
            z-index: 3;
        }

        /* Balance Qty Block */
        .balance-qty-box {
            border-top: 1.2px solid #000;
            border-bottom: 1.2px solid #000;
            padding: 5px 8px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.8pt;
            font-weight: bold;
            line-height: 1.35;
        }

        /* Totals & Words Section */
        .totals-box {
            border-bottom: 1.2px solid #000;
            padding: 5px 8px 4px 8px;
        }
        .totals-inner-table {
            width: 36%;
            margin-left: auto;
            border-collapse: collapse;
        }
        .totals-inner-table td {
            padding: 1.5px 2px;
        }
        .totals-inner-table .tot-label {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 10pt;
            text-align: left;
        }
        .totals-inner-table .tot-val {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            font-weight: bold;
            text-align: right;
        }
        .grand-total-row .tot-label {
            font-weight: bold;
            font-size: 10.5pt;
            padding-top: 3px;
        }
        .grand-total-row .tot-val {
            font-weight: bold;
            font-size: 9.5pt;
            padding-top: 3px;
        }
        .words-line {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-weight: bold;
            font-size: 9pt;
            margin-top: 4px;
        }

        /* Bank Details & Signatory Block */
        .bank-footer-box {
            padding: 5px 10px 4px 10px;
        }
        .bank-sig-table {
            width: 100%;
            border-collapse: collapse;
        }
        .bank-sig-table td {
            vertical-align: bottom;
            padding: 0;
        }
        .bank-heading {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-weight: bold;
            font-size: 10.5pt;
            margin-bottom: 2px;
            padding-left: 16px;
        }
        .bank-lines {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 9.5pt;
            line-height: 1.38;
            text-decoration: underline;
            padding-left: 24px;
        }
        .note-line {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.5pt;
            font-weight: bold;
            margin-top: 6px;
        }
        .computer-gen-line {
            font-family: "Times New Roman", Times, Georgia, serif;
            text-align: center;
            font-size: 10pt;
            margin-top: 4px;
            margin-bottom: 2px;
        }

        /* Page Number Bar & Continue Label */
        .page-num-bar {
            border-top: 1.2px solid #000;
            padding: 2.5px 12px;
            text-align: right;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            height: 18px;
        }
        .continue-label {
            text-align: right;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            font-weight: bold;
            margin-top: 2px;
        }
        .page-break {
            page-break-after: always;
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

@php
    $totalPages = count($pages);
    $companyName = 'KAMDHENU SHUTTERING STORE';
    $companyAddress = $billing->godownModel?->address ?: 'SURVEY NO 80-A AND 80-B, MOTA SANJA, Jhagadiya Industrial Area, DISTT:- Bharuch, GJ-393110';
    $companyPhone = $billing->godownModel?->contact_number ?: '7065023600, 9899272586';
    $clientName = strtoupper($billing->client->name ?? 'N/A');
    $clientBillingAddr = strtoupper($billing->billing_address ?: ($billing->client->permanent_address ?: ($billing->client->site_address ?: '—')));
    $clientSiteAddr = strtoupper($billing->site_address ?: ($billing->client->site_address ?: '—'));
    $clientGst = strtoupper($billing->client->gst_number ?: 'URP');

    $fmtAmount = fn ($v) => number_format((float) $v, 2, '.', '');
    $fmtNum = fn ($v) => abs((float) $v - round((float) $v)) < 0.001
        ? number_format((float) $v, 0)
        : number_format((float) $v, 2);
    $fmtSubNum = fn ($v) => abs((float) $v - round((float) $v)) < 0.001
        ? (string) (int) round((float) $v)
        : number_format((float) $v, 2, '.', '');
    $fmtPct = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');

    $hasExtraCharges = (float) $billing->discount_amt > 0
        || (float) $billing->breakage_charges > 0
        || (float) $billing->loss_charges > 0
        || (float) $billing->repair_charges > 0
        || (float) $billing->cartage > 0
        || (float) ($billing->loading + $billing->unloading) > 0
        || (float) ($billing->laffa + $billing->miscellaneous) > 0
        || (float) ($billing->dismantling_charges + $billing->painting_charges) > 0
        || (float) $billing->green_tax > 0;
@endphp

@foreach($pages as $pageIdx => $page)
    @php
        $pageNum = $pageIdx + 1;
        $isFirstPage = $pageNum === 1;
        $isLastPage = $pageNum === $totalPages;
    @endphp

    <div class="{{ ! $isLastPage ? 'page-break' : '' }}">
    @if($isFirstPage)
        <!-- Top GST INVOICE Header (Page 1 Only) -->
        <div class="gst-top-title">GST INVOICE</div>

        <div class="statutory-right">
            <div>GST NO :24ABGFK5390N1ZU DT(16-12-2026) &nbsp;&nbsp; PAN NO ABGFK5390N</div>
            <div>STATE CODE : 24 (GJ)</div>
            <div>HSN CODE :73084000 &nbsp; SAC CODE:997313</div>
        </div>

        <div class="company-block">
            <div class="company-title">{{ $companyName }}</div>
            @if($billing->godownModel?->incharge_name)
                <div class="company-sub-serif">(Prop / Incharge : {{ strtoupper($billing->godownModel->incharge_name) }})</div>
            @endif
            <div class="company-sub-serif">HEAD OFFICE: {{ $companyAddress }}</div>
            <div class="company-sub-serif">Mob :{{ $companyPhone }}</div>
            <div class="company-email-sans">EMAIL ID: info@sumitshutteringstore.com</div>
        </div>
    @endif

    <!-- Main Full-Height Outer Bordered Frame -->
    <div class="page-frame {{ $isFirstPage ? 'page-frame-first' : 'page-frame-next' }}">

        @if(! empty($page['items']))
            <!-- Extend vertical table column borders cleanly down to the bottom section / footer -->
            <div class="col-guide-layer">
                <table class="col-guide-table">
                    <tr>
                        <td style="width: 39%;"></td>
                        <td style="width: 17%;"></td>
                        <td style="width: 9%; border-left: 1px solid #000;"></td>
                        <td style="width: 7%; border-left: 1px solid #000;"></td>
                        <td style="width: 10%; border-left: 1px solid #000;"></td>
                        <td style="width: 8%; border-left: 1px solid #000;"></td>
                        <td style="width: 10%; border-left: 1px solid #000;"></td>
                    </tr>
                </table>
            </div>
        @endif

        <!-- Repeating Party & Bill Metadata Header -->
        <table class="meta-split-table">
            <tr>
                <td class="meta-left">
                    <table class="kv-table">
                        <tr>
                            <td class="kv-label">Party Name</td>
                            <td class="uppercase">{{ $clientName }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">Billing Address</td>
                            <td class="uppercase">{{ $clientBillingAddr }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">State Code</td>
                            <td>{{ $clientStateCode }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label">GST No</td>
                            <td>{{ $clientGst }}</td>
                        </tr>
                    </table>
                </td>
                <td class="meta-right">
                    <table class="kv-table">
                        <tr>
                            <td class="kv-label-sm">Bill No</td>
                            <td>{{ $billing->bill_no }}</td>
                            <td style="width: 34px;">Date</td>
                            <td style="width: 68px;">{{ \Carbon\Carbon::parse($billing->date)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label-sm">From Date</td>
                            <td>{{ \Carbon\Carbon::parse($billing->from_date)->format('d-m-Y') }}</td>
                            <td style="width: 34px;">To</td>
                            <td style="width: 68px;">{{ \Carbon\Carbon::parse($billing->to_date)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label-sm">Site Address</td>
                            <td colspan="3" class="uppercase">{{ $clientSiteAddr }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label-sm">Statecode</td>
                            <td colspan="3">{{ $clientStateCode }}</td>
                        </tr>
                        <tr>
                            <td class="kv-label-sm">GST No</td>
                            <td colspan="3">{{ $clientGst }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right" style="padding-top: 2px;">
                                @if($billing->work_order_no)
                                    <span style="margin-right: 10px;">WO: {{ $billing->work_order_no }}</span>
                                @endif
                                Running Bill
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        @if($isFirstPage)
            <!-- E-Invoice Details + QR Code Box (Page 1 Only) -->
            <table class="einvoice-box">
                <tr>
                    <td class="einvoice-left">
                        <div class="einvoice-heading">E-Invoice Details</div>
                        <table class="einvoice-kv">
                            <tr>
                                <td class="ek-lbl">Acknowledgement No</td>
                                <td>{{ $billing->ack_no ?: '—' }}</td>
                            </tr>
                            <tr>
                                <td class="ek-lbl">Acknowledgement Date</td>
                                <td>{{ $billing->ack_date ? \Carbon\Carbon::parse($billing->ack_date)->format('d-m-Y') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="ek-lbl">IRN</td>
                                <td class="irn-value">{!! $billing->irn ? nl2br(e(wordwrap($billing->irn, 34, "\n", true))) : '—' !!}</td>
                            </tr>
                        </table>
                    </td>
                    <td class="einvoice-right">
                        <img src="{{ $qrCodeDataUri }}" alt="E-Invoice QR Code" style="width: 90px; height: 90px; display: inline-block;">
                    </td>
                </tr>
            </table>
        @endif

        @if(! empty($page['items']))
            <!-- Line Items Hire Charges Table -->
            <table class="hire-table">
                <thead>
                    <tr>
                        <th style="width: 39%; text-align: left; padding-left: 22px;">Description For Hire Charges</th>
                        <th style="width: 17%; text-align: center;">Period</th>
                        <th style="width: 9%; text-align: center;" class="col-sep">GST SAC<br>No</th>
                        <th style="width: 7%; text-align: center;" class="col-sep">Days</th>
                        <th style="width: 10%; text-align: center;" class="col-sep">Number</th>
                        <th style="width: 8%; text-align: center;" class="col-sep">Rate</th>
                        <th style="width: 10%; text-align: center;" class="col-sep">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($page['items'] as $itemRow)
                        <!-- Item Name Header -->
                        <tr>
                            <td colspan="2" class="item-title-cell">{{ strtoupper($itemRow['item_name']) }}</td>
                            <td class="col-sep"></td>
                            <td class="col-sep"></td>
                            <td class="col-sep"></td>
                            <td class="col-sep"></td>
                            <td class="col-sep"></td>
                        </tr>

                        <!-- Date-wise Slabs -->
                        @foreach($itemRow['slabs'] as $slabIdx => $slab)
                            <tr>
                                <td class="slab-qty-cell">{{ $slab['label'] }}</td>
                                <td class="text-right" style="padding-right: 10px;">{{ $slab['period'] }}</td>
                                <td class="col-sep text-center">{{ $slabIdx === 0 ? $itemRow['sac_no'] : '' }}</td>
                                <td class="col-sep text-right" style="padding-right: 6px;">{{ $slab['days'] }}</td>
                                <td class="col-sep text-right">{{ $fmtSubNum($slab['number']) }}</td>
                                <td class="col-sep"></td>
                                <td class="col-sep"></td>
                            </tr>
                        @endforeach

                        <!-- Item Shaded Totals Summary Bar -->
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="col-sep"></td>
                            <td class="col-sep"></td>
                            <td class="slab-summary-cell">{{ $fmtNum($itemRow['total_number']) }}</td>
                            <td class="slab-summary-cell">{{ $fmtAmount($itemRow['rate']) }}</td>
                            <td class="slab-summary-cell-last">{{ $fmtAmount($itemRow['amount']) }}</td>
                        </tr>

                        <!-- Breathing Spacer Between Items -->
                        <tr>
                            <td colspan="2" class="item-spacer-cell"></td>
                            <td class="col-sep item-spacer-cell"></td>
                            <td class="col-sep item-spacer-cell"></td>
                            <td class="col-sep item-spacer-cell"></td>
                            <td class="col-sep item-spacer-cell"></td>
                            <td class="col-sep item-spacer-cell"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Anchored Bottom Section inside Page Frame -->
        <div class="frame-bottom-wrap">
            @if($page['show_footer'])
                <!-- Closing Balance Summary -->
                <div class="balance-qty-box">
                    Balance Qty:{{ $balanceQtyText ?: ' —' }}
                </div>

                <!-- Totals & Amount In Words -->
                <div class="totals-box">
                    <table class="totals-inner-table">
                        @if($hasExtraCharges)
                            <tr>
                                <td class="tot-label">Hire Charges</td>
                                <td class="tot-val">{{ $fmtAmount($billing->hire_charges_before_discount ?: $billing->total_hire_amt) }}</td>
                            </tr>
                            @if((float) $billing->discount_amt > 0)
                                <tr>
                                    <td class="tot-label">Less: Discount ({{ $fmtPct($billing->discount_percent) }}%)</td>
                                    <td class="tot-val">-{{ $fmtAmount($billing->discount_amt) }}</td>
                                </tr>
                            @endif
                            @if((float) $billing->breakage_charges > 0)
                                <tr><td class="tot-label">Breakage Charges</td><td class="tot-val">{{ $fmtAmount($billing->breakage_charges) }}</td></tr>
                            @endif
                            @if((float) $billing->loss_charges > 0)
                                <tr><td class="tot-label">Loss Charges</td><td class="tot-val">{{ $fmtAmount($billing->loss_charges) }}</td></tr>
                            @endif
                            @if((float) $billing->repair_charges > 0)
                                <tr><td class="tot-label">Repair Charges</td><td class="tot-val">{{ $fmtAmount($billing->repair_charges) }}</td></tr>
                            @endif
                            @if((float) $billing->cartage > 0)
                                <tr><td class="tot-label">Cartage</td><td class="tot-val">{{ $fmtAmount($billing->cartage) }}</td></tr>
                            @endif
                            @if((float) ($billing->loading + $billing->unloading) > 0)
                                <tr><td class="tot-label">Loading / Unloading</td><td class="tot-val">{{ $fmtAmount($billing->loading + $billing->unloading) }}</td></tr>
                            @endif
                            @if((float) ($billing->laffa + $billing->miscellaneous) > 0)
                                <tr><td class="tot-label">Laffa &amp; Misc</td><td class="tot-val">{{ $fmtAmount($billing->laffa + $billing->miscellaneous) }}</td></tr>
                            @endif
                            @if((float) ($billing->dismantling_charges + $billing->painting_charges) > 0)
                                <tr><td class="tot-label">Dismantling &amp; Painting</td><td class="tot-val">{{ $fmtAmount($billing->dismantling_charges + $billing->painting_charges) }}</td></tr>
                            @endif
                            @if((float) $billing->green_tax > 0)
                                <tr><td class="tot-label">Green Tax</td><td class="tot-val">{{ $fmtAmount($billing->green_tax) }}</td></tr>
                            @endif
                        @endif

                        <tr>
                            <td class="tot-label fw-bold">Total Amount</td>
                            <td class="tot-val">{{ $fmtAmount($billing->taxable_amt) }}</td>
                        </tr>

                        @if((float) $billing->cgst_amt > 0)
                            <tr>
                                <td class="tot-label fw-normal">CGST ({{ $fmtPct($billing->cgst_percent) }}%)</td>
                                <td class="tot-val">{{ $fmtAmount($billing->cgst_amt) }}</td>
                            </tr>
                        @endif
                        @if((float) $billing->sgst_amt > 0)
                            <tr>
                                <td class="tot-label fw-normal">SGST ({{ $fmtPct($billing->sgst_percent) }}%)</td>
                                <td class="tot-val">{{ $fmtAmount($billing->sgst_amt) }}</td>
                            </tr>
                        @endif
                        @if((float) $billing->igst_amt > 0)
                            <tr>
                                <td class="tot-label fw-normal">IGST ({{ $fmtPct($billing->igst_percent) }}%)</td>
                                <td class="tot-val">{{ $fmtAmount($billing->igst_amt) }}</td>
                            </tr>
                        @endif
                        @if((float) $billing->tcs_amt > 0)
                            <tr>
                                <td class="tot-label fw-normal">TCS ({{ rtrim(rtrim(number_format((float) $billing->tcs_percent, 3, '.', ''), '0'), '.') }}%)</td>
                                <td class="tot-val">{{ $fmtAmount($billing->tcs_amt) }}</td>
                            </tr>
                        @endif
                        @if((float) $billing->round_off_amt != 0)
                            <tr>
                                <td class="tot-label fw-normal">Round Off</td>
                                <td class="tot-val">{{ $fmtAmount($billing->round_off_amt) }}</td>
                            </tr>
                        @endif

                        <tr class="grand-total-row">
                            <td class="tot-label">Grand Total</td>
                            <td class="tot-val">{{ $fmtAmount($billing->net_amt) }}</td>
                        </tr>
                    </table>

                    <div class="words-line">{{ $netAmountInWords }}</div>
                </div>

                <!-- Bank Details, Signatory & Note -->
                <div class="bank-footer-box">
                    <table class="bank-sig-table">
                        <tr>
                            <td style="width: 55%;">
                                <div class="bank-heading">BANK DETAILS</div>
                                <div class="bank-lines">
                                    HDFC BANK LTD<br>
                                    A/C NO : 50200012345678<br>
                                    IFSC CODE : HDFC0001234<br>
                                    ANKLESHWAR GIDC BRANCH,<br>
                                    DISTT : BHARUCH - 393001
                                </div>
                            </td>
                            <td style="width: 45%; text-align: right; padding-right: 12px;">
                                <div style="height: 44px;"></div>
                                <div class="serif fw-bold" style="font-size: 9.5pt;">FOR &nbsp;{{ $companyName }}</div>
                            </td>
                        </tr>
                    </table>

                    <div class="note-line">
                        NOTE : In Case, the invoice is not paid within 15 Days, SSS is eligible to charge interest @18% .
                    </div>
                    <div class="computer-gen-line">
                        This is a computer Generated invoice no stamp required.
                    </div>
                </div>
            @endif

            <!-- Page X of Y Footer Bar -->
            <div class="page-num-bar">
                Page {{ $pageNum }} of {{ $totalPages }}
            </div>
        </div>
    </div>

    @if(! $isLastPage)
        <div class="continue-label">Continue from Next Page</div>
    @endif
    </div>
@endforeach

</body>
</html>
