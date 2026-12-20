@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <h2 class="fs-base lh-base fw-medium text-muted mb-0">@lang('messages.monthly_cash_flow_report')</h2>
        </div>
    </div>

    <div class="content">
        <form action="{{ route('executive-reports.monthly-reports.cash-flow.report') }}" method="get" target="_blank">
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <label for="from_date">@lang('messages.from_date')</label>
                    <input id="from_date" name="from_date" class="form-control" type="date"
                        value="{{ request('from_date', now()->startOfMonth()->format('Y-m-d')) }}" required>
                    @error('from_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-lg-4 mb-3">
                    <label for="to_date">@lang('messages.to_date')</label>
                    <input id="to_date" name="to_date" class="form-control" type="date"
                        value="{{ request('to_date', now()->endOfMonth()->format('Y-m-d')) }}" required>
                    @error('to_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-lg-4 mb-3">
                    <label for="project_id">@lang('messages.project')</label>
                    <select id="project_id" name="project_id[]" class="form-control form-select select2" multiple>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ collect(request('project_id'))->contains($project->id) ? 'selected' : '' }}>
                                {{ App::getLocale() === 'ur' ? ($project->name_ur ?: $project->name_en) : ($project->name_en ?: $project->name_ur) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">@lang('messages.search')</button>
        </form>
    </div>
@endsection
