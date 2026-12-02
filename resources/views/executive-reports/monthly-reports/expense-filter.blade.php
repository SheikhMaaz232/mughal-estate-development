@extends('layouts.backend')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('menu.monthly-expense-report')</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('executive-reports.monthly-reports.expenses.report') }}" method="GET" target="_blank">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="project_id">@lang('messages.projects')</label>
                            <select name="project_id[]" id="project_id" multiple class="form-control select2 custom-select2">
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ collect(request('project_id', []))->contains((string) $project->id) ? 'selected' : '' }}>
                                        {{ app()->getLocale() === 'ur' ? $project->name_ur : $project->name_en }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="from_date">@lang('messages.date-from')</label>
                            <input type="date" name="from_date" id="from_date" class="form-control"
                                value="{{ request('from_date') }}">
                        </div>

                        <div class="col-md-3">
                            <label for="to_date">@lang('messages.date-to')</label>
                            <input type="date" name="to_date" id="to_date" class="form-control"
                                value="{{ request('to_date') }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">@lang('messages.generate_report')</button>
                        <a href="{{ route('executive-reports.monthly-reports.expenses.filter') }}"
                            class="btn btn-secondary">@lang('messages.reset')</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
