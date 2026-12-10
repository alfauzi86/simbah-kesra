@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="mb-8 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500 text-xl font-bold tracking-tight text-white shadow-lg shadow-emerald-500/30">
            SK
        </span>
        <h1 class="mt-5 text-2xl font-semibold tracking-tight text-white">Simbah Kesra</h1>
        <p class="mt-2 text-sm text-slate-400">Masuk ke portal administrator</p>
    </div>

    <div class="rounded-2xl border border-white/10 bg-white p-6 text-slate-900 shadow-2xl shadow-black/40 sm:p-8">
        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <p class="font-semibold">Login gagal</p>
                <p class="mt-1">{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username"
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 @error('username') border-rose-400 @enderror"
                >
                @error('username')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 @error('password') border-rose-400 @enderror"
                >
                @error('password')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember" class="flex items-center gap-3 text-sm text-slate-600">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                >
                Ingat saya
            </label>

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
            >
                Masuk
            </button>
        </form>
    </div>

    <p class="mt-6 text-center text-xs text-slate-500">&copy; {{ date('Y') }} Simbah Kesra. Hak akses terbatas.</p>
@endsection
