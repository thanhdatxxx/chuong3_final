@props(['status' => 'draft', 'trashed' => false])

@php
    $classes = match ($status) {
        'published' => 'border-blue-200 bg-blue-50 text-blue-700',
        default => 'border-amber-200 bg-amber-50 text-amber-700',
    };

    if ($trashed) {
        $classes = 'border-slate-200 bg-slate-100 text-slate-500';
    }
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex min-h-8 min-w-[7.25rem] shrink-0 items-center justify-center whitespace-nowrap rounded-full border px-3.5 py-2 text-center text-[10px] font-semibold uppercase leading-none tracking-[0.16em] sm:text-xs ' . $classes]) }}>
    {{ $trashed ? 'Đã xóa' : ($status === 'published' ? 'Đã xuất bản' : 'Bản nháp') }}
</span>