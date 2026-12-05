<?php

namespace App\Http\Controllers\ExecutiveReports;

use App\Http\Controllers\Controller;
use App\Models\AccountLedger;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MonthlyPayableReportController extends Controller
{
    public function filter(): View
    {
        $projects = Project::select('id', 'name_en', 'name_ur')->orderBy('name_en')->get();

        return view('executive-reports.monthly-reports.payable-filter', compact('projects'));
    }

    public function report(Request $request): View
    {
        $filters = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'project_id' => ['nullable', 'array'],
            'project_id.*' => ['integer', 'exists:projects,id'],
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

        $payments = AccountLedger::with(['project', 'detailAccount.party'])
            ->where(function ($query) {
                $query->where('document_number', 'like', 'CPV-%')
                    ->orWhere('document_number', 'like', 'BPV-%')
                    ->orWhere('document_number', 'like', 'JV-%');
            })
            ->whereColumn('debit', '>', 'credit')
            ->whereHas('detailAccount', fn ($query) => $query->where('main_head_id', 2))
            ->when($filters['from_date'] ?? null, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['to_date'] ?? null, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->when($filters['project_id'] ?? [], fn ($query, $ids) => $query->whereIn('project_id', $ids))
            ->orderBy('project_id')
            ->orderBy('date')
            ->orderBy('id')
            ->get()
            ->each(fn (AccountLedger $payment) => $payment->setAttribute(
                'payment_amount',
                (float) $payment->debit - (float) $payment->credit
            ));

        $projectsReport = $payments->groupBy('project_id')->map(function (Collection $projectPayments) {
            $months = $projectPayments
                ->groupBy(fn (AccountLedger $payment) => $payment->date->format('Y-m'))
                ->map(fn (Collection $monthPayments) => [
                    'entries' => $monthPayments,
                    'total' => $monthPayments->sum('payment_amount'),
                ]);

            return [
                'project' => $projectPayments->first()->project,
                'months' => $months,
                'total' => $projectPayments->sum('payment_amount'),
            ];
        });

        return view('executive-reports.monthly-reports.payable-report', [
            'filters' => $filters,
            'projectsReport' => $projectsReport,
            'grandTotal' => $payments->sum('payment_amount'),
            'projectLabel' => $projectLabel,
        ]);
    }
}
