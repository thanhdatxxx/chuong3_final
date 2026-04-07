@extends('layouts.master')

@section('title', $course->name)
@section('page-title', $course->name)

@section('content')
    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
        <div class="grid gap-0 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="p-6 lg:p-8">
                <div class="flex flex-wrap items-center gap-3">
                    <x-status-badge :status="$course->status" :trashed="$course->trashed()" />
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $course->slug }}</span>
                </div>

                <h3 class="mt-4 break-words text-3xl font-bold text-slate-900">{{ $course->name }}</h3>
                <p class="mt-3 max-w-3xl break-words text-sm leading-7 text-slate-600">{{ $course->description ?? 'Chưa có mô tả cho khóa học này.' }}</p>

                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Giá</p>
                        <p class="mt-1 whitespace-nowrap text-lg font-semibold text-slate-900">{{ $course->formatted_price }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Bài học</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900">{{ $course->lessons_count }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Học viên</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900">{{ $course->enrollments_count }}</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('courses.edit', $course) }}" class="rounded-full bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">Sửa</a>
                    <a href="{{ route('courses.lessons.index', $course) }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Quản lý bài học</a>
                    <a href="{{ route('enrollments.index', ['course_id' => $course->id]) }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Xem ghi danh</a>
                </div>
            </div>

            <div class="border-t border-slate-200 bg-[linear-gradient(135deg,_rgba(37,99,235,0.12)_0%,_rgba(14,165,233,0.08)_55%,_rgba(191,219,254,0.24)_100%)] p-6 lg:border-l lg:border-t-0 lg:p-8">
                @if ($course->image_url)
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="h-72 w-full rounded-3xl object-cover shadow-2xl shadow-blue-500/10">
                @else
                    <div class="flex h-72 items-center justify-center rounded-3xl border border-dashed border-slate-200 bg-white text-slate-500">
                        Chưa có ảnh minh họa
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Bài học</h3>
                    <p class="text-sm text-slate-500">Được sắp xếp theo thứ tự.</p>
                </div>
                <a href="{{ route('courses.lessons.create', $course) }}" class="rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">Thêm bài học</a>
            </div>

            <div class="space-y-3">
                @forelse ($course->lessons as $lesson)
                    <article class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_18px_50px_rgba(30,64,175,0.06)]">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Thứ tự {{ $lesson->sort_order }}</p>
                                <h4 class="mt-1 break-words text-lg font-semibold text-slate-900">{{ $lesson->title }}</h4>
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $lesson->content }}</p>
                            </div>
                            <div class="flex flex-col gap-2 text-xs">
                                <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="rounded-full border border-slate-200 bg-white px-3 py-2 text-center font-semibold text-slate-700 hover:border-blue-200 hover:text-blue-700">Sửa</a>
                                <form method="POST" action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" onsubmit="return confirm('Xóa bài học này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-full rounded-full border border-rose-200 bg-rose-50 px-3 py-2 font-semibold text-rose-700 hover:bg-rose-100">Xóa</button>
                                </form>
                            </div>
                        </div>
                        @if ($lesson->video_url)
                            <a href="{{ $lesson->video_url }}" target="_blank" class="mt-3 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-600">Mở liên kết video</a>
                        @endif
                    </article>
                @empty
                    <div class="rounded-[2rem] border border-dashed border-slate-200 bg-white p-6 text-slate-500">Chưa có bài học nào.</div>
                @endforelse
            </div>
        </section>

        <section>
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-slate-900">Học viên đã ghi danh</h3>
                <p class="text-sm text-slate-500">{{ $course->enrollments_count }} học viên đã tham gia.</p>
            </div>

            <div class="space-y-3">
                @forelse ($course->enrollments as $enrollment)
                    <div class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_18px_50px_rgba(30,64,175,0.06)]">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="break-words text-lg font-semibold text-slate-900">{{ $enrollment->student->name }}</p>
                                <p class="mt-1 break-words text-sm text-slate-500">{{ $enrollment->student->email }}</p>
                            </div>
                            <div class="text-right">
                                <p class="whitespace-nowrap text-sm font-semibold text-blue-700">{{ number_format($enrollment->amount, 0, ',', '.') . "\u{00A0}" . 'đ' }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ optional($enrollment->enrolled_at)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[2rem] border border-dashed border-slate-200 bg-white p-6 text-slate-500">Chưa có học viên nào.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection