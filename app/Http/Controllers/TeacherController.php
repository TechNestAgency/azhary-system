<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use Carbon\Carbon;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Teacher::query();
        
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
        
        $teachers = $query->orderBy('join_date', 'desc')->get();
        
        // Get available years and months for filtering
        $years = Teacher::whereNotNull('join_date')->distinct()->pluck('join_date')->map(function($date) {
            return Carbon::parse($date)->format('Y');
        })->unique()->sort()->values();
        
        $months = collect([
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ]);
        
        // Calculate summary statistics
        $totalTeachers = $teachers->count();
        $activeTeachers = $teachers->where('status', 'active')->count();
        $totalHourlyRate = $teachers->sum('hourly_rate');
        $averageHourlyRate = $totalTeachers > 0 ? $totalHourlyRate / $totalTeachers : 0;
        
        return view('teachers.index', compact(
            'teachers', 
            'years', 
            'months', 
            'totalTeachers', 
            'activeTeachers',
            'totalHourlyRate', 
            'averageHourlyRate'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:teachers,email',
                'phone_number' => 'nullable|string|max:255',
                'specialization' => 'nullable|string|max:255',
                'hourly_rate' => 'nullable|numeric|min:0',
                'status' => 'required|string|max:255',
                'join_date' => 'nullable|date',
                'remarks' => 'nullable|string',
            ]);
            
            // Convert empty strings to null for numeric fields
            if (empty($validated['hourly_rate'])) {
                $validated['hourly_rate'] = null;
            }
            if (empty($validated['join_date'])) {
                $validated['join_date'] = null;
            }
            
            Teacher::create($validated);
            return redirect()->route('teachers.index')->with('success', 'Teacher created successfully.');
        } catch (\Exception $e) {
            \Log::error('Teacher creation error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'An error occurred while creating the teacher.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $teacher = Teacher::with('lessons.student')->findOrFail($id);
        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone_number' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:255',
            'join_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);
        
        $teacher->update($validated);
        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Generate reports
     */
    public function report(Request $request)
    {
        try {
            $query = Teacher::query();
            
            if ($request->filled('year')) {
                $query->byYear($request->year);
            }
            
            if ($request->filled('month')) {
                $query->byMonth($request->month);
            }
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            $teachers = $query->orderBy('join_date', 'desc')->get();
            
            // Group by year and month
            $groupedTeachers = $teachers->groupBy(function($teacher) {
                if (!$teacher->join_date) {
                    return 'No Date';
                }
                return $teacher->join_date->format('Y-m');
            });
            
            // Calculate summary statistics
            $totalTeachers = $teachers->count();
            $activeTeachers = $teachers->where('status', 'active')->count();
            $totalHourlyRate = $teachers->sum('hourly_rate');
            $averageHourlyRate = $totalTeachers > 0 ? $totalHourlyRate / $totalTeachers : 0;
            
            // Get available years and months
            $years = Teacher::whereNotNull('join_date')->distinct()->pluck('join_date')->map(function($date) {
                return Carbon::parse($date)->format('Y');
            })->unique()->sort()->values();
            
            $months = collect([
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
            ]);
            
            return view('teachers.report', compact(
                'teachers',
                'groupedTeachers',
                'years',
                'months',
                'totalTeachers',
                'activeTeachers',
                'totalHourlyRate',
                'averageHourlyRate'
            ));
        } catch (\Exception $e) {
            \Log::error('Teacher report error: ' . $e->getMessage());
            return response()->view('errors.500', ['message' => 'An error occurred while generating the report.'], 500);
        }
    }
}
