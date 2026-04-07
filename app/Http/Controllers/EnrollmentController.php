<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::withCount('enrollments')->orderBy('name')->get();

        $selectedCourseId = $request->integer('course_id');

        $enrollments = Enrollment::with(['course', 'student'])
            ->when($selectedCourseId, fn ($query) => $query->where('course_id', $selectedCourseId))
            ->latest('enrolled_at')
            ->paginate(10)
            ->withQueryString();

        $totalStudents = $selectedCourseId
            ? Student::whereHas('enrollments', fn ($query) => $query->where('course_id', $selectedCourseId))->count()
            : Student::count();

        return view('enrollments.index', compact('courses', 'enrollments', 'totalStudents', 'selectedCourseId'));
    }

    public function create(): View
    {
        $courses = Course::published()->orderBy('name')->get();

        return view('enrollments.create', compact('courses'));
    }

    public function store(EnrollmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $course = Course::findOrFail($data['course_id']);

        $student = Student::updateOrCreate(
            ['email' => $data['student_email']],
            ['name' => $data['student_name']]
        );

        Enrollment::updateOrCreate(
            [
                'course_id' => $course->id,
                'student_id' => $student->id,
            ],
            [
                'amount' => $course->price,
                'enrolled_at' => now(),
            ]
        );

        return redirect()->route('enrollments.index', ['course_id' => $course->id])->with('success', 'Đã ghi danh học viên thành công.');
    }
}