@extends('layouts.master')

@section('title', 'Bảng điều khiển')
@section('page-title', 'Bảng điều khiển')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[1.35fr_0.9fr]">
        <section class="min-w-0 overflow-hidden rounded-[2rem] border border-slate-200 bg-gradient-to-br from-white via-white to-sky-50/70 p-6 shadow-[0_24px_80px_rgba(30,64,175,0.08)] sm:p-8">
            <span class="inline-flex rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">Bảng điều khiển</span>
            <h3 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Quản lý khóa học</h3>
            <p class="mt-4 max-w-2xl text-lg leading-8 text-slate-500">Theo dõi khóa học.</p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('courses.create') }}" class="inline-flex items-center rounded-full bg-blue-600 px-6 py-3 font-semibold text-white shadow-lg shadow-blue-500/20 transition hover:bg-blue-500">+ Thêm khóa học</a>
                <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-6 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Xem danh sách</a>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2">
            <div class="min-w-0 overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Tổng khóa học</p>
                <p class="mt-3 text-3xl font-bold leading-none tracking-tight text-slate-900">{{ number_format($totalCourses) }}</p>
                <p class="mt-2 text-sm text-slate-500">Hiển thị toàn bộ dữ liệu đang có trong hệ thống.</p>
            </div>
            <div class="min-w-0 overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Tổng học viên</p>
                <p class="mt-3 text-3xl font-bold leading-none tracking-tight text-slate-900">{{ number_format($totalStudents) }}</p>
                <p class="mt-2 text-sm text-slate-500">Thống kê số học viên đã tham gia.</p>
            </div>
            <div class="min-w-0 overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Tổng doanh thu</p>
                <p class="mt-3 whitespace-nowrap text-[clamp(0.88rem,1.5vw,1.2rem)] font-bold leading-none tracking-tight tabular-nums text-slate-900">{{ number_format($totalRevenue, 0, ',', '.') . "\u{00A0}" . 'đ' }}</p>
                <p class="mt-2 text-sm text-slate-500">Tổng số tiền ghi nhận từ các ghi danh.</p>
            </div>
            <div class="min-w-0 overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Khóa học nổi bật</p>
                <p class="mt-3 line-clamp-3 break-words text-xl font-bold leading-tight text-slate-900 sm:text-2xl">{{ $topCourse?->name ?? 'Chưa có dữ liệu' }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $topCourse?->enrollments_count ?? 0 }} lượt ghi danh</p>
            </div>
        </section>
    </div>

    <div class="mt-6">
        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">8 khóa học mới nhất</h3>
                    <p class="text-sm text-slate-500">Danh sách cập nhật gần đây kèm số lượng bài học và ghi danh.</p>
                </div>
                <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-600">Xem tất cả</a>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @forelse ($recentCourses as $course)
                    <x-course-card :course="$course" />
                @empty
                    <div class="rounded-[2rem] border border-dashed border-slate-200 bg-white p-6 text-slate-500 md:col-span-2 xl:col-span-4">Chưa có khóa học nào.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection