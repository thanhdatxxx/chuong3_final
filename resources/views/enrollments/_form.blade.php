<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf

    <div class="grid gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-slate-700">Khóa học</label>
            <select name="course_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
                <option value="">Chọn một khóa học</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }} - {{ $course->formatted_price }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Tên học viên</label>
            <input name="student_name" value="{{ old('student_name') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Email học viên</label>
            <input type="email" name="student_email" value="{{ old('student_email') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-300 focus:outline-none">
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-full bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-500">Ghi danh</button>
        <a href="{{ route('enrollments.index') }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">Quay lại</a>
    </div>
</form>