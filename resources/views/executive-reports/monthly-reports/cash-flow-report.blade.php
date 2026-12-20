<!DOCTYPE html>
<html lang="{{ $isUrdu ? 'ur' : 'en' }}" dir="{{ $isUrdu ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <title>@lang('messages.monthly_cash_flow_report')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px;
            color: #17212b;
            background: #f4f6f8;
            font: 14px/1.5 "Segoe UI", Tahoma, sans-serif;
            direction: {{ $isUrdu ? 'rtl' : 'ltr' }};
            text-align: {{ $isUrdu ? 'right' : 'left' }};
        }
        .sheet { max-width: 1250px; margin: auto; padding: 36px; background: #fff; }
        .header { display: flex; justify-content: space-between; gap: 20px; border-bottom: 3px solid #17212b; margin-bottom: 20px; padding-bottom: 16px; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: 4px; font-size: 24px; }
        h2 { margin-bottom: 4px; font-size: 19px; }
        .muted { color: #66727d; }
        .period { text-align: {{ $isUrdu ? 'left' : 'right' }}; color: #66727d; }
        .note { margin-bottom: 18px; padding: 10px 12px; background: #f3f6f8; color: #4a5661; }
        .summary { margin-bottom: 24px; }
        .project { margin-top: 26px; page-break-inside: avoid; }
        .project-title { margin-bottom: 8px; padding: 9px 12px; color: #fff; background: #17212b; font-size: 17px; font-weight: 700; }
        .month-title { margin: 18px 0 6px; color: #1769aa; font-size: 15px; }
        table { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
        th, td { padding: 8px 9px; border: 1px solid #dce2e7; vertical-align: top; }
        th { background: #f2f5f7; color: #4a5661; }
        .amount { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
        [dir="rtl"] .amount { text-align: left; }
        .total td { font-weight: 700; background: #f7f9fa; }
        .print { margin-bottom: 16px; padding: 8px 14px; color: #fff; background: #1769aa; border: 0; cursor: pointer; }
        @media print {
            body { padding: 0; background: #fff; }
            .sheet { padding: 10px; }
            .print { display: none; }
        }
    </style>
</head>

<body>
    <main class="sheet">
        <button class="print" onclick="window.print()">@lang('messages.print_report')</button>
        <header class="header">
            <div>
                <h1>@lang('messages.company_name')</h1>
                <h2>@lang('messages.monthly_cash_flow_report')</h2>
            </div>
            <div class="period">
                <strong>@lang('messages.reporting_period')</strong><br>
                {{ $fromDate->format('d M Y') }} - {{ $toDate->format('d M Y') }}
            </div>
        </header>

        <p class="note">@lang('messages.cash_flow_note')</p>

        <section class="summary">
            <table>
                <thead>
                    <tr>
                        <th>@lang('messages.project')</th>
                        <th class="amount">@lang('messages.opening_balance')</th>
                        <th class="amount">@lang('messages.cash_in')</th>
                        <th class="amount">@lang('messages.cash_out')</th>
                        <th class="amount">@lang('messages.net_movement')</th>
                        <th class="amount">@lang('messages.closing_balance')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projectWiseData as $project)
                        <tr>
                            <td>{{ $project->project_name ?: __('messages.cash_flow_unassigned_project') }}</td>
                            <td class="amount">{{ number_format($project->opening_balance, 2) }}</td>
                            <td class="amount">{{ number_format($project->receipts, 2) }}</td>
                            <td class="amount">{{ number_format($project->payments, 2) }}</td>
                            <td class="amount">{{ number_format($project->net_movement, 2) }}</td>
                            <td class="amount">{{ number_format($project->closing_balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">@lang('messages.no_cash_flow_records')</td>
                        </tr>
                    @endforelse
                    @if ($projectWiseData->isNotEmpty())
                        <tr class="total">
                            <td>@lang('messages.overall_total')</td>
                            <td class="amount">{{ number_format($totals['opening_balance'], 2) }}</td>
                            <td class="amount">{{ number_format($totals['receipts'], 2) }}</td>
                            <td class="amount">{{ number_format($totals['payments'], 2) }}</td>
                            <td class="amount">{{ number_format($totals['net_movement'], 2) }}</td>
                            <td class="amount">{{ number_format($totals['closing_balance'], 2) }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </section>

        @foreach ($projectWiseData as $project)
            <section class="project">
                <div class="project-title">{{ $project->project_name ?: __('messages.cash_flow_unassigned_project') }}</div>
                <table>
                    <thead>
                        <tr>
                            <th>@lang('messages.month')</th>
                            <th class="amount">@lang('messages.opening_balance')</th>
                            <th class="amount">@lang('messages.cash_in')</th>
                            <th class="amount">@lang('messages.cash_out')</th>
                            <th class="amount">@lang('messages.net_movement')</th>
                            <th class="amount">@lang('messages.closing_balance')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project->months as $month)
                            <tr>
                                <td>{{ $month->label }}</td>
                                <td class="amount">{{ number_format($month->opening_balance, 2) }}</td>
                                <td class="amount">{{ number_format($month->receipts, 2) }}</td>
                                <td class="amount">{{ number_format($month->payments, 2) }}</td>
                                <td class="amount">{{ number_format($month->net_movement, 2) }}</td>
                                <td class="amount">{{ number_format($month->closing_balance, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @foreach ($project->months as $month)
                    <h3 class="month-title">{{ $month->label }}</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>@lang('messages.date')</th>
                                <th>@lang('messages.voucher_no')</th>
                                <th>@lang('messages.cash_bank_account')</th>
                                <th>@lang('messages.description')</th>
                                <th class="amount">@lang('messages.cash_in')</th>
                                <th class="amount">@lang('messages.cash_out')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($month->entries as $entry)
                                <tr>
                                    <td>{{ $entry->date?->format('d M Y') }}</td>
                                    <td>{{ $entry->document_number ?: '-' }}</td>
                                    <td>
                                        {{ $isUrdu
                                            ? ($entry->detailAccount?->name_ur ?: $entry->detailAccount?->name_en)
                                            : ($entry->detailAccount?->name_en ?: $entry->detailAccount?->name_ur) }}
                                    </td>
                                    <td>{{ $isUrdu ? ($entry->description_ur ?: $entry->description_en) : ($entry->description_en ?: $entry->description_ur) }}</td>
                                    <td class="amount">{{ number_format((float) $entry->debit, 2) }}</td>
                                    <td class="amount">{{ number_format((float) $entry->credit, 2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="total">
                                <td colspan="4">@lang('messages.monthly_total')</td>
                                <td class="amount">{{ number_format($month->receipts, 2) }}</td>
                                <td class="amount">{{ number_format($month->payments, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                @endforeach
            </section>
        @endforeach
    </main>
</body>

</html>
