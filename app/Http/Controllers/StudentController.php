<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;
use App\Models\Student;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Log::info('Students index', ['students' => Student::all()]);
        return Inertia::render('Students', [
            'students' => Student::with('classes')->get(),
            'classes' => SchoolClass::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
        ]);
        $student = Student::create($validated);
        $student->classes()->sync($request->classes ?? []);
        return redirect()->route('students.index')->with('message', 'Student created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Student::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'date_of_birth' => 'sometimes|required|date',
            'email' => 'sometimes|required|email|unique:students,email,'.$student->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $student->update($validated);
        $student->classes()->sync($request->classes ?? []);

        return redirect()->route('students.index')->with('message', 'Student updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('message', 'Student deleted successfully');
    }
}
