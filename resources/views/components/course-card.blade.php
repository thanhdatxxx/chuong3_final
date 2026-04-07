@props(['course'])

@php
    $statusLabel = $course->trashed() ? 'Đã xóa' : ($course->status === 'published' ? 'Đã xuất bản' : 'Bản nháp');
@endphp

<article class="group min-w-0 overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_80px_rgba(30,64,175,0.08)] transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-[0_30px_90px_rgba(30,64,175,0.12)]">
    <div class="relative h-40 overflow-hidden bg-[linear-gradient(135deg,_rgba(37,99,235,0.12)_0%,_rgba(14,165,233,0.10)_55%,_rgba(191,219,254,0.28)_100%)]">
        @if ($course->image_url)
            <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="h-full w-full object-cover opacity-90 transition duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full items-end justify-between p-5 text-slate-900">
                <div class="min-w-0">
                    <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Khóa học</p>
                    <h3 class="mt-2 line-clamp-2 break-words text-xl font-bold leading-snug">{{ $course->name }}</h3>
                </div>
                <x-status-badge :status="$course->status" :trashed="$course->trashed()" class="bg-white/85 backdrop-blur" />
            </div>
        @endif
    </div>

    <div class="space-y-4 p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">{{ $statusLabel }}</p>
                <h3 class="mt-1 line-clamp-2 break-words text-lg font-semibold leading-snug text-slate-900">{{ $course->name }}</h3>
            </div>
            <x-status-badge :status="$course->status" :trashed="$course->trashed()" />
        </div>

        <div class="grid grid-cols-2 gap-3 text-sm text-slate-600">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Giá</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $course->formatted_price }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Học viên</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $course->enrollments_count ?? $course->enrollments->count() }}</p>
            </div>
        </div>

        <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 transition hover:text-blue-600">
            Xem chi tiết
            <span aria-hidden="true">→</span>
        </a>
    </div>
</article>