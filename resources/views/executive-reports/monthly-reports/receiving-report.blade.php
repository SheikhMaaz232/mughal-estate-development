<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ur' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>@lang('menu.monthly-receiving-report')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 14px;
        }

        h2,
        h3 {
            text-align: center;
        }

        h2 {
            font-size: 22px;
        }

        h3 {
            font-size: 18px;
        }

        .report-project {
            text-align: center;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 24px;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .detail-table {
            font-size: 12px;
        }

        .project-total-table,
        .summary-table {
            font-size: 13px;
        }

        .detail-table .date-cell,
        .detail-table .plot-cell,
        .detail-table .amount-cell {
            white-space: nowrap;
        }

        thead,
        .project-header {
            background: #34495e;
            color: #fff;
        }

        .project-header,
        .month-header {
            padding: 10px;
            margin-top: 20px;
            font-weight: bold;
        }

        .month-header,
        .total-row {
            background: #ecf0f1;
            font-weight: bold;
        }

        .print-controls {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .print-controls button {
            padding: 8px 14px;
            font: inherit;
            cursor: pointer;
        }

        @media print {
            @page {
                size: landscape;
                margin: 10mm;
            }

            .print-controls {
                display: none;
            }

            body[data-print-mode="summary"] .details-section,
            body[data-print-mode="details"] .summary-section {
                display: none;
            }

            .project-header,
            thead {
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="print-controls">
        <button type="button" onclick="printReport('summary')">@lang('messages.print_summary')</button>
        <button type="button" onclick="printReport('details')">@lang('messages.print_report')</button>
    </div>
    <h2>@lang('menu.monthly-receiving-report')</h2>
    @php
        $formatReportDate = fn($date) => $date
            ? \Carbon\Carbon::parse($date)->locale(app()->getLocale())->translatedFormat('d F Y')
            : '—';
    @endphp
    <p style="text-align:center">
        {{ $formatReportDate($filters['from_date'] ?? null) }} — {{ $formatReportDate($filters['to_date'] ?? null) }}
        | @lang($filters['fee_mode'] === 'with_fees' ? 'messages.with_fees' : 'messages.without_fees')
    </p>
    <p class="report-project">@lang('messages.project'): {{ $projectLabel }}</p>

    <div class="details-section">
    @forelse ($projectsReport as $projectReport)
        @php
            $projectName = app()->getLocale() === 'ur'
                ? ($projectReport['project']?->name_ur ?? '-')
                : ($projectReport['project']?->name_en ?? '-');
        @endphp

        <div class="project-header">{{ $projectName }}</div>

        @foreach ($projectReport['months'] as $month => $monthReport)
            <div class="month-header">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->locale(app()->getLocale())->translatedFormat('F Y') }}</div>
            <table class="detail-table">
                @php
                    $purposeColumnWidth = 48 / max(1, $purposeTypes->count());
                @endphp
                <colgroup>
                    @if ($filters['fee_mode'] === 'without_fees')
                        <col style="width:13%">
                        <col style="width:42%">
                        <col style="width:25%">
                        <col style="width:20%">
                    @else
                        <col style="width:10%">
                        <col style="width:21%">
                        <col style="width:9%">
                        @foreach ($purposeTypes as $purpose)
                            <col style="width:{{ $purposeColumnWidth }}%">
                        @endforeach
                        <col style="width:12%">
                    @endif
                </colgroup>
                <thead>
                    <tr>
                        <th>@lang('messages.date')</th>
                        <th>@lang('messages.party')</th>
                        <th>@lang('messages.plot')</th>
                        @foreach ($purposeTypes as $purpose)
                            <th>{{ $purposeLabels[$purpose] }}</th>
                        @endforeach
                        <th>{{ $filters['fee_mode'] === 'without_fees' ? __('messages.received_amount') : __('messages.total_received_amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($monthReport['rows'] as $row)
                        <tr>
                            <td class="date-cell">{{ $row['date']->locale(app()->getLocale())->translatedFormat('d F Y') }}</td>
                            <td>
                                {{ app()->getLocale() === 'ur'
                                    ? ($row['party']?->name_ur ?? '-')
                                    : ($row['party']?->name_en ?? '-') }}
                            </td>
                            <td class="plot-cell">{{ $row['plot_no'] }}</td>
                            @foreach ($purposeTypes as $purpose)
                                <td class="amount-cell">{{ number_format((float) ($row['purpose_amounts'][$purpose] ?? 0), 2) }}</td>
                            @endforeach
                            <td class="amount-cell">{{ number_format((float) $row['total'], 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="3">@lang('messages.monthly_total')</td>
                        @foreach ($purposeTypes as $purpose)
                            <td class="amount-cell">{{ number_format((float) ($monthReport['purpose_totals'][$purpose] ?? 0), 2) }}</td>
                        @endforeach
                        <td class="amount-cell">{{ number_format((float) $monthReport['total'], 2) }}</td>
                    </tr>
                </tbody>
            </table>
        @endforeach

        <table class="project-total-table">
            <colgroup>
                <col style="width:80%">
                <col style="width:20%">
            </colgroup>
            <thead>
                <tr>
                    <th colspan="2">@lang('messages.project_total') — {{ $projectName }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purposeTypes as $purpose)
                    <tr>
                        <td>{{ $purposeLabels[$purpose] }}</td>
                        <td>{{ number_format((float) ($projectReport['purpose_totals'][$purpose] ?? 0), 2) }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td>{{ $filters['fee_mode'] === 'without_fees' ? __('messages.received_amount') : __('messages.total_received_amount') }}</td>
                    <td>{{ number_format((float) $projectReport['total'], 2) }}</td>
                </tr>
            </tbody>
        </table>
    @empty
        <p style="text-align:center">@lang('messages.no_receiving_records_found')</p>
    @endforelse
    </div>

    <section class="summary-section">
    <h3>@lang('messages.monthly_receiving_summary')</h3>
    <table class="summary-table">
        <colgroup>
            <col style="width:53%">
            <col style="width:25%">
            <col style="width:22%">
        </colgroup>
        <thead>
            <tr>
                <th>@lang('messages.project')</th>
                <th>@lang('messages.month')</th>
                <th>{{ $filters['fee_mode'] === 'without_fees' ? __('messages.received_amount') : __('messages.total_received_amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projectsReport as $projectReport)
                @php
                    $projectName = app()->getLocale() === 'ur'
                        ? ($projectReport['project']?->name_ur ?? '-')
                        : ($projectReport['project']?->name_en ?? '-');
                @endphp
                @foreach ($projectReport['months'] as $month => $monthReport)
                    <tr>
                        <td>{{ $projectName }}</td>
                        <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->locale(app()->getLocale())->translatedFormat('F Y') }}</td>
                        <td>{{ number_format((float) $monthReport['total'], 2) }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="2">@lang('messages.project_total') — {{ $projectName }}</td>
                    <td>{{ number_format((float) $projectReport['total'], 2) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">@lang('messages.grand_total')</td>
                <td>{{ number_format((float) $grandTotal, 2) }}</td>
            </tr>
        </tbody>
    </table>
    </section>
    <script>
        function printReport(mode) {
            document.body.setAttribute('data-print-mode', mode);
            window.addEventListener('afterprint', function clearPrintMode() {
                document.body.removeAttribute('data-print-mode');
            }, { once: true });
            window.print();
        }
    </script>
</body>

</html>
