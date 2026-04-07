@php
    $course = $course ?? null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if (! empty($method) && $method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Tên khóa học</label>
            <input name="name" value="{{ old('name', $course->name ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-300 focus:outline-none" placeholder="Laravel cho người mới bắt đầu">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Học phí</label>
            <input type="number" name="price" min="0" value="{{ old('price', $course->price ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-300 focus:outline-none" placeholder="500000">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Trạng thái</label>
            <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
                <option value="draft" @selected(old('status', $course->status ?? 'draft') === 'draft')>Bản nháp</option>
                <option value="published" @selected(old('status', $course->status ?? '') === 'published')>Đã xuất bản</option>
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Ảnh minh họa</label>
            <input type="file" name="image" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:font-semibold file:text-white">
            @if ($course?->image_url)
                <p class="mt-2 text-xs text-slate-500">Ảnh hiện tại đang lưu tại {{ $course->image_path }}</p>
            @endif
        </div>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700">Mô tả</label>
        <textarea name="description" rows="7" class="w-full rounded-[1.75rem] border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-300 focus:outline-none" placeholder="Mô tả ngắn về khóa học">{{ old('description', $course->description ?? '') }}</textarea>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-full bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">Lưu khóa học</button>
        <a href="{{ route('courses.index') }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Quay lại danh sách</a>
    </div>
</form>