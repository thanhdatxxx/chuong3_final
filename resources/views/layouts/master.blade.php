<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Hệ thống quản lý khóa học'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script>
            tailwind = {
                config: {
                    theme: {
                        extend: {
                            fontFamily: {
                                sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            },
                        },
                    },
                },
            };
        </script>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            html {
                scroll-behavior: smooth;
            }

            body {
                font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
                background: #eef4fb;
                color: #0f172a;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            ::selection {
                background: rgba(59, 130, 246, 0.18);
                color: #0f172a;
            }
        </style>
    @endif
    <style>
        body {
            overflow-x: hidden;
        }
    </style>
</head>
<body class="min-h-screen bg-[#eef4fb] text-slate-900 antialiased">
    @php
        $navigation = [
            ['label' => 'Trang chủ', 'route' => 'dashboard', 'patterns' => ['dashboard']],
            ['label' => 'Khóa học', 'route' => 'courses.index', 'patterns' => ['courses.*']],
            ['label' => 'Bài học', 'route' => 'lessons.index', 'patterns' => ['lessons.*', 'courses.lessons.*']],
            ['label' => 'Đăng ký', 'route' => 'enrollments.index', 'patterns' => ['enrollments.*']],
        ];
    @endphp

    <div class="relative min-h-screen">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-[radial-gradient(circle_at_top_left,_rgba(59,130,246,0.18),_transparent_45%),radial-gradient(circle_at_top_right,_rgba(14,165,233,0.14),_transparent_35%)]"></div>
        <div class="pointer-events-none absolute left-1/2 top-10 h-72 w-72 -translate-x-1/2 rounded-full bg-sky-200/30 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-screen max-w-[1280px] flex-col px-4 py-4 sm:px-6 lg:px-8 lg:py-6">
            <header data-sticky-header class="sticky top-3 z-30 rounded-[2rem] border border-white/80 bg-white/90 px-5 py-4 shadow-[0_24px_80px_rgba(30,64,175,0.08)] backdrop-blur-xl transition-all duration-300 ease-out lg:top-4">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[linear-gradient(135deg,_#2563eb_0%,_#0ea5e9_100%)] text-lg font-extrabold text-white shadow-lg shadow-blue-500/25">PM</span>
                        <span>
                            <span class="block text-lg font-semibold text-slate-900">Quản lý khóa học</span>
                            <span class="block text-sm text-slate-500">Hệ thống quản lý khóa học và ghi danh</span>
                        </span>
                    </a>

                    <nav class="flex flex-wrap gap-3">
                        @foreach ($navigation as $item)
                            @php
                                $isActive = collect($item['patterns'])->contains(fn ($pattern) => request()->routeIs($pattern));
                            @endphp
                            <a href="{{ route($item['route']) }}" class="inline-flex items-center rounded-full border px-5 py-3 text-sm font-semibold transition {{ $isActive ? 'border-blue-200 bg-blue-50 text-blue-700 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-blue-200 hover:bg-white hover:text-blue-700' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </header>

            <main class="mt-4 flex-1 rounded-[2rem] border border-white/80 bg-white/90 p-4 shadow-[0_24px_80px_rgba(30,64,175,0.08)] backdrop-blur-xl sm:p-6 lg:p-8">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const header = document.querySelector('[data-sticky-header]');

            if (!header) {
                return;
            }

            const normalShadow = 'shadow-[0_24px_80px_rgba(30,64,175,0.08)]';
            const scrolledShadow = 'shadow-[0_28px_90px_rgba(30,64,175,0.14)]';
            const normalBorder = 'border-white/80';
            const scrolledBorder = 'border-blue-100';

            const updateHeaderState = () => {
                const scrolled = window.scrollY > 12;

                header.classList.toggle(normalShadow, !scrolled);
                header.classList.toggle(scrolledShadow, scrolled);
                header.classList.toggle(normalBorder, !scrolled);
                header.classList.toggle(scrolledBorder, scrolled);
                header.classList.toggle('scale-[0.995]', scrolled);
            };

            updateHeaderState();
            window.addEventListener('scroll', updateHeaderState, { passive: true });
        })();
    </script>
</body>
</html>