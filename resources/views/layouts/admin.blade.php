<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Administrator') &middot; {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                <img src="{{ asset('images/lambang-kabupaten-kediri.svg') }}" alt="Lambang Kabupaten Kediri" class="h-10 w-auto flex-none">
                <span class="flex min-w-0 flex-col leading-tight">
                    <span class="truncate text-sm font-semibold tracking-tight">Bagian Kesejahteraan Rakyat</span>
                    <span class="truncate text-[10px] font-medium uppercase tracking-[0.16em] text-slate-400">Pemerintah Kabupaten Kediri</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                <a
                    href="{{ route('admin.dashboard') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-medium transition',
                        'bg-emerald-50 text-emerald-700' => request()->routeIs('admin.dashboard'),
                        'text-slate-500 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.dashboard'),
                    ])
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.lembaga.index') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-medium transition',
                        'bg-emerald-50 text-emerald-700' => request()->routeIs('admin.lembaga.*'),
                        'text-slate-500 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.lembaga.*'),
                    ])
                >
                    Data Lembaga
                </a>
            </nav>

            <div class="flex items-center gap-3 sm:gap-5">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ auth()->user()->username }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <div class="border-t border-slate-100 md:hidden">
            <nav class="mx-auto flex w-full max-w-7xl items-center gap-1 px-4 py-2 sm:px-6 lg:px-8">
                <a
                    href="{{ route('admin.dashboard') }}"
                    @class([
                        'rounded-lg px-3 py-1.5 text-xs font-medium transition',
                        'bg-emerald-50 text-emerald-700' => request()->routeIs('admin.dashboard'),
                        'text-slate-500 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.dashboard'),
                    ])
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.lembaga.index') }}"
                    @class([
                        'rounded-lg px-3 py-1.5 text-xs font-medium transition',
                        'bg-emerald-50 text-emerald-700' => request()->routeIs('admin.lembaga.*'),
                        'text-slate-500 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs('admin.lembaga.*'),
                    ])
                >
                    Data Lembaga
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
