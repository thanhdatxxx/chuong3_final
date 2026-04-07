@extends('layouts.master')

@section('title', 'Đăng ký')
@section('page-title', 'Đăng ký')

@section('content')
    <div class="mb-6 rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
        <form method="GET" class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="w-full max-w-md">
                <label class="mb-2 block text-xs uppercase tracking-[0.25em] text-slate-500">Lọc theo khóa học</label>
                <select name="course_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
                    <option value="">Tất cả khóa học</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) $selectedCourseId === (string) $course->id)>{{ $course->name }} ({{ $course->enrollments_count }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-full bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">Lọc</button>
                <a href="{{ route('enrollments.create') }}" class="rounded-full border border-blue-200 bg-blue-50 px-5 py-3 font-semibold text-blue-700 transition hover:bg-blue-100">Ghi danh học viên</a>
            </div>
        </form>

        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-[2rem] border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Tổng học viên</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalStudents) }}</p>
            </div>
            <div class="rounded-[2rem] border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Số ghi danh</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($enrollments->total()) }}</p>
            </div>
            <div class="rounded-[2rem] border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Bộ lọc hiện tại</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $selectedCourseId ? 'Khóa học đã chọn' : 'Tất cả khóa học' }}</p>
            </div>
        </div>
    </div>

    <x-table title="Danh sách ghi danh">
        <x-slot:header>
            <th class="px-5 py-4">Khóa học</th>
            <th class="px-5 py-4">Học viên</th>
            <th class="px-5 py-4">Học phí</th>
            <th class="px-5 py-4">Ngày ghi danh</th>
        </x-slot:header>

        @forelse ($enrollments as $enrollment)
            <tr>
                <td class="px-5 py-4">
                    <a href="{{ route('courses.show', $enrollment->course) }}" class="block break-words font-semibold text-slate-900 hover:text-blue-700">{{ $enrollment->course->name }}</a>
                </td>
                <td class="px-5 py-4">
                    <div class="min-w-0">
                        <div class="break-words font-semibold text-slate-900">{{ $enrollment->student->name }}</div>
                        <div class="mt-1 break-words text-sm text-slate-500">{{ $enrollment->student->email }}</div>
                    </div>
                </td>
                <td class="px-5 py-4 whitespace-nowrap font-semibold text-blue-700">{{ number_format($enrollment->amount, 0, ',', '.') . "\u{00A0}" . 'đ' }}</td>
                <td class="px-5 py-4 text-slate-500">{{ optional($enrollment->enrolled_at)->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-5 py-10 text-center text-slate-500">Chưa có ghi danh nào.</td>
            </tr>
        @endforelse
    </x-table>

    @if ($enrollments->count())
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-500">
            <p>
                Đang hiển thị {{ $enrollments->firstItem() }}-{{ $enrollments->lastItem() }} trên {{ number_format($enrollments->total()) }} ghi danh.
            </p>
            <p>
                Trang {{ $enrollments->currentPage() }} / {{ $enrollments->lastPage() }}
            </p>
        </div>
    @endif

    <div class="mt-6">
        {{ $enrollments->links() }}
    </div>
@endsection