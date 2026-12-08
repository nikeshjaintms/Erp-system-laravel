<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Shuttering Quotation {{ $quotation->quotation_no }}</title>
    <style>
        @page {
            margin: 8mm 8mm 8mm 8mm;
            size: a4 portrait;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.8pt;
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
        .uppercase { text-transform: uppercase; }

        .page-num-top {
            text-align: right;
            font-size: 8pt;
            margin-bottom: 2px;
        }

        /* Header Brand Banner (Repeats on every page) */
        .header-brand-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .header-brand-table td {
            vertical-align: top;
            padding: 0;
        }
        .logo-box {
            width: 72px;
            height: 44px;
            border: 1.5px solid #000;
            background-color: #e5e7eb;
            text-align: center;
            vertical-align: middle;
            margin-top: 8px;
        }
        .logo-letter {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 28pt;
            font-weight: bold;
            line-height: 40px;
            color: #111;
        }
        .brand-title {
            font-size: 16.5pt;
            font-weight: normal;
            color: #1f2937;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }
        .brand-sub {
            font-size: 8pt;
            line-height: 1.32;
        }
        .quotation-subtitle {
            font-size: 9pt;
            font-weight: bold;
            margin-top: 3px;
        }

        /* Quotation Main Grid Table */
        .qt-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.2px solid #000;
        }
        .qt-table th,
        .qt-table td {
            border: 1px solid #000;
            padding: 3px 5px;
            vertical-align: middle;
            font-size: 8.5pt;
        }
        .qt-meta-row-1 td {
            background-color: #d1d5db;
            font-weight: bold;
            font-size: 9pt;
            padding: 4px 6px;
        }
        .qt-meta-row-2 td {
            background-color: #fff;
            font-weight: bold;
            font-size: 8.8pt;
            padding: 4px 6px;
        }
        .qt-col-headers th {
            background-color: #a6a6a6;
            font-weight: bold;
            font-size: 8.8pt;
            padding: 4px 4px;
            text-align: center;
            vertical-align: top;
        }
        .qt-totals-row td {
            font-weight: bold;
            font-size: 8.8pt;
            padding: 3.5px 5px;
            background-color: #fff;
        }

        /* Terms & Conditions */
        .terms-block {
            margin-top: 24px;
        }
        .terms-heading {
            font-size: 8.2pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 8px;
        }
        .terms-table {
            width: 100%;
            border-collapse: collapse;
        }
        .terms-table td {
            font-size: 7.7pt;
            line-height: 1.36;
            vertical-align: top;
            padding: 0.8px 0;
        }
        .term-num {
            width: 18px;
        }

        /* Signatures */
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        .sig-table td {
            font-size: 7.8pt;
            vertical-align: top;
            padding: 0;
        }
        .sig-gap {
            height: 36px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

@php
    $totalPages = count($pages);
    $gstLabel = rtrim(rtrim(number_format((float) $quotation->gst_rate, 2, '.', ''), '0'), '.');
    $fmtDec = fn ($v) => number_format((float) $v, 2, '.', '');
    $fmtQty = fn ($v) => abs((float) $v - round((float) $v)) < 0.001
        ? (string) (int) round((float) $v)
        : number_format((float) $v, 2, '.', '');
@endphp

@foreach($pages as $pageIdx => $page)
    @php
        $pageNum = $pageIdx + 1;
        $isLastPage = $pageNum === $totalPages;
    @endphp

    <div class="{{ ! $isLastPage ? 'page-break' : '' }}">
        <!-- Top Right Page X of Y -->
        <div class="page-num-top">Page {{ $pageNum }} of {{ $totalPages }}</div>

        <!-- Company Header Banner (Repeats cleanly on each page) -->
        <table class="header-brand-table">
            <tr>
                <td style="width: 11%;">
                    <div class="logo-box">
                        <div class="logo-letter">S</div>
                    </div>
                </td>
                <td style="width: 78%; text-align: center;">
                    <div class="brand-title">SUMIT SHUTTERING STORE</div>
                    <div class="brand-sub">DEALS in: - Steel Plates, Props, Channels, Clamps, Span, Cup Lock Etc.</div>
                    <div class="brand-sub fw-bold">24ABAPG9040R1ZG</div>
                    <div class="brand-sub">Off/Godown: {{ $quotation->godownModel?->address ?: 'Plot No-2, Anant Industrial, Taluka - Ankleshwar, Vill - Naugama, Distt-Bharuch, Gujarat-393001' }}</div>
                    <div class="brand-sub">Mob:{{ $quotation->godownModel?->contact_number ?: '9899272586/7065023600' }}, Contact.sumitshuttering@gmail.com</div>
                    <div class="quotation-subtitle">Shuttering Quotation</div>
                </td>
                <td style="width: 11%;"></td>
            </tr>
        </table>

        <!-- Contractor Meta + Line Items Table -->
        <table class="qt-table">
            <thead>
                <tr class="qt-meta-row-1">
                    <td colspan="4" class="text-left">Name of Contractor</td>
                    <td colspan="6" class="text-left">
                        Quotation Date &nbsp;&nbsp;&nbsp; {{ \Carbon\Carbon::parse($quotation->date)->format('d-M-Y') }}
                    </td>
                </tr>
                <tr class="qt-meta-row-2">
                    <td colspan="4" class="text-left">
                        Quotation No. &nbsp;&nbsp; {{ $quotation->quotation_no }}
                    </td>
                    <td colspan="6" class="text-left" style="padding: 0;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="border: none; width: 22%; padding: 4px 6px; font-weight: bold; font-size: 8.8pt;">Name</td>
                                <td style="border: none; width: 78%; padding: 4px 6px; font-weight: bold; font-size: 8.8pt; text-transform: uppercase;">{{ $quotation->contractor_name }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="qt-col-headers">
                    <th style="width: 5%; text-align: left;">SNo.</th>
                    <th style="width: 24%; text-align: center;">Items</th>
                    <th style="width: 6%; text-align: right;">Qty</th>
                    <th style="width: 8%; text-align: center;">Rate<br>(RPD)</th>
                    <th style="width: 8%; text-align: center;">Loss<br>Charge</th>
                    <th style="width: 6%; text-align: center;">Days</th>
                    <th style="width: 12%; text-align: center;">Rental Amt</th>
                    <th style="width: 11%; text-align: center;">Security<br>Amt</th>
                    <th style="width: 9%; text-align: center;">Weight</th>
                    <th style="width: 11%; text-align: center;">Total<br>Weight</th>
                </tr>
            </thead>
            <tbody>
                @forelse($page['items'] as $entry)
                    @php($item = $entry['item'])
                    <tr>
                        <td class="text-right">{{ $entry['sno'] }}</td>
                        <td class="text-left">{{ $item->item_name }}</td>
                        <td class="text-right">{{ $fmtQty($item->quantity) }}</td>
                        <td class="text-right">{{ $fmtDec($item->rate_rpd) }}</td>
                        <td class="text-right">{{ $fmtDec($item->loss_charge) }}</td>
                        <td class="text-right">{{ $item->days }}</td>
                        <td class="text-right">{{ $fmtDec($item->rental_amt) }}</td>
                        <td class="text-right">{{ $fmtDec($item->security_amt) }}</td>
                        <td class="text-right">{{ $fmtDec($item->weight) }}</td>
                        <td class="text-right">{{ $fmtDec($item->total_weight) }}</td>
                    </tr>
                @empty
                    @if(! $page['show_footer'])
                        <tr>
                            <td colspan="10" class="text-center" style="padding: 10px;">—</td>
                        </tr>
                    @endif
                @endforelse

                @if($page['show_footer'])
                    <tr class="qt-totals-row">
                        <td colspan="6" class="text-right">Total Amount</td>
                        <td class="text-right">{{ $fmtDec($quotation->total_rental_amt) }}</td>
                        <td class="text-right">{{ $fmtDec($quotation->total_security_amt) }}</td>
                        <td></td>
                        <td class="text-right">{{ $fmtDec($quotation->total_weight) }}</td>
                    </tr>
                    <tr class="qt-totals-row">
                        <td colspan="6" class="text-right">GST @ {{ $gstLabel }}%</td>
                        <td class="text-right">{{ $fmtDec($quotation->gst_amount) }}</td>
                        <td class="text-right">{{ $fmtDec($quotation->security_gst_amount) }}</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr class="qt-totals-row">
                        <td colspan="6" class="text-right">Grand Total</td>
                        <td class="text-right">{{ $fmtDec($quotation->grand_total) }}</td>
                        <td class="text-right">{{ $fmtDec($quotation->security_grand_total) }}</td>
                        <td colspan="2"></td>
                    </tr>
                @endif
            </tbody>
        </table>

        @if($page['show_footer'])
            <!-- Terms & Conditions -->
            <div class="terms-block">
                <div class="terms-heading">TERMS &amp; CONDITIONS:</div>
                <table class="terms-table">
                    @foreach($termsLines as $tIdx => $term)
                        <tr>
                            <td class="term-num">{{ $tIdx + 1 }}.</td>
                            <td>{{ $term }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <!-- Signatures -->
            <table class="sig-table">
                <tr>
                    <td style="width: 48%;">
                        <div>Signed for and on behalf of:</div>
                        <div>For</div>
                        <div class="sig-gap"></div>
                        <div>Through its Director</div>
                        <div>(Contractor)</div>
                    </td>
                    <td style="width: 52%;">
                        <div>Signed for and on behalf of:</div>
                        <div>For</div>
                        <div class="sig-gap"></div>
                        <div>Through its Director (Builder/Developer/Organizer/Owner)</div>
                    </td>
                </tr>
            </table>
        @endif
    </div>
@endforeach

</body>
</html>
