@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="mb-8 flex items-center gap-3 lg:hidden">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 p-2 ring-1 ring-emerald-100">
            <img src="{{ asset('images/lambang-kabupaten-kediri.svg') }}" alt="Lambang Kabupaten Kediri" class="h-full w-auto">
        </span>
        <span class="flex flex-col leading-tight">
            <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald-600">Pemerintah Kabupaten Kediri</span>
            <span class="text-xs font-semibold text-slate-600">Bagian Kesejahteraan Rakyat</span>
            <span class="text-lg font-semibold tracking-tight text-slate-900">Simbah Kesra</span>
        </span>
    </div>

    <div class="mb-8">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Selamat datang</h1>
        <p class="mt-2 text-sm text-slate-500">Masuk ke portal administrator</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <svg class="mt-0.5 h-4 w-4 flex-none" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <div>
                <p class="font-semibold">Login gagal</p>
                <p class="mt-0.5 text-rose-600">{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5" data-login-form>
        @csrf

        <div>
            <label for="username" class="mb-2 block text-sm font-medium text-slate-700">Username</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.465 14.493a1.23 1.23 0 0 0 .41 1.412A9.957 9.957 0 0 0 10 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 0 0-13.074.003Z" />
                    </svg>
                </span>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username"
                    class="block w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-10 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 @error('username') border-rose-400 @enderror"
                >
            </div>
            @error('username')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                    </svg>
                </span>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="block w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-10 pr-11 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 @error('password') border-rose-400 @enderror"
                    data-password-input
                >
                <button
                    type="button"
                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-xl text-slate-400 transition hover:text-slate-600 focus:outline-none focus-visible:text-emerald-600"
                    aria-label="Tampilkan password"
                    aria-pressed="false"
                    data-password-toggle
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-icon-eye>
                        <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                        <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd" />
                    </svg>
                    <svg class="hidden h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-icon-eye-off>
                        <path fill-rule="evenodd" d="M3.28 2.22a.75.75 0 0 0-1.06 1.06l14.5 14.5a.75.75 0 1 0 1.06-1.06l-1.745-1.745a10.029 10.029 0 0 0 3.3-4.38 1.651 1.651 0 0 0 0-1.185A10.004 10.004 0 0 0 9.999 3a9.956 9.956 0 0 0-4.744 1.194L3.28 2.22ZM7.752 6.69l1.092 1.092a2.5 2.5 0 0 1 3.374 3.373l1.091 1.092a4 4 0 0 0-5.557-5.557Z" clip-rule="evenodd" />
                        <path d="m10.748 13.93 2.523 2.523a9.987 9.987 0 0 1-3.27.547c-4.258 0-7.894-2.66-9.337-6.41a1.651 1.651 0 0 1 0-1.186A10.007 10.007 0 0 1 2.839 6.02L6.07 9.252a4 4 0 0 0 4.678 4.678Z" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember" class="flex cursor-pointer select-none items-center gap-2.5 text-sm text-slate-600">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    class="h-4 w-4 rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500"
                >
                Ingat saya
            </label>

            <span class="flex items-center gap-1.5 text-xs text-slate-400">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                </svg>
                Akses aman
            </span>
        </div>

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 disabled:cursor-wait disabled:opacity-80"
            data-submit-button
        >
            <svg class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true" data-submit-spinner>
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
            </svg>
            <span data-submit-label>Masuk</span>
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-submit-arrow>
                <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
            </svg>
        </button>
    </form>

    <p class="mt-8 text-center text-xs leading-relaxed text-slate-400">
        Belum memiliki akses? Hubungi administrator Simbah Kesra.
    </p>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.querySelector('[data-password-input]');
            const toggle = document.querySelector('[data-password-toggle]');
            const eye = toggle?.querySelector('[data-icon-eye]');
            const eyeOff = toggle?.querySelector('[data-icon-eye-off]');

            if (input && toggle) {
                toggle.addEventListener('click', () => {
                    const isVisible = input.type === 'text';

                    input.type = isVisible ? 'password' : 'text';
                    toggle.setAttribute('aria-pressed', String(!isVisible));
                    toggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
                    eye?.classList.toggle('hidden', !isVisible);
                    eyeOff?.classList.toggle('hidden', isVisible);
                });
            }

            const form = document.querySelector('[data-login-form]');
            const button = form?.querySelector('[data-submit-button]');
            const label = form?.querySelector('[data-submit-label]');
            const spinner = form?.querySelector('[data-submit-spinner]');
            const arrow = form?.querySelector('[data-submit-arrow]');

            if (!form || !button) {
                return;
            }

            form.addEventListener('submit', () => {
                button.disabled = true;
                label.textContent = 'Memproses...';
                spinner?.classList.remove('hidden');
                arrow?.classList.add('hidden');
            });

            window.addEventListener('pageshow', () => {
                button.disabled = false;
                label.textContent = 'Masuk';
                spinner?.classList.add('hidden');
                arrow?.classList.remove('hidden');
            });
        });
    </script>
@endpush
