@php
    $lesson = $lesson ?? null;
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if (! empty($method) && $method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Tiêu đề</label>
            <input name="title" value="{{ old('title', $lesson->title ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Thứ tự</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $lesson->sort_order ?? 0) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Liên kết video</label>
        <input name="video_url" value="{{ old('video_url', $lesson->video_url ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none" placeholder="https://example.com/video">
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Nội dung</label>
        <textarea name="content" rows="8" class="w-full rounded-[1.75rem] border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">{{ old('content', $lesson->content ?? '') }}</textarea>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-full bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">Lưu bài học</button>
        <a href="{{ route('courses.lessons.index', $course) }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Quay lại</a>
    </div>
</form>