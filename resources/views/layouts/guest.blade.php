<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') &middot; {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-8 sm:px-6 lg:px-8">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_15%_15%,_rgba(16,185,129,0.12),_transparent_42%),radial-gradient(circle_at_85%_85%,_rgba(13,148,136,0.1),_transparent_45%)]"></div>
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(to_right,_rgba(15,23,42,0.045)_1px,_transparent_1px),linear-gradient(to_bottom,_rgba(15,23,42,0.045)_1px,_transparent_1px)] bg-[size:64px_64px] [mask-image:radial-gradient(ellipse_at_center,_black_30%,_transparent_75%)]"></div>

        <main class="w-full max-w-5xl">
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-2xl shadow-slate-900/10 lg:grid lg:grid-cols-[1.05fr_1fr]">
                <aside class="relative hidden overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 px-10 py-12 lg:flex lg:flex-col lg:justify-between">
                    <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-teal-300/20 blur-3xl"></div>

                    <div class="relative flex items-center gap-3">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-2 shadow-lg shadow-emerald-950/20">
                            <img src="{{ asset('images/lambang-kabupaten-kediri.svg') }}" alt="Lambang Kabupaten Kediri" class="h-full w-auto">
                        </span>
                        <span class="flex flex-col leading-tight">
                            <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald-100/80">Pemerintah Kabupaten Kediri</span>
                            <span class="text-sm font-semibold text-white">Bagian Kesejahteraan Rakyat</span>
                        </span>
                    </div>

                    <div class="relative mt-12">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-emerald-200/80">Sistem Informasi</p>
                        <h1 class="mt-3 text-4xl font-semibold tracking-tight text-white">Simbah Kesra</h1>
                        <p class="mt-4 max-w-sm text-sm leading-relaxed text-emerald-50/80">
                            Portal pengelolaan data bantuan hibah Bagian Kesejahteraan Rakyat Pemerintah Kabupaten Kediri yang cepat, rapi, dan terpusat.
                        </p>

                        <ul class="mt-8 space-y-3 text-sm text-emerald-50/90">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-white/15">
                                    <svg class="h-3 w-3 text-white" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.29a1 1 0 0 1-1.42 0L4.29 10.2a1 1 0 1 1 1.42-1.41l3.09 3.1 6.49-6.58a1 1 0 0 1 1.414-.02Z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                <span>Kelola data penerima bantuan secara terpusat</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-white/15">
                                    <svg class="h-3 w-3 text-white" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.29a1 1 0 0 1-1.42 0L4.29 10.2a1 1 0 1 1 1.42-1.41l3.09 3.1 6.49-6.58a1 1 0 0 1 1.414-.02Z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                <span>Pantau penyaluran hibah dengan mudah</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-white/15">
                                    <svg class="h-3 w-3 text-white" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.29a1 1 0 0 1-1.42 0L4.29 10.2a1 1 0 1 1 1.42-1.41l3.09 3.1 6.49-6.58a1 1 0 0 1 1.414-.02Z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                <span>Akses aman khusus administrator</span>
                            </li>
                        </ul>
                    </div>

                    <p class="relative mt-12 text-xs text-emerald-200/70">Simbah Kesra &middot; {{ date('Y') }}</p>
                </aside>

                <section class="px-6 py-10 sm:px-10 lg:px-12 lg:py-14">
                    @yield('content')
                </section>
            </div>

            <footer class="mt-6 flex flex-col items-center justify-between gap-2 px-1 text-xs text-slate-400 sm:flex-row">
                <p>&copy; {{ date('Y') }} Bagian Kesejahteraan Rakyat Pemerintah Kabupaten Kediri</p>
                <p class="flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Hak akses terbatas untuk administrator
                </p>
            </footer>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
