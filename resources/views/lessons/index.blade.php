@extends('layouts.master')

@section('title', 'Bài học')
@section('page-title', 'Bài học')

@section('content')
    <div class="mb-6 rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Khóa học</p>
                <h3 class="mt-2 text-2xl font-bold text-slate-900">{{ $course->name }}</h3>
                <p class="mt-2 text-sm text-slate-500">{{ $course->lessons->count() }} bài học đã được sắp xếp theo thứ tự.</p>
            </div>
            <a href="{{ route('courses.lessons.create', $course) }}" class="inline-flex rounded-full bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">Thêm bài học</a>
        </div>
    </div>

    <x-table title="Danh sách bài học">
        <x-slot:header>
            <th class="px-5 py-4">Thứ tự</th>
            <th class="px-5 py-4">Tiêu đề</th>
            <th class="px-5 py-4">Video</th>
            <th class="px-5 py-4 text-right">Thao tác</th>
        </x-slot:header>

        @forelse ($course->lessons as $lesson)
            <tr>
                <td class="px-5 py-4 font-semibold text-slate-900">{{ $lesson->sort_order }}</td>
                <td class="px-5 py-4">
                    <div class="font-semibold text-slate-900">{{ $lesson->title }}</div>
                    <div class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $lesson->content }}</div>
                </td>
                <td class="px-5 py-4">
                    @if ($lesson->video_url)
                        <a href="{{ $lesson->video_url }}" target="_blank" class="font-semibold text-blue-700 hover:text-blue-600">Mở liên kết</a>
                    @else
                        <span class="text-slate-500">Chưa có video</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="inline-flex flex-wrap justify-end gap-2">
                        <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="rounded-full border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">Sửa</a>
                        <form method="POST" action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" onsubmit="return confirm('Xóa bài học này?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-full border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700">Xóa</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-5 py-10 text-center text-slate-500">Chưa có bài học nào cho khóa học này.</td>
            </tr>
        @endforelse
    </x-table>
@endsection