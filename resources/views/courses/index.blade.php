@extends('layouts.master')

@section('title', 'Khóa học')
@section('page-title', 'Khóa học')

@section('content')
    <div class="mb-6 rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
        <form method="GET" class="grid gap-3 md:grid-cols-2 xl:grid-cols-6">
            <div class="xl:col-span-2">
                <label class="mb-2 block text-xs uppercase tracking-[0.25em] text-slate-500">Tìm kiếm</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tên hoặc slug" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-300 focus:outline-none">
            </div>
            <div>
                <label class="mb-2 block text-xs uppercase tracking-[0.25em] text-slate-500">Giá tối thiểu</label>
                <input type="number" name="price_min" value="{{ request('price_min') }}" min="0" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
            </div>
            <div>
                <label class="mb-2 block text-xs uppercase tracking-[0.25em] text-slate-500">Giá tối đa</label>
                <input type="number" name="price_max" value="{{ request('price_max') }}" min="0" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
            </div>
            <div>
                <label class="mb-2 block text-xs uppercase tracking-[0.25em] text-slate-500">Trạng thái</label>
                <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
                    <option value="">Tất cả</option>
                    <option value="draft" @selected(request('status') === 'draft')>Bản nháp</option>
                    <option value="published" @selected(request('status') === 'published')>Đã xuất bản</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs uppercase tracking-[0.25em] text-slate-500">Sắp xếp</label>
                <select name="sort" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
                    <option value="created_at" @selected(request('sort', 'created_at') === 'created_at')>Mới nhất</option>
                    <option value="price" @selected(request('sort') === 'price')>Giá</option>
                    <option value="students" @selected(request('sort') === 'students')>Học viên</option>
                    <option value="lessons" @selected(request('sort') === 'lessons')>Bài học</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs uppercase tracking-[0.25em] text-slate-500">Thứ tự</label>
                <select name="direction" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
                    <option value="desc" @selected(request('direction', 'desc') === 'desc')>Giảm dần</option>
                    <option value="asc" @selected(request('direction') === 'asc')>Tăng dần</option>
                </select>
            </div>
            <div class="flex flex-wrap gap-3 xl:col-span-6">
                <button type="submit" class="rounded-full bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">Áp dụng bộ lọc</button>
                <a href="{{ route('courses.index') }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Đặt lại</a>
                <a href="{{ route('courses.create') }}" class="rounded-full border border-blue-200 bg-blue-50 px-5 py-3 font-semibold text-blue-700 transition hover:bg-blue-100">Thêm khóa học</a>
            </div>
        </form>
    </div>

    <x-table title="Danh sách khóa học">
        <x-slot:header>
            <th class="px-5 py-4">Khóa học</th>
            <th class="px-5 py-4">Giá</th>
            <th class="px-5 py-4">Bài học</th>
            <th class="px-5 py-4">Học viên</th>
            <th class="px-5 py-4">Trạng thái</th>
            <th class="px-5 py-4 text-right">Thao tác</th>
        </x-slot:header>

        @forelse ($courses as $course)
            <tr class="{{ $course->trashed() ? 'bg-slate-50' : '' }}">
                <td class="px-5 py-4">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="h-16 w-16 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                            @if ($course->image_url)
                                <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0">
                            <a href="{{ route('courses.show', $course) }}" class="block break-words text-base font-semibold text-slate-900 hover:text-blue-700">{{ $course->name }}</a>
                            <p class="mt-1 break-words text-xs text-slate-500">{{ $course->slug }}</p>
                            @if ($course->trashed())
                                <p class="mt-1 text-xs text-slate-500">Đã xóa mềm</p>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 font-medium whitespace-nowrap text-slate-900">{{ $course->formatted_price }}</td>
                <td class="px-5 py-4">{{ $course->lessons_count }}</td>
                <td class="px-5 py-4">{{ $course->enrollments_count }}</td>
                <td class="px-5 py-4"><x-status-badge :status="$course->status" :trashed="$course->trashed()" /></td>
                <td class="px-5 py-4 text-right">
                    <div class="inline-flex flex-wrap justify-end gap-2">
                        <a href="{{ route('courses.show', $course) }}" class="rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:border-blue-200 hover:text-blue-700">Xem</a>
                        <a href="{{ route('courses.edit', $course) }}" class="rounded-full border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">Sửa</a>

                        @if ($course->trashed())
                            <form method="POST" action="{{ route('courses.restore', $course->slug) }}">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">Khôi phục</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Chuyển khóa học này vào thùng rác?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-full border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">Xóa</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-10 text-center text-slate-500">Chưa tìm thấy khóa học nào.</td>
            </tr>
        @endforelse
    </x-table>

    @if ($courses->count())
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-500">
            <p>
                Đang hiển thị {{ $courses->firstItem() }}-{{ $courses->lastItem() }} trên {{ number_format($courses->total()) }} khóa học.
            </p>
            <p>
                Trang {{ $courses->currentPage() }} / {{ $courses->lastPage() }}
            </p>
        </div>
    @endif

    <div class="mt-6">
        {{ $courses->links() }}
    </div>
@endsection