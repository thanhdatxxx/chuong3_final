<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Course::query()
            ->with(['lessons', 'enrollments'])
            ->withCount(['lessons', 'enrollments'])
            ->withTrashed();

        $query->when($request->filled('search'), function ($builder) use ($request) {
            $search = $request->string('search')->toString();

            $builder->where(function ($inner) use ($search) {
                $inner->where('name', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            });
        });

        $query->when($request->filled('status'), fn ($builder) => $builder->where('status', $request->string('status')->toString()));
        $query->priceBetween(
            $request->filled('price_min') ? (float) $request->input('price_min') : null,
            $request->filled('price_max') ? (float) $request->input('price_max') : null,
        );

        $sort = $request->string('sort')->toString() ?: 'created_at';
        $direction = $request->string('direction')->toString() ?: 'desc';

        if ($sort === 'students') {
            $query->orderBy('enrollments_count', $direction);
        } elseif ($sort === 'lessons') {
            $query->orderBy('lessons_count', $direction);
        } elseif ($sort === 'price') {
            $query->orderBy('price', $direction);
        } else {
            $query->orderBy('created_at', $direction);
        }

        $courses = $query->paginate(8)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Course::generateUniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Đã tạo khóa học thành công.');
    }

    public function show(Course $course): View
    {
        $course->load([
            'lessons' => fn ($query) => $query->orderBy('sort_order'),
            'enrollments.student',
        ])->loadCount(['lessons', 'enrollments']);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Course::generateUniqueSlug($data['name'], $course->id);

        if ($request->hasFile('image')) {
            if ($course->image_path) {
                Storage::disk('public')->delete($course->image_path);
            }

            $data['image_path'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Đã cập nhật khóa học thành công.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Đã chuyển khóa học vào thùng rác.');
    }

    public function restore(string $course): RedirectResponse
    {
        $deletedCourse = Course::withTrashed()->where('slug', $course)->firstOrFail();
        $deletedCourse->restore();

        return redirect()->route('courses.index')->with('success', 'Đã khôi phục khóa học thành công.');
    }
}