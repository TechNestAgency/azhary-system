@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user-graduate me-2"></i>Students Management</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Student
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <h3>{{ $totalStudents }}</h3>
            <p>Total Students</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <h3>${{ number_format($totalTeacherRate, 2) }}</h3>
            <p>Total Teacher Rate</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <h3>${{ number_format($totalStudentRate, 2) }}</h3>
            <p>Total Student Rate</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <h3>${{ number_format($averageTeacherRate, 2) }}</h3>
            <p>Average Teacher Rate</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="row g-3">
            <div class="col-md-3">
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
            <div class="col-md-3">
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
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Students List</h5>
        <a href="{{ route('students.report') }}" class="btn btn-info">
            <i class="fas fa-chart-bar me-2"></i>View Report
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Package</th>
                        <th>Start Date</th>
                        <th>Teacher Rate</th>
                        <th>Student Rate</th>
                        <th>Total Lessons</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>
                                <strong>{{ $student->name }}</strong>
                                @if($student->remarks)
                                    <i class="fas fa-info-circle text-info ms-1" title="{{ $student->remarks }}"></i>
                                @endif
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone_number ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $student->status == 'Active' ? 'success' : 'secondary' }}">
                                    {{ $student->status }}
                                </span>
                            </td>
                            <td>{{ $student->package }}</td>
                            <td>{{ $student->start_date ? $student->start_date->format('M d, Y') : 'N/A' }}</td>
                            <td>${{ number_format($student->teacher_hourly_rate ?? 0, 2) }}</td>
                            <td>${{ number_format($student->student_hourly_rate ?? 0, 2) }}</td>
                            <td>
                                <span class="badge bg-info">{{ $student->lessons->count() }}</span>
                            </td>
                            <td>
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info btn-action" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning btn-action" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">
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
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No students found.</p>
                                <a href="{{ route('students.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add First Student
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