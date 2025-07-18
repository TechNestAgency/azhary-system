<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Carbon\Carbon;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('lessons');
        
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
            $query->where('status', $request->status);
        }
        
        $students = $query->orderBy('start_date', 'desc')->get();
        
        // Get available years and months for filtering
        $years = Student::whereNotNull('start_date')->distinct()->pluck('start_date')->map(function($date) {
            return Carbon::parse($date)->format('Y');
        })->unique()->sort()->values();
        
        $months = collect([
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ]);
        
        // Calculate summary statistics
        $totalStudents = $students->count();
        $totalTeacherRate = $students->sum('teacher_hourly_rate');
        $totalStudentRate = $students->sum('student_hourly_rate');
        $averageTeacherRate = $totalStudents > 0 ? $totalTeacherRate / $totalStudents : 0;
        $averageStudentRate = $totalStudents > 0 ? $totalStudentRate / $totalStudents : 0;
        
        return view('students.index', compact(
            'students', 
            'years', 
            'months', 
            'totalStudents', 
            'totalTeacherRate', 
            'totalStudentRate', 
            'averageTeacherRate', 
            'averageStudentRate'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'status' => 'required|string|max:255',
                'package' => 'required|string|max:255',
                'start_date' => 'nullable|date',
                'student_number' => 'nullable|string|max:255',
                'teacher' => 'nullable|string|max:255',
                'teacher_hourly_rate' => 'nullable|numeric|min:0',
                'student_hourly_rate' => 'nullable|numeric|min:0',
                'phone_number' => 'nullable|string|max:255',
                'remarks' => 'nullable|string',
                'email' => 'required|email|unique:students,email',
            ]);
            
            // Convert empty strings to null for numeric fields
            if (empty($validated['teacher_hourly_rate'])) {
                $validated['teacher_hourly_rate'] = null;
            }
            if (empty($validated['student_hourly_rate'])) {
                $validated['student_hourly_rate'] = null;
            }
            if (empty($validated['start_date'])) {
                $validated['start_date'] = null;
            }
            
            Student::create($validated);
            return redirect()->route('students.index')->with('success', 'Student created successfully.');
        } catch (\Exception $e) {
            \Log::error('Student creation error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'An error occurred while creating the student.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with('lessons.teacher')->findOrFail($id);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'package' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'student_number' => 'nullable|string|max:255',
            'teacher' => 'nullable|string|max:255',
            'teacher_hourly_rate' => 'nullable|numeric|min:0',
            'student_hourly_rate' => 'nullable|numeric|min:0',
            'phone_number' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
            'email' => 'required|email|unique:students,email,' . $student->id,
        ]);
        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    /**
     * Generate reports
     */
    public function report(Request $request)
    {
        try {
            $query = Student::with('lessons');
            
            if ($request->filled('year')) {
                $query->byYear($request->year);
            }
            
            if ($request->filled('month')) {
                $query->byMonth($request->month);
            }
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            $students = $query->orderBy('start_date', 'desc')->get();
            
            // Group by year and month
            $groupedStudents = $students->groupBy(function($student) {
                if (!$student->start_date) {
                    return 'No Date';
                }
                return $student->start_date->format('Y-m');
            });
            
            // Calculate summary statistics
            $totalStudents = $students->count();
            $totalTeacherRate = $students->sum('teacher_hourly_rate');
            $totalStudentRate = $students->sum('student_hourly_rate');
            $averageTeacherRate = $totalStudents > 0 ? $totalTeacherRate / $totalStudents : 0;
            $averageStudentRate = $totalStudents > 0 ? $totalStudentRate / $totalStudents : 0;
            
            // Get available years and months
            $years = Student::whereNotNull('start_date')->distinct()->pluck('start_date')->map(function($date) {
                return Carbon::parse($date)->format('Y');
            })->unique()->sort()->values();
            
            $months = collect([
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
            ]);
            
            return view('students.report', compact(
                'students',
                'groupedStudents',
                'years',
                'months',
                'totalStudents',
                'totalTeacherRate',
                'totalStudentRate',
                'averageTeacherRate',
                'averageStudentRate'
            ));
        } catch (\Exception $e) {
            // Log the error and return a simple error page
            \Log::error('Report error: ' . $e->getMessage());
            return response()->view('errors.500', ['message' => 'An error occurred while generating the report.'], 500);
        }
    }
}
