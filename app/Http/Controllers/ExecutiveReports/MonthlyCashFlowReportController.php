<?php

namespace App\Http\Controllers\ExecutiveReports;

use App\Http\Controllers\Controller;
use App\Models\AccountLedger;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MonthlyCashFlowReportController extends Controller
{
    private const CASH_AND_BANK_SUB_SUB_HEAD_IDS = [18, 19];

    public function filter()
    {
        return view('executive-reports.monthly-reports.cash-flow-filter', [
            'projects' => Project::orderBy('name_en')->get(),
        ]);
    }

    public function report(Request $request)
    {
        $validated = $request->validate([
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'project_id' => ['nullable', 'array'],
            'project_id.*' => ['integer', 'exists:projects,id'],
        ]);

        $fromDate = Carbon::parse($validated['from_date'])->startOfDay();
        $toDate = Carbon::parse($validated['to_date'])->endOfDay();
        $projectIds = $validated['project_id'] ?? [];

        $openingBalances = AccountLedger::query()
            ->whereDate('date', '<', $fromDate->toDateString())
            ->whereHas('detailAccount', fn($query) => $query->whereIn(
                'sub_sub_head_id',
                self::CASH_AND_BANK_SUB_SUB_HEAD_IDS
            ))
            ->when($projectIds, fn($query) => $query->whereIn('project_id', $projectIds))
            ->selectRaw('project_id, SUM(debit - credit) as opening_balance')
            ->groupBy('project_id')
            ->pluck('opening_balance', 'project_id');

        $entries = AccountLedger::with(['project', 'detailAccount'])
            ->whereDate('date', '>=', $fromDate->toDateString())
            ->whereDate('date', '<=', $toDate->toDateString())
            ->whereHas('detailAccount', fn($query) => $query->whereIn(
                'sub_sub_head_id',
                self::CASH_AND_BANK_SUB_SUB_HEAD_IDS
            ))
            ->when($projectIds, fn($query) => $query->whereIn('project_id', $projectIds))
            ->orderBy('project_id')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $isUrdu = app()->getLocale() === 'ur';
        $projectWiseData = $entries
            ->groupBy('project_id')
            ->map(function ($projectEntries, $projectId) use ($openingBalances, $isUrdu) {
                $project = $projectEntries->first()->project;
                $openingBalance = (float) $openingBalances->get($projectId, 0);

                $months = $projectEntries
                    ->groupBy(fn($entry) => Carbon::parse($entry->date)->format('Y-m'))
                    ->sortKeys()
                    ->map(function ($monthEntries, $month) use (&$openingBalance, $isUrdu) {
                        $receipts = (float) $monthEntries->sum('debit');
                        $payments = (float) $monthEntries->sum('credit');
                        $monthOpening = $openingBalance;
                        $monthClosing = $monthOpening + $receipts - $payments;
                        $openingBalance = $monthClosing;

                        return (object) [
                            'label' => Carbon::createFromFormat('Y-m', $month)
                                ->locale($isUrdu ? 'ur' : 'en')
                                ->translatedFormat('F Y'),
                            'entries' => $monthEntries,
                            'opening_balance' => $monthOpening,
                            'receipts' => $receipts,
                            'payments' => $payments,
                            'net_movement' => $receipts - $payments,
                            'closing_balance' => $monthClosing,
                        ];
                    });

                return (object) [
                    'project_id' => $projectId,
                    'project_name' => $isUrdu
                        ? ($project?->name_ur ?: $project?->name_en)
                        : ($project?->name_en ?: $project?->name_ur),
                    'opening_balance' => $months->first()->opening_balance,
                    'receipts' => $months->sum('receipts'),
                    'payments' => $months->sum('payments'),
                    'net_movement' => $months->sum('net_movement'),
                    'closing_balance' => $months->last()->closing_balance,
                    'months' => $months,
                ];
            })
            ->values();

        return view('executive-reports.monthly-reports.cash-flow-report', [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'projectWiseData' => $projectWiseData,
            'totals' => [
                'opening_balance' => $projectWiseData->sum('opening_balance'),
                'receipts' => $projectWiseData->sum('receipts'),
                'payments' => $projectWiseData->sum('payments'),
                'net_movement' => $projectWiseData->sum('net_movement'),
                'closing_balance' => $projectWiseData->sum('closing_balance'),
            ],
            'isUrdu' => $isUrdu,
        ]);
    }
}
