@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user me-2"></i>Student Details</h2>
    <div>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Students
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> {{ $student->name }}</p>
                        <p><strong>Email:</strong> {{ $student->email }}</p>
                        <p><strong>Phone:</strong> {{ $student->phone_number ?? 'N/A' }}</p>
                        <p><strong>Student Number:</strong> {{ $student->student_number ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $student->status == 'Active' ? 'success' : 'secondary' }}">
                                {{ $student->status }}
                            </span>
                        </p>
                        <p><strong>Package:</strong> {{ $student->package }}</p>
                        <p><strong>Start Date:</strong> {{ $student->start_date ? $student->start_date->format('F d, Y') : 'N/A' }}</p>
                        <p><strong>Teacher:</strong> {{ $student->teacher ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Teacher Hourly Rate:</strong> ${{ number_format($student->teacher_hourly_rate ?? 0, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Student Hourly Rate:</strong> ${{ number_format($student->student_hourly_rate ?? 0, 2) }}</p>
                    </div>
                </div>
                @if($student->remarks)
                    <div class="row">
                        <div class="col-12">
                            <p><strong>Remarks:</strong></p>
                            <p class="text-muted">{{ $student->remarks }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistics</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h3>{{ $student->lessons->count() }}</h3>
                    <p class="text-muted">Total Lessons</p>
                </div>
                <div class="text-center mb-3">
                    <h3>{{ $student->lessons->where('status', 'completed')->count() }}</h3>
                    <p class="text-muted">Completed Lessons</p>
                </div>
                <div class="text-center">
                    <h3>${{ number_format($student->lessons->sum('total_amount'), 2) }}</h3>
                    <p class="text-muted">Total Spent</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lessons Section -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-book-open me-2"></i>Recent Lessons</h5>
    </div>
    <div class="card-body p-0">
        @if($student->lessons->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Teacher</th>
                            <th>Subject</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->lessons->take(10) as $lesson)
                            <tr>
                                <td>{{ $lesson->lesson_date->format('M d, Y H:i') }}</td>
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
            @if($student->lessons->count() > 10)
                <div class="card-footer text-center">
                    <a href="{{ route('lessons.index', ['student_id' => $student->id]) }}" class="btn btn-primary">
                        View All Lessons
                    </a>
                </div>
            @endif
        @else
            <div class="text-center py-4">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">No lessons found for this student.</p>
                <a href="{{ route('lessons.create', ['student_id' => $student->id]) }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Schedule Lesson
                </a>
            </div>
        @endif
    </div>
</div>
@endsection 