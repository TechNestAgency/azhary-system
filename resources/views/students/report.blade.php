@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Students Report</h2>
    <div>
        <a href="{{ route('students.index') }}" class="btn btn-secondary me-2">Back to Students</a>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Report</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('students.report') }}" class="row g-3">
            <div class="col-md-3">
                <label for="year" class="form-label">Year</label>
                <select class="form-select" id="year" name="year">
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
                <select class="form-select" id="month" name="month">
                    <option value="">All Months</option>
                    @foreach($months as $key => $month)
                        <option value="{{ $key }}" {{ request('month') == $key ? 'selected' : '' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filter</button>
                <a href="{{ route('students.report') }}" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h3 class="card-text">{{ $totalStudents }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Teacher Rate</h5>
                <h3 class="card-text">${{ number_format($totalTeacherRate, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Total Student Rate</h5>
                <h3 class="card-text">${{ number_format($totalStudentRate, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Avg Teacher Rate</h5>
                <h3 class="card-text">${{ number_format($averageTeacherRate, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Report by Year and Month -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Students by Year and Month</h5>
    </div>
    <div class="card-body">
        @if($groupedStudents->count() > 0)
            @foreach($groupedStudents->sortKeys() as $yearMonth => $studentsInGroup)
                <div class="mb-4">
                    <h4 class="border-bottom pb-2">
                        @if($yearMonth == 'No Date')
                            Students with No Start Date
                        @else
                            @php
                                try {
                                    $date = \Carbon\Carbon::createFromFormat('Y-m', $yearMonth);
                                    echo $date->format('F Y');
                                } catch (Exception $e) {
                                    echo $yearMonth;
                                }
                            @endphp
                        @endif
                        <span class="badge bg-secondary ms-2">{{ $studentsInGroup->count() }} students</span>
                    </h4>
                    
                    @php
                        $groupTeacherRate = $studentsInGroup->sum('teacher_hourly_rate');
                        $groupStudentRate = $studentsInGroup->sum('student_hourly_rate');
                        $groupAvgTeacherRate = $studentsInGroup->count() > 0 ? $groupTeacherRate / $studentsInGroup->count() : 0;
                        $groupAvgStudentRate = $studentsInGroup->count() > 0 ? $groupStudentRate / $studentsInGroup->count() : 0;
                    @endphp
                    
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <small class="text-muted">Total Teacher Rate: ${{ number_format($groupTeacherRate, 2) }}</small>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Total Student Rate: ${{ number_format($groupStudentRate, 2) }}</small>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Avg Teacher Rate: ${{ number_format($groupAvgTeacherRate, 2) }}</small>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Avg Student Rate: ${{ number_format($groupAvgStudentRate, 2) }}</small>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Package</th>
                                    <th>Teacher</th>
                                    <th>Teacher Rate ($/hr)</th>
                                    <th>Student Rate ($/hr)</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($studentsInGroup as $student)
                                <tr>
                                    <td>{{ $student->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $student->status == 'Active' ? 'success' : ($student->status == 'Inactive' ? 'danger' : 'secondary') }}">
                                            {{ $student->status }}
                                        </span>
                                    </td>
                                    <td>{{ $student->package }}</td>
                                    <td>{{ $student->teacher ?? 'N/A' }}</td>
                                    <td class="text-end">${{ number_format($student->teacher_hourly_rate ?? 0, 2) }}</td>
                                    <td class="text-end">${{ number_format($student->student_hourly_rate ?? 0, 2) }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->phone_number ?? 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-4">
                <h5 class="text-muted">No students found for the selected filters.</h5>
            </div>
        @endif
    </div>
</div>

<!-- Detailed Statistics Table -->
@if($students->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Detailed Statistics</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Metric</th>
                        <th>Value</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total Students</td>
                        <td>{{ $totalStudents }}</td>
                        <td>Total number of students in the system</td>
                    </tr>
                    <tr>
                        <td>Active Students</td>
                        <td>{{ $students->where('status', 'Active')->count() }}</td>
                        <td>Number of students with Active status</td>
                    </tr>
                    <tr>
                        <td>Inactive Students</td>
                        <td>{{ $students->where('status', 'Inactive')->count() }}</td>
                        <td>Number of students with Inactive status</td>
                    </tr>
                    <tr>
                        <td>Pending Students</td>
                        <td>{{ $students->where('status', 'Pending')->count() }}</td>
                        <td>Number of students with Pending status</td>
                    </tr>
                    <tr>
                        <td>Total Teacher Hourly Rate</td>
                        <td>${{ number_format($totalTeacherRate, 2) }}</td>
                        <td>Sum of all teacher hourly rates</td>
                    </tr>
                    <tr>
                        <td>Total Student Hourly Rate</td>
                        <td>${{ number_format($totalStudentRate, 2) }}</td>
                        <td>Sum of all student hourly rates</td>
                    </tr>
                    <tr>
                        <td>Average Teacher Hourly Rate</td>
                        <td>${{ number_format($averageTeacherRate, 2) }}</td>
                        <td>Average teacher hourly rate across all students</td>
                    </tr>
                    <tr>
                        <td>Average Student Hourly Rate</td>
                        <td>${{ number_format($averageStudentRate, 2) }}</td>
                        <td>Average student hourly rate across all students</td>
                    </tr>
                    <tr>
                        <td>Students with Teachers</td>
                        <td>{{ $students->whereNotNull('teacher')->count() }}</td>
                        <td>Number of students assigned to teachers</td>
                    </tr>
                    <tr>
                        <td>Students with Start Dates</td>
                        <td>{{ $students->whereNotNull('start_date')->count() }}</td>
                        <td>Number of students with start dates</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection 