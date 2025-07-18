@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit me-2"></i>Edit Lesson</h2>
    <a href="{{ route('lessons.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Lessons
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-calendar-edit me-2"></i>Lesson Information</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('lessons.update', $lesson->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student *</label>
                        <select class="form-select @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id', $lesson->student_id) == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="teacher_id" class="form-label">Teacher *</label>
                        <select class="form-select @error('teacher_id') is-invalid @enderror" id="teacher_id" name="teacher_id" required>
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $lesson->teacher_id) == $teacher->id ? 'selected' : '' }}
                                        data-hourly-rate="{{ $teacher->hourly_rate }}">
                                    {{ $teacher->name }} ({{ $teacher->specialization ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject *</label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                               id="subject" name="subject" value="{{ old('subject', $lesson->subject) }}" required
                               placeholder="e.g., Quran Recitation, Islamic Studies">
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="lesson_date" class="form-label">Date & Time *</label>
                        <input type="datetime-local" class="form-control @error('lesson_date') is-invalid @enderror" 
                               id="lesson_date" name="lesson_date" 
                               value="{{ old('lesson_date', $lesson->lesson_date ? $lesson->lesson_date->format('Y-m-d\TH:i') : '') }}" required>
                        @error('lesson_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="duration_minutes" class="form-label">Duration (minutes) *</label>
                        <select class="form-select @error('duration_minutes') is-invalid @enderror" id="duration_minutes" name="duration_minutes" required>
                            <option value="">Select Duration</option>
                            <option value="30" {{ old('duration_minutes', $lesson->duration_minutes) == 30 ? 'selected' : '' }}>30 minutes</option>
                            <option value="45" {{ old('duration_minutes', $lesson->duration_minutes) == 45 ? 'selected' : '' }}>45 minutes</option>
                            <option value="60" {{ old('duration_minutes', $lesson->duration_minutes) == 60 ? 'selected' : '' }}>1 hour</option>
                            <option value="90" {{ old('duration_minutes', $lesson->duration_minutes) == 90 ? 'selected' : '' }}>1.5 hours</option>
                            <option value="120" {{ old('duration_minutes', $lesson->duration_minutes) == 120 ? 'selected' : '' }}>2 hours</option>
                        </select>
                        @error('duration_minutes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="hourly_rate" class="form-label">Hourly Rate ($) *</label>
                        <input type="number" step="0.01" min="0" class="form-control @error('hourly_rate') is-invalid @enderror" 
                               id="hourly_rate" name="hourly_rate" value="{{ old('hourly_rate', $lesson->hourly_rate) }}" required>
                        @error('hourly_rate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="scheduled" {{ old('status', $lesson->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="completed" {{ old('status', $lesson->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $lesson->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3" 
                          placeholder="Lesson description or topics to be covered">{{ old('description', $lesson->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" 
                          id="notes" name="notes" rows="3" 
                          placeholder="Additional notes or special instructions">{{ old('notes', $lesson->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('lessons.index') }}" class="btn btn-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Lesson
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const teacherSelect = document.getElementById('teacher_id');
    const hourlyRateInput = document.getElementById('hourly_rate');
    
    teacherSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const hourlyRate = selectedOption.getAttribute('data-hourly-rate');
        
        if (hourlyRate && hourlyRate !== 'null') {
            hourlyRateInput.value = hourlyRate;
        } else {
            hourlyRateInput.value = '';
        }
    });
});
</script>
@endsection 