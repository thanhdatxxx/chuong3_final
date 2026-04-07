<?php

namespace App\Http\Controllers;

use App\Http\Requests\LessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class LessonController extends Controller
{
    public function overview(): View
    {
        $lessons = Lesson::with('course')
            ->latest()
            ->paginate(12);

        return view('lessons.overview', compact('lessons'));
    }

    public function index(Course $course): View
    {
        $course->load(['lessons' => fn ($query) => $query->orderBy('sort_order')]);

        return view('lessons.index', compact('course'));
    }

    public function create(Course $course): View
    {
        $course->loadCount('lessons');

        return view('lessons.create', compact('course'));
    }

    public function store(LessonRequest $request, Course $course): RedirectResponse
    {
        $course->lessons()->create($request->validated());

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Đã tạo bài học thành công.');
    }

    public function edit(Course $course, Lesson $lesson): View
    {
        abort_unless($lesson->course_id === $course->id, 404);

        return view('lessons.edit', compact('course', 'lesson'));
    }

    public function update(LessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->course_id === $course->id, 404);

        $lesson->update($request->validated());

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Đã cập nhật bài học thành công.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->course_id === $course->id, 404);

        $lesson->delete();

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Đã xóa bài học thành công.');
    }
}