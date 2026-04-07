@props(['title' => null])

<div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
    @if ($title)
        <div class="border-b border-slate-200 px-5 py-4">
            <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-500">{{ $title }}</h3>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full table-auto divide-y divide-slate-200 text-left text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs uppercase tracking-[0.25em] text-slate-500">
                <tr>{{ $header }}</tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">{{ $slot }}</tbody>
        </table>
    </div>
</div>