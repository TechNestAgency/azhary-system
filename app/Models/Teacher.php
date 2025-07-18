<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'specialization',
        'hourly_rate',
        'status',
        'join_date',
        'remarks',
    ];

    protected $casts = [
        'join_date' => 'date',
        'hourly_rate' => 'decimal:2',
    ];

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function getYearAttribute()
    {
        return $this->join_date ? $this->join_date->format('Y') : null;
    }

    public function getMonthAttribute()
    {
        return $this->join_date ? $this->join_date->format('F') : null;
    }

    public function getMonthYearAttribute()
    {
        return $this->join_date ? $this->join_date->format('F Y') : null;
    }

    public function scopeByYear($query, $year)
    {
        return $query->whereYear('join_date', $year);
    }

    public function scopeByMonth($query, $month)
    {
        return $query->whereMonth('join_date', $month);
    }

    public function scopeByYearMonth($query, $year, $month)
    {
        return $query->whereYear('join_date', $year)->whereMonth('join_date', $month);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
