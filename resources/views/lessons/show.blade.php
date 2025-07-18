@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-book-open me-2"></i>Lesson Details</h2>
    <div>
        <a href="{{ route('lessons.edit', $lesson->id) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <a href="{{ route('lessons.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Lessons
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Lesson Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Subject:</strong> {{ $lesson->subject }}</p>
                        <p><strong>Date & Time:</strong> {{ $lesson->lesson_date->format('F d, Y \a\t H:i') }}</p>
                        <p><strong>Duration:</strong> {{ $lesson->duration_minutes }} minutes</p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $lesson->status == 'completed' ? 'success' : ($lesson->status == 'scheduled' ? 'primary' : 'secondary') }}">
                                {{ ucfirst($lesson->status) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Hourly Rate:</strong> ${{ number_format($lesson->hourly_rate, 2) }}</p>
                        <p><strong>Total Amount:</strong> ${{ number_format($lesson->total_amount, 2) }}</p>
                        <p><strong>Created:</strong> {{ $lesson->created_at->format('M d, Y H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $lesson->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
                
                @if($lesson->description)
                    <div class="row">
                        <div class="col-12">
                            <p><strong>Description:</strong></p>
                            <p class="text-muted">{{ $lesson->description }}</p>
                        </div>
                    </div>
                @endif
                
                @if($lesson->notes)
                    <div class="row">
                        <div class="col-12">
                            <p><strong>Notes:</strong></p>
                            <p class="text-muted">{{ $lesson->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $lesson->student->name }}</p>
                <p><strong>Email:</strong> {{ $lesson->student->email }}</p>
                <p><strong>Phone:</strong> {{ $lesson->student->phone_number ?? 'N/A' }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $lesson->student->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($lesson->student->status) }}
                    </span>
                </p>
                <p><strong>Package:</strong> {{ $lesson->student->package }}</p>
                <a href="{{ route('students.show', $lesson->student->id) }}" class="btn btn-sm btn-info">
                    <i class="fas fa-eye me-1"></i>View Student
                </a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $lesson->teacher->name }}</p>
                <p><strong>Email:</strong> {{ $lesson->teacher->email }}</p>
                <p><strong>Specialization:</strong> {{ $lesson->teacher->specialization ?? 'N/A' }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $lesson->teacher->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($lesson->teacher->status) }}
                    </span>
                </p>
                <p><strong>Hourly Rate:</strong> ${{ number_format($lesson->teacher->hourly_rate, 2) ?? 'N/A' }}</p>
                <a href="{{ route('teachers.show', $lesson->teacher->id) }}" class="btn btn-sm btn-info">
                    <i class="fas fa-eye me-1"></i>View Teacher
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Related Lessons -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Related Lessons</h5>
    </div>
    <div class="card-body p-0">
        @php
            $relatedLessons = \App\Models\Lesson::where('student_id', $lesson->student_id)
                ->orWhere('teacher_id', $lesson->teacher_id)
                ->where('id', '!=', $lesson->id)
                ->with(['student', 'teacher'])
                ->orderBy('lesson_date', 'desc')
                ->take(5)
                ->get();
        @endphp
        
        @if($relatedLessons->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Student</th>
                            <th>Teacher</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($relatedLessons as $relatedLesson)
                            <tr>
                                <td>{{ $relatedLesson->lesson_date->format('M d, Y H:i') }}</td>
                                <td>{{ $relatedLesson->student->name }}</td>
                                <td>{{ $relatedLesson->teacher->name }}</td>
                                <td>{{ $relatedLesson->subject }}</td>
                                <td>
                                    <span class="badge bg-{{ $relatedLesson->status == 'completed' ? 'success' : ($relatedLesson->status == 'scheduled' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($relatedLesson->status) }}
                                    </span>
                                </td>
                                <td>${{ number_format($relatedLesson->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">No related lessons found.</p>
            </div>
        @endif
    </div>
</div>
@endsection 