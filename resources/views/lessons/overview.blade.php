@extends('layouts.master')

@section('title', 'Bài học')
@section('page-title', 'Bài học')

@section('content')
    <div class="mb-6 rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Danh mục bài học</p>
                <h3 class="mt-2 text-2xl font-bold text-slate-900">Toàn bộ bài học trong các khóa học</h3>
                <p class="mt-2 text-sm text-slate-500">Trang này giúp xem nhanh toàn bộ bài học, còn trang khóa học vẫn giữ chế độ sắp xếp theo thứ tự.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="inline-flex rounded-full border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Quay về khóa học</a>
        </div>
    </div>

    <x-table title="Tất cả bài học">
        <x-slot:header>
            <th class="px-5 py-4">Khóa học</th>
            <th class="px-5 py-4">Tiêu đề</th>
            <th class="px-5 py-4">Thứ tự</th>
            <th class="px-5 py-4 text-right">Thao tác</th>
        </x-slot:header>

        @forelse ($lessons as $lesson)
            <tr>
                <td class="px-5 py-4">
                    <a href="{{ route('courses.show', $lesson->course) }}" class="block break-words font-semibold text-slate-900 hover:text-blue-700">{{ $lesson->course->name }}</a>
                </td>
                <td class="px-5 py-4">
                    <div class="min-w-0">
                        <div class="break-words font-semibold text-slate-900">{{ $lesson->title }}</div>
                        <div class="mt-1 break-words text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($lesson->content, 80) }}</div>
                    </div>
                </td>
                <td class="px-5 py-4 font-semibold text-blue-700">{{ $lesson->sort_order }}</td>
                <td class="px-5 py-4 text-right">
                    <a href="{{ route('courses.lessons.edit', [$lesson->course, $lesson]) }}" class="rounded-full border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">Sửa</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-5 py-10 text-center text-slate-500">Chưa có bài học nào.</td>
            </tr>
        @endforelse
    </x-table>

    @if ($lessons->count())
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-500">
            <p>
                Đang hiển thị {{ $lessons->firstItem() }}-{{ $lessons->lastItem() }} trên {{ number_format($lessons->total()) }} bài học.
            </p>
            <p>
                Trang {{ $lessons->currentPage() }} / {{ $lessons->lastPage() }}
            </p>
        </div>
    @endif

    <div class="mt-6">
        {{ $lessons->links() }}
    </div>
@endsection