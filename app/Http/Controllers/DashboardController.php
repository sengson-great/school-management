<?php

namespace App\Http\Controllers;

//use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        Log::info('Dashboard index', ['stats' => [
            'students' => \App\Models\Student::count(),
            'teachers' => \App\Models\Teacher::count(),
            'courses' => \App\Models\Course::count(),
            'classes' => \App\Models\SchoolClass::count(),
        ]]);
        return Inertia::render('Dashboard',[
        'stats' => [
            'students' => \App\Models\Student::count(),
            'teachers' => \App\Models\Teacher::count(),
            'courses' => \App\Models\Course::count(),
            'classes' => \App\Models\SchoolClass::count(),
        ],
        'recentStudents' => \App\Models\Student::latest()->take(5)->get(),
    ]);
    }
}
