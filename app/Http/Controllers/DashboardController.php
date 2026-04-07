<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $totalRevenue = Enrollment::sum('amount');
        $topCourse = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->with(['lessons'])
            ->first();
        $recentCourses = Course::withCount(['lessons', 'enrollments'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'totalCourses',
            'totalStudents',
            'totalRevenue',
            'topCourse',
            'recentCourses'
        ));
    }
}