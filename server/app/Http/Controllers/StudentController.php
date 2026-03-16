<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::withCount(['issues' => function($query) {
            $query->where('status', 'issued');
        }])->latest()->paginate(10);
        
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students',
            'student_id' => 'required|string|unique:students',
            'phone' => 'nullable|string',
            'department' => 'required|string',
            'session' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        $issues = $student->issues()->with('book')->latest()->get();
        return view('students.show', compact('student', 'issues'));
    }
}