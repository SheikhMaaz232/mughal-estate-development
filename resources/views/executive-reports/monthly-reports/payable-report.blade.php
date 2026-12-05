<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ur' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>@lang('menu.monthly-payable-report')</title>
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

        .project-header,
        .month-header,
        .total-row {
            font-weight: bold;
        }

        .project-header {
            background: #34495e;
            color: #fff;
            padding: 10px;
            margin-top: 20px;
            text-align: center;
        }

        .month-header,
        .total-row {
            background: #ecf0f1;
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
        }
    </style>
</head>

<body>
    <div class="print-controls">
        <button type="button" onclick="window.print()">@lang('messages.print_report')</button>
    </div>
    <h2>@lang('menu.monthly-payable-report')</h2>
    <p style="text-align:center">
        {{ ($filters['from_date'] ?? null) ? \Carbon\Carbon::parse($filters['from_date'])->locale(app()->getLocale())->translatedFormat('d F Y') : '—' }}
        —
        {{ ($filters['to_date'] ?? null) ? \Carbon\Carbon::parse($filters['to_date'])->locale(app()->getLocale())->translatedFormat('d F Y') : '—' }}
    </p>
    <p style="text-align:center;font-weight:bold">@lang('messages.project'): {{ $projectLabel }}</p>

    <div class="details-section">
        @forelse ($projectsReport as $projectReport)
            @php
                $projectName = app()->getLocale() === 'ur'
                    ? ($projectReport['project']?->name_ur ?? '-')
                    : ($projectReport['project']?->name_en ?? '-');
            @endphp

            <div class="project-header">{{ $projectName }}</div>

            @foreach ($projectReport['months'] as $month => $monthReport)
                <div class="month-header" style="text-align:center;padding:10px">
                    {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->locale(app()->getLocale())->translatedFormat('F Y') }}
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>@lang('messages.date')</th>
                            <th>@lang('messages.voucher_number')</th>
                            <th>@lang('messages.payable_account')</th>
                            <th>@lang('messages.party')</th>
                            <th>@lang('messages.narration')</th>
                            <th>@lang('messages.payment_amount')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($monthReport['entries'] as $entry)
                            <tr>
                                <td>{{ $entry->date->locale(app()->getLocale())->translatedFormat('d F Y') }}</td>
                                <td>{{ $entry->document_number }}</td>
                                <td>
                                    {{ app()->getLocale() === 'ur'
                                        ? ($entry->detailAccount?->name_ur ?: $entry->detailAccount?->name_en ?: '-')
                                        : ($entry->detailAccount?->name_en ?? '-') }}
                                </td>
                                <td>
                                    {{ app()->getLocale() === 'ur'
                                        ? ($entry->detailAccount?->party?->name_ur ?: $entry->detailAccount?->party?->name_en ?: '-')
                                        : ($entry->detailAccount?->party?->name_en ?? '-') }}
                                </td>
                                <td>
                                    {{ app()->getLocale() === 'ur'
                                        ? ($entry->description_ur ?: $entry->description_en ?: '-')
                                        : ($entry->description_en ?? '-') }}
                                </td>
                                <td>{{ number_format((float) $entry->payment_amount, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="5">@lang('messages.monthly_total')</td>
                            <td>{{ number_format((float) $monthReport['total'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            @endforeach

            <table>
                <tbody>
                    <tr class="total-row">
                        <td>@lang('messages.project_total') — {{ $projectName }}</td>
                        <td>{{ number_format((float) $projectReport['total'], 2) }}</td>
                    </tr>
                </tbody>
            </table>
        @empty
            <p style="text-align:center">@lang('messages.no_payable_payment_records_found')</p>
        @endforelse
    </div>

    <section>
        <h3>@lang('messages.monthly_payments_summary')</h3>
        <table>
            <thead>
                <tr>
                    <th>@lang('messages.project')</th>
                    <th>@lang('messages.month')</th>
                    <th>@lang('messages.payment_amount')</th>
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
</body>

</html>
