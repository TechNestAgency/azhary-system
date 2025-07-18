@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-book-open me-2"></i>Lessons Management</h2>
    <a href="{{ route('lessons.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Schedule New Lesson
    </a>
</div>

<!-- Statistics Cards -->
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

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('lessons.index') }}" class="row g-3">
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
                        <i class="fas fa-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('lessons.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Lessons Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Lessons List</h5>
        <a href="{{ route('lessons.report') }}" class="btn btn-info">
            <i class="fas fa-chart-bar me-2"></i>View Report
        </a>
    </div>
    <div class="card-body p-0">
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lessons as $lesson)
                        <tr>
                            <td>
                                <strong>{{ $lesson->lesson_date->format('M d, Y') }}</strong><br>
                                <small class="text-muted">{{ $lesson->lesson_date->format('H:i') }}</small>
                            </td>
                            <td>
                                <strong>{{ $lesson->student->name }}</strong><br>
                                <small class="text-muted">{{ $lesson->student->email }}</small>
                            </td>
                            <td>
                                <strong>{{ $lesson->teacher->name }}</strong><br>
                                <small class="text-muted">{{ $lesson->teacher->specialization ?? 'N/A' }}</small>
                            </td>
                            <td>
                                {{ $lesson->subject }}
                                @if($lesson->description)
                                    <i class="fas fa-info-circle text-info ms-1" title="{{ $lesson->description }}"></i>
                                @endif
                            </td>
                            <td>{{ $lesson->duration_minutes }} min</td>
                            <td>${{ number_format($lesson->total_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $lesson->status == 'completed' ? 'success' : ($lesson->status == 'scheduled' ? 'primary' : 'secondary') }}">
                                    {{ ucfirst($lesson->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('lessons.show', $lesson->id) }}" class="btn btn-sm btn-info btn-action" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('lessons.edit', $lesson->id) }}" class="btn btn-sm btn-warning btn-action" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('lessons.destroy', $lesson->id) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this lesson?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-action" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No lessons found.</p>
                                <a href="{{ route('lessons.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Schedule First Lesson
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection 