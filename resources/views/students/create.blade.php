@extends('layout')

@section('content')
<h2>Add Student</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div class="row mb-3">
        <div class="col">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col">
            <label for="status" class="form-label">Status</label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                <option value="">Select Status</option>
                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col">
            <label for="package" class="form-label">Package</label>
            <input type="text" class="form-control @error('package') is-invalid @enderror" id="package" name="package" value="{{ old('package') }}" required>
            @error('package')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}">
        </div>
        <div class="col">
            <label for="student_number" class="form-label">Student Number</label>
            <input type="text" class="form-control" id="student_number" name="student_number" value="{{ old('student_number') }}">
        </div>
        <div class="col">
            <label for="teacher" class="form-label">Teacher</label>
            <input type="text" class="form-control" id="teacher" name="teacher" value="{{ old('teacher') }}">
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="teacher_hourly_rate" class="form-label">Teacher Hourly Rate ($)</label>
            <input type="number" step="0.01" min="0" class="form-control" id="teacher_hourly_rate" name="teacher_hourly_rate" value="{{ old('teacher_hourly_rate') }}">
        </div>
        <div class="col">
            <label for="student_hourly_rate" class="form-label">Student Hourly Rate ($)</label>
            <input type="number" step="0.01" min="0" class="form-control" id="student_hourly_rate" name="student_hourly_rate" value="{{ old('student_hourly_rate') }}">
        </div>
        <div class="col">
            <label for="phone_number" class="form-label">Phone Number</label>
            <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number') }}">
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="mb-3">
        <label for="remarks" class="form-label">Remarks</label>
        <textarea class="form-control" id="remarks" name="remarks" rows="3">{{ old('remarks') }}</textarea>
    </div>
    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection 