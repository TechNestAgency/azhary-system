@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-chart-bar me-2"></i>Teachers Report</h2>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Teachers
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Report Filters</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('teachers.report') }}" class="row g-3">
            <div class="col-md-2">
                <label for="year" class="form-label">Year</label>
                <select name="year" id="year" class="form-select">
                    <option value="">All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="month" class="form-label">Month</label>
                <select name="month" id="month" class="form-select">
                    <option value="">All Months</option>
                    @foreach($months as $key => $month)
                        <option value="{{ $key }}" {{ request('month') == $key ? 'selected' : '' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Generate Report
                    </button>
                    <a href="{{ route('teachers.report') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <h3>{{ $totalTeachers }}</h3>
            <p>Total Teachers</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <h3>{{ $activeTeachers }}</h3>
            <p>Active Teachers</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <h3>${{ number_format($totalHourlyRate, 2) }}</h3>
            <p>Total Hourly Rate</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <h3>${{ number_format($averageHourlyRate, 2) }}</h3>
            <p>Average Hourly Rate</p>
        </div>
    </div>
</div>

<!-- Teachers by Month/Year -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Teachers by Month/Year</h5>
    </div>
    <div class="card-body">
        @if($groupedTeachers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Period</th>
                            <th>Teachers Count</th>
                            <th>Active Teachers</th>
                            <th>Total Hourly Rate</th>
                            <th>Average Hourly Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groupedTeachers->sortKeys() as $period => $teachers)
                            <tr>
                                <td>
                                    @if($period == 'No Date')
                                        <span class="text-muted">No Date</span>
                                    @else
                                        @php
                                            $date = \Carbon\Carbon::createFromFormat('Y-m', $period);
                                        @endphp
                                        <strong>{{ $date->format('F Y') }}</strong>
                                    @endif
                                </td>
                                <td>{{ $teachers->count() }}</td>
                                <td>{{ $teachers->where('status', 'active')->count() }}</td>
                                <td>${{ number_format($teachers->sum('hourly_rate'), 2) }}</td>
                                <td>${{ number_format($teachers->avg('hourly_rate'), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                <p class="text-muted">No data available for the selected filters.</p>
            </div>
        @endif
    </div>
</div>

<!-- Teachers List -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Teachers Details</h5>
    </div>
    <div class="card-body p-0">
        @if($teachers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Specialization</th>
                            <th>Hourly Rate</th>
                            <th>Status</th>
                            <th>Join Date</th>
                            <th>Total Lessons</th>
                            <th>Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                            <tr>
                                <td>
                                    <strong>{{ $teacher->name }}</strong>
                                    @if($teacher->remarks)
                                        <i class="fas fa-info-circle text-info ms-1" title="{{ $teacher->remarks }}"></i>
                                    @endif
                                </td>
                                <td>{{ $teacher->email }}</td>
                                <td>{{ $teacher->specialization ?? 'N/A' }}</td>
                                <td>${{ number_format($teacher->hourly_rate, 2) ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $teacher->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($teacher->status) }}
                                    </span>
                                </td>
                                <td>{{ $teacher->join_date ? $teacher->join_date->format('M d, Y') : 'N/A' }}</td>
                                <td>{{ $teacher->lessons->count() }}</td>
                                <td>${{ number_format($teacher->lessons->sum('total_amount'), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">No teachers found for the selected filters.</p>
            </div>
        @endif
    </div>
</div>
@endsection 