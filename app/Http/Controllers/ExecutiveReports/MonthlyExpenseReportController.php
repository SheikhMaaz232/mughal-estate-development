<?php

namespace App\Http\Controllers\ExecutiveReports;

use App\Http\Controllers\Controller;
use App\Models\AccountLedger;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MonthlyExpenseReportController extends Controller
{
    public function filter(): View
    {
        $projects = Project::select('id', 'name_en', 'name_ur')->orderBy('name_en')->get();

        return view('executive-reports.monthly-reports.expense-filter', compact('projects'));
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

        $entries = AccountLedger::with(['project', 'detailAccount'])
            ->whereHas('detailAccount', fn ($query) => $query->where('main_head_id', 4))
            ->when($filters['from_date'] ?? null, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['to_date'] ?? null, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->when($filters['project_id'] ?? [], fn ($query, $ids) => $query->whereIn('project_id', $ids))
            ->orderBy('project_id')
            ->orderBy('date')
            ->orderBy('id')
            ->get()
            ->each(fn (AccountLedger $entry) => $entry->setAttribute(
                'expense_amount',
                (float) $entry->debit - (float) $entry->credit
            ))
            ->filter(fn (AccountLedger $entry) => $entry->expense_amount != 0)
            ->values();

        $projectsReport = $entries->groupBy('project_id')->map(function (Collection $projectEntries) {
            $months = $projectEntries->groupBy(fn (AccountLedger $entry) => $entry->date->format('Y-m'))
                ->map(fn (Collection $monthEntries) => [
                    'entries' => $monthEntries,
                    'total' => $monthEntries->sum('expense_amount'),
                ]);

            return [
                'project' => $projectEntries->first()->project,
                'months' => $months,
                'total' => $projectEntries->sum('expense_amount'),
            ];
        });

        return view('executive-reports.monthly-reports.expense-report', [
            'filters' => $filters,
            'projectsReport' => $projectsReport,
            'grandTotal' => $entries->sum('expense_amount'),
            'projectLabel' => $projectLabel,
        ]);
    }
}
