@props(['title' => null, 'description' => null])

<section class="rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_80px_rgba(30,64,175,0.08)]">
    @if ($title || $description)
        <div class="border-b border-slate-200 px-6 py-5">
            @if ($title)
                <h3 class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
            @endif
            @if ($description)
                <p class="mt-1 text-sm leading-6 text-slate-500">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>
</section>