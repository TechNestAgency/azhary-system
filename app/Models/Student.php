<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'package',
        'start_date',
        'student_number',
        'teacher',
        'teacher_hourly_rate',
        'student_hourly_rate',
        'phone_number',
        'remarks',
        'email',
    ];

    protected $casts = [
        'start_date' => 'date',
        'teacher_hourly_rate' => 'decimal:2',
        'student_hourly_rate' => 'decimal:2',
    ];

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function getYearAttribute()
    {
        return $this->start_date ? $this->start_date->format('Y') : null;
    }

    public function getMonthAttribute()
    {
        return $this->start_date ? $this->start_date->format('F') : null;
    }

    public function getMonthYearAttribute()
    {
        return $this->start_date ? $this->start_date->format('F Y') : null;
    }

    public function scopeByYear($query, $year)
    {
        return $query->whereYear('start_date', $year);
    }

    public function scopeByMonth($query, $month)
    {
        return $query->whereMonth('start_date', $month);
    }

    public function scopeByYearMonth($query, $year, $month)
    {
        return $query->whereYear('start_date', $year)->whereMonth('start_date', $month);
    }
}
