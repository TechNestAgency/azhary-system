<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Lesson::with(['student', 'teacher']);
        
        // Filter by year
        if ($request->filled('year')) {
            $query->byYear($request->year);
        }
        
        // Filter by month
        if ($request->filled('month')) {
            $query->byMonth($request->month);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }
        
        // Filter by student
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        
        // Filter by teacher
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }
        
        $lessons = $query->orderBy('lesson_date', 'desc')->get();
        
        // Get available years and months for filtering
        $years = Lesson::whereNotNull('lesson_date')->distinct()->pluck('lesson_date')->map(function($date) {
            return Carbon::parse($date)->format('Y');
        })->unique()->sort()->values();
        
        $months = collect([
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ]);
        
        // Get students and teachers for filtering
        $students = Student::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();
        
        // Calculate summary statistics
        $totalLessons = $lessons->count();
        $completedLessons = $lessons->where('status', 'completed')->count();
        $scheduledLessons = $lessons->where('status', 'scheduled')->count();
        $cancelledLessons = $lessons->where('status', 'cancelled')->count();
        $totalAmount = $lessons->sum('total_amount');
        $totalHours = $lessons->sum('duration_minutes') / 60;
        
        return view('lessons.index', compact(
            'lessons', 
            'years', 
            'months', 
            'students',
            'teachers',
            'totalLessons', 
            'completedLessons',
            'scheduledLessons',
            'cancelledLessons',
            'totalAmount',
            'totalHours'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::orderBy('name')->get();
        $teachers = Teacher::active()->orderBy('name')->get();
        return view('lessons.create', compact('students', 'teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|exists:students,id',
                'teacher_id' => 'required|exists:teachers,id',
                'subject' => 'required|string|max:255',
                'description' => 'nullable|string',
                'lesson_date' => 'required|date',
                'duration_minutes' => 'required|integer|min:15|max:480',
                'hourly_rate' => 'required|numeric|min:0',
                'status' => 'required|string|max:255',
                'notes' => 'nullable|string',
            ]);
            
            Lesson::create($validated);
            return redirect()->route('lessons.index')->with('success', 'Lesson created successfully.');
        } catch (\Exception $e) {
            \Log::error('Lesson creation error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'An error occurred while creating the lesson.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lesson = Lesson::with(['student', 'teacher'])->findOrFail($id);
        return view('lessons.show', compact('lesson'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $lesson = Lesson::findOrFail($id);
        $students = Student::orderBy('name')->get();
        $teachers = Teacher::active()->orderBy('name')->get();
        return view('lessons.edit', compact('lesson', 'students', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'lesson_date' => 'required|date',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'hourly_rate' => 'required|numeric|min:0',
            'status' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        $lesson->update($validated);
        return redirect()->route('lessons.index')->with('success', 'Lesson updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);
        $lesson->delete();
        return redirect()->route('lessons.index')->with('success', 'Lesson deleted successfully.');
    }

    /**
     * Generate reports
     */
    public function report(Request $request)
    {
        try {
            $query = Lesson::with(['student', 'teacher']);
            
            if ($request->filled('year')) {
                $query->byYear($request->year);
            }
            
            if ($request->filled('month')) {
                $query->byMonth($request->month);
            }
            
            if ($request->filled('status')) {
                $query->byStatus($request->status);
            }
            
            if ($request->filled('student_id')) {
                $query->where('student_id', $request->student_id);
            }
            
            if ($request->filled('teacher_id')) {
                $query->where('teacher_id', $request->teacher_id);
            }
            
            $lessons = $query->orderBy('lesson_date', 'desc')->get();
            
            // Group by year and month
            $groupedLessons = $lessons->groupBy(function($lesson) {
                if (!$lesson->lesson_date) {
                    return 'No Date';
                }
                return $lesson->lesson_date->format('Y-m');
            });
            
            // Group by status
            $statusGrouped = $lessons->groupBy('status');
            
            // Group by teacher
            $teacherGrouped = $lessons->groupBy('teacher_id');
            
            // Group by student
            $studentGrouped = $lessons->groupBy('student_id');
            
            // Calculate summary statistics
            $totalLessons = $lessons->count();
            $completedLessons = $lessons->where('status', 'completed')->count();
            $scheduledLessons = $lessons->where('status', 'scheduled')->count();
            $cancelledLessons = $lessons->where('status', 'cancelled')->count();
            $totalAmount = $lessons->sum('total_amount');
            $totalHours = $lessons->sum('duration_minutes') / 60;
            $averageAmount = $totalLessons > 0 ? $totalAmount / $totalLessons : 0;
            
            // Get available years and months
            $years = Lesson::whereNotNull('lesson_date')->distinct()->pluck('lesson_date')->map(function($date) {
                return Carbon::parse($date)->format('Y');
            })->unique()->sort()->values();
            
            $months = collect([
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
            ]);
            
            // Get students and teachers for filtering
            $students = Student::orderBy('name')->get();
            $teachers = Teacher::orderBy('name')->get();
            
            return view('lessons.report', compact(
                'lessons',
                'groupedLessons',
                'statusGrouped',
                'teacherGrouped',
                'studentGrouped',
                'years',
                'months',
                'students',
                'teachers',
                'totalLessons',
                'completedLessons',
                'scheduledLessons',
                'cancelledLessons',
                'totalAmount',
                'totalHours',
                'averageAmount'
            ));
        } catch (\Exception $e) {
            \Log::error('Lesson report error: ' . $e->getMessage());
            return response()->view('errors.500', ['message' => 'An error occurred while generating the report.'], 500);
        }
    }
}
