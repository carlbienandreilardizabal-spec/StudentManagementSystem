<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;

class StudentController extends Controller
{
    /**
     * Display a listing of students.
     */
    public function index()
    {
        $students = Student::with('subjects')->latest()->paginate(10);
        $subjects = Subject::all(); // all available subjects
        return view('students.index', compact('students', 'subjects'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $subjects = Subject::all();
        return view('students.create', compact('subjects'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();

        // Handle file upload
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        Student::create($data);

        return redirect()->route('admin.students.index')
                         ->with('success', 'Student created successfully.');
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        $subjects = Subject::all();
        return view('students.edit', compact('student', 'subjects'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $data = $request->validated();

        // Handle file upload
        if ($request->hasFile('photo')) {
            if ($student->photo) {
                \Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($data);

        return redirect()->route('admin.students.index')
                         ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        if ($student->photo) {
            \Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('admin.students.index')
                         ->with('success', 'Student deleted successfully.');
    }

    /**
     * Enroll a student in a subject.
     */
    public function enroll(Request $request, Student $student)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $student->subjects()->syncWithoutDetaching($request->subject_id);

        return redirect()->back()->with('success', 'Student enrolled successfully.');
    }

    /**
     * Drop a subject from a student.
     */
    public function drop(Request $request, Student $student)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $student->subjects()->detach($request->subject_id);

        return redirect()->back()->with('success', 'Subject dropped successfully.');
    }
}
