<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teacher_id',
        'subject',
        'description',
        'lesson_date',
        'duration_minutes',
        'hourly_rate',
        'total_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'lesson_date' => 'datetime',
        'hourly_rate' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function getYearAttribute()
    {
        return $this->lesson_date ? $this->lesson_date->format('Y') : null;
    }

    public function getMonthAttribute()
    {
        return $this->lesson_date ? $this->lesson_date->format('F') : null;
    }

    public function getMonthYearAttribute()
    {
        return $this->lesson_date ? $this->lesson_date->format('F Y') : null;
    }

    public function scopeByYear($query, $year)
    {
        return $query->whereYear('lesson_date', $year);
    }

    public function scopeByMonth($query, $month)
    {
        return $query->whereMonth('lesson_date', $month);
    }

    public function scopeByYearMonth($query, $year, $month)
    {
        return $query->whereYear('lesson_date', $year)->whereMonth('lesson_date', $month);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($lesson) {
            // Calculate total amount based on duration and hourly rate
            $hours = $lesson->duration_minutes / 60;
            $lesson->total_amount = $lesson->hourly_rate * $hours;
        });

        static::updating(function ($lesson) {
            // Recalculate total amount if duration or hourly rate changes
            if ($lesson->isDirty(['duration_minutes', 'hourly_rate'])) {
                $hours = $lesson->duration_minutes / 60;
                $lesson->total_amount = $lesson->hourly_rate * $hours;
            }
        });
    }
}
