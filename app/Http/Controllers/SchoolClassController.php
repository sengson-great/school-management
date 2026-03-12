<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SchoolClassController extends Controller
{
    public function index()
    {
        return Inertia::render('Classes', [
            'classes' => SchoolClass::with(['students', 'teachers'])->get(),
            'students' => Student::all(),
            'teachers' => Teacher::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'students' => 'array|nullable',
            'teachers' => 'array|nullable',
        ]);

        $class = SchoolClass::create($validated);
        $class->students()->sync($request->students ?? []);
        $class->teachers()->sync($request->teachers ?? []);

        return redirect()->route('classes.index')->with('message', 'Class created successfully');
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'students' => 'array|nullable',
            'teachers' => 'array|nullable',
        ]);

        $class->update($validated);
        $class->students()->sync($request->students ?? []);
        $class->teachers()->sync($request->teachers ?? []);

        return redirect()->route('classes.index')->with('message', 'Class updated successfully');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return redirect()->route('classes.index')->with('message', 'Class deleted successfully');
    }
}