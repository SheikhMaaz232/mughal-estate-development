<?php

namespace App\Http\Controllers\ExecutiveReports;

use App\Http\Controllers\Controller;
use App\Models\AccountLedger;
use App\Models\BookingApplication;
use App\Models\Party;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MonthlyReceivingReportController extends Controller
{
    public function filter(): View
    {
        $projects = Project::select('id', 'name_en', 'name_ur')->orderBy('name_en')->get();
        $parties = Party::select('id', 'name_en', 'name_ur')->orderBy('name_en')->get();

        return view('executive-reports.monthly-reports.receiving-filter', compact('projects', 'parties'));
    }

    public function report(Request $request): View
    {
        $filters = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'project_id' => ['nullable', 'array'],
            'project_id.*' => ['integer', 'exists:projects,id'],
            'party_id' => ['nullable', 'array'],
            'party_id.*' => ['integer', 'exists:parties,id'],
            'fee_mode' => ['required', 'in:with_fees,without_fees'],
        ]);

        $selectedProjects = Project::when(
            $filters['project_id'] ?? [],
            fn ($query, $ids) => $query->whereIn('id', $ids)
        )->orderBy('name_en')->get(['name_en', 'name_ur']);
        $projectLabel = $selectedProjects->isEmpty()
            ? __('messages.all_projects')
            : $selectedProjects->map(fn (Project $project) => app()->getLocale() === 'ur'
                ? ($project->name_ur ?: $project->name_en)
                : $project->name_en)->implode(', ');

        $receipts = AccountLedger::with(['project', 'party'])
            ->where('credit', '>', 0)
            ->whereNotNull('party_id')
            ->where(function ($query) {
                $query->where('document_number', 'like', 'BRV-%')
                    ->orWhere('document_number', 'like', 'CRV-%');
            })
            ->when($filters['from_date'] ?? null, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['to_date'] ?? null, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->when($filters['project_id'] ?? [], fn ($query, $ids) => $query->whereIn('project_id', $ids))
            ->when($filters['party_id'] ?? [], fn ($query, $ids) => $query->whereIn('party_id', $ids))
            ->when(
                $filters['fee_mode'] === 'without_fees',
                fn ($query) => $query->where('transaction_type', 'booking_payment')
            )
            ->orderBy('project_id')
            ->orderBy('date')
            ->orderBy('party_id')
            ->orderBy('detail_account_id')
            ->get();

        $bookingApplications = BookingApplication::with('product')
            ->whereIn('detail_account_id', $receipts->pluck('detail_account_id')->unique())
            ->get()
            ->keyBy(fn ($booking) => $this->bookingKey(
                $booking->project_id,
                $booking->party_id,
                $booking->detail_account_id
            ));

        $receipts->each(function (AccountLedger $receipt) use ($bookingApplications) {
            $booking = $bookingApplications->get($this->bookingKey(
                $receipt->project_id,
                $receipt->party_id,
                $receipt->detail_account_id
            ));

            $receipt->setAttribute('plot_no', $booking?->product?->unit_no ?? '-');
            $receipt->setAttribute('purpose_key', $receipt->transaction_type ?: 'other');
        });

        $purposeTypes = $receipts->pluck('purpose_key')->unique()->sort()->values();
        if ($filters['fee_mode'] === 'without_fees') {
            $purposeTypes = $purposeTypes->reject(fn (string $purpose) => $purpose === 'booking_payment')->values();
        }

        $purposeLabels = $purposeTypes->mapWithKeys(function (string $purpose) {
            $translationKey = $purpose === 'other' ? 'others' : $purpose;
            $translation = __('messages.'.$translationKey);

            return [
                $purpose => $translation === 'messages.'.$translationKey
                    ? Str::headline($purpose)
                    : $translation,
            ];
        });

        $projectsReport = $receipts->groupBy('project_id')->map(function (Collection $projectReceipts) use ($purposeTypes) {
            $months = $projectReceipts
                ->groupBy(fn (AccountLedger $receipt) => $receipt->date->format('Y-m'))
                ->map(function (Collection $monthReceipts) use ($purposeTypes) {
                    $rows = $monthReceipts
                        ->groupBy(fn (AccountLedger $receipt) => implode('|', [
                            $receipt->date->format('Y-m-d'),
                            $receipt->party_id,
                            $receipt->detail_account_id,
                        ]))
                        ->map(function (Collection $entries) {
                            $first = $entries->first();
                            $purposeAmounts = $entries
                                ->groupBy('purpose_key')
                                ->map(fn (Collection $purposeEntries) => $purposeEntries->sum('credit'));

                            return [
                                'date' => $first->date,
                                'party' => $first->party,
                                'plot_no' => $first->plot_no,
                                'purpose_amounts' => $purposeAmounts,
                                'total' => $entries->sum('credit'),
                            ];
                        })
                        ->sortBy(fn (array $row) => $row['date']->format('Y-m-d').'|'.($row['party']?->name_en ?? ''))
                        ->values();

                    $purposeTotals = $purposeTypes->mapWithKeys(fn (string $purpose) => [
                        $purpose => $monthReceipts
                            ->where('purpose_key', $purpose)
                            ->sum('credit'),
                    ]);

                    return [
                        'rows' => $rows,
                        'purpose_totals' => $purposeTotals,
                        'total' => $monthReceipts->sum('credit'),
                    ];
                });

            $projectPurposeTotals = $purposeTypes->mapWithKeys(fn (string $purpose) => [
                $purpose => $projectReceipts->where('purpose_key', $purpose)->sum('credit'),
            ]);

            return [
                'project' => $projectReceipts->first()->project,
                'months' => $months,
                'purpose_totals' => $projectPurposeTotals,
                'total' => $projectReceipts->sum('credit'),
            ];
        });

        return view('executive-reports.monthly-reports.receiving-report', [
            'filters' => $filters,
            'projectsReport' => $projectsReport,
            'purposeTypes' => $purposeTypes,
            'purposeLabels' => $purposeLabels,
            'grandTotal' => $receipts->sum('credit'),
            'projectLabel' => $projectLabel,
        ]);
    }

    private function bookingKey(int|string $projectId, int|string $partyId, int|string $detailAccountId): string
    {
        return "{$projectId}|{$partyId}|{$detailAccountId}";
    }
}
