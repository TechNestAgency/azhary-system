@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-chart-bar me-2"></i>Lessons Report</h2>
    <a href="{{ route('lessons.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Lessons
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Report Filters</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('lessons.report') }}" class="row g-3">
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
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="student_id" class="form-label">Student</label>
                <select name="student_id" id="student_id" class="form-select">
                    <option value="">All Students</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="teacher_id" class="form-label">Teacher</label>
                <select name="teacher_id" id="teacher_id" class="form-select">
                    <option value="">All Teachers</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Generate Report
                    </button>
                    <a href="{{ route('lessons.report') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Statistics -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="stats-card">
            <h3>{{ $totalLessons }}</h3>
            <p>Total Lessons</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-card">
            <h3>{{ $completedLessons }}</h3>
            <p>Completed</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-card">
            <h3>{{ $scheduledLessons }}</h3>
            <p>Scheduled</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-card">
            <h3>{{ $cancelledLessons }}</h3>
            <p>Cancelled</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-card">
            <h3>${{ number_format($totalAmount, 2) }}</h3>
            <p>Total Revenue</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-card">
            <h3>{{ number_format($totalHours, 1) }}</h3>
            <p>Total Hours</p>
        </div>
    </div>
</div>

<!-- Lessons by Month/Year -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Lessons by Month/Year</h5>
    </div>
    <div class="card-body">
        @if($groupedLessons->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Period</th>
                            <th>Total Lessons</th>
                            <th>Completed</th>
                            <th>Scheduled</th>
                            <th>Cancelled</th>
                            <th>Total Revenue</th>
                            <th>Total Hours</th>
                            <th>Average Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groupedLessons->sortKeys() as $period => $lessons)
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
                                <td>{{ $lessons->count() }}</td>
                                <td>{{ $lessons->where('status', 'completed')->count() }}</td>
                                <td>{{ $lessons->where('status', 'scheduled')->count() }}</td>
                                <td>{{ $lessons->where('status', 'cancelled')->count() }}</td>
                                <td>${{ number_format($lessons->sum('total_amount'), 2) }}</td>
                                <td>{{ number_format($lessons->sum('duration_minutes') / 60, 1) }}</td>
                                <td>${{ number_format($lessons->avg('total_amount'), 2) }}</td>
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

<!-- Lessons by Status -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Lessons by Status</h5>
    </div>
    <div class="card-body">
        @if($statusGrouped->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Status</th>
                            <th>Count</th>
                            <th>Percentage</th>
                            <th>Total Revenue</th>
                            <th>Total Hours</th>
                            <th>Average Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statusGrouped as $status => $lessons)
                            <tr>
                                <td>
                                    <span class="badge bg-{{ $status == 'completed' ? 'success' : ($status == 'scheduled' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td>{{ $lessons->count() }}</td>
                                <td>{{ number_format(($lessons->count() / $totalLessons) * 100, 1) }}%</td>
                                <td>${{ number_format($lessons->sum('total_amount'), 2) }}</td>
                                <td>{{ number_format($lessons->sum('duration_minutes') / 60, 1) }}</td>
                                <td>${{ number_format($lessons->avg('total_amount'), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                <p class="text-muted">No status data available.</p>
            </div>
        @endif
    </div>
</div>

<!-- Lessons by Teacher -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Lessons by Teacher</h5>
    </div>
    <div class="card-body">
        @if($teacherGrouped->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Teacher</th>
                            <th>Total Lessons</th>
                            <th>Completed</th>
                            <th>Total Revenue</th>
                            <th>Total Hours</th>
                            <th>Average Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teacherGrouped as $teacherId => $lessons)
                            @php
                                $teacher = $teachers->firstWhere('id', $teacherId);
                            @endphp
                            @if($teacher)
                                <tr>
                                    <td>
                                        <strong>{{ $teacher->name }}</strong><br>
                                        <small class="text-muted">{{ $teacher->specialization ?? 'N/A' }}</small>
                                    </td>
                                    <td>{{ $lessons->count() }}</td>
                                    <td>{{ $lessons->where('status', 'completed')->count() }}</td>
                                    <td>${{ number_format($lessons->sum('total_amount'), 2) }}</td>
                                    <td>{{ number_format($lessons->sum('duration_minutes') / 60, 1) }}</td>
                                    <td>${{ number_format($lessons->avg('total_amount'), 2) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">No teacher data available.</p>
            </div>
        @endif
    </div>
</div>

<!-- Lessons by Student -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Lessons by Student</h5>
    </div>
    <div class="card-body">
        @if($studentGrouped->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Student</th>
                            <th>Total Lessons</th>
                            <th>Completed</th>
                            <th>Total Spent</th>
                            <th>Total Hours</th>
                            <th>Average Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentGrouped as $studentId => $lessons)
                            @php
                                $student = $students->firstWhere('id', $studentId);
                            @endphp
                            @if($student)
                                <tr>
                                    <td>
                                        <strong>{{ $student->name }}</strong><br>
                                        <small class="text-muted">{{ $student->email }}</small>
                                    </td>
                                    <td>{{ $lessons->count() }}</td>
                                    <td>{{ $lessons->where('status', 'completed')->count() }}</td>
                                    <td>${{ number_format($lessons->sum('total_amount'), 2) }}</td>
                                    <td>{{ number_format($lessons->sum('duration_minutes') / 60, 1) }}</td>
                                    <td>${{ number_format($lessons->avg('total_amount'), 2) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                <p class="text-muted">No student data available.</p>
            </div>
        @endif
    </div>
</div>

<!-- Detailed Lessons List -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Detailed Lessons List</h5>
    </div>
    <div class="card-body p-0">
        @if($lessons->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Date & Time</th>
                            <th>Student</th>
                            <th>Teacher</th>
                            <th>Subject</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lessons as $lesson)
                            <tr>
                                <td>
                                    <strong>{{ $lesson->lesson_date->format('M d, Y') }}</strong><br>
                                    <small class="text-muted">{{ $lesson->lesson_date->format('H:i') }}</small>
                                </td>
                                <td>{{ $lesson->student->name }}</td>
                                <td>{{ $lesson->teacher->name }}</td>
                                <td>{{ $lesson->subject }}</td>
                                <td>{{ $lesson->duration_minutes }} min</td>
                                <td>${{ number_format($lesson->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $lesson->status == 'completed' ? 'success' : ($lesson->status == 'scheduled' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($lesson->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">No lessons found for the selected filters.</p>
            </div>
        @endif
    </div>
</div>
@endsection 