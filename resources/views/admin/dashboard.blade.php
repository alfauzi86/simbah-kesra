@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex min-h-[60vh] items-center justify-center">
        <div class="w-full max-w-2xl rounded-2xl border-2 border-dashed border-slate-300 bg-white/60 px-6 py-16 text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 p-2 ring-1 ring-emerald-100">
                <img src="{{ asset('images/lambang-kabupaten-kediri.svg') }}" alt="Lambang Kabupaten Kediri" class="h-full w-auto">
            </span>
            <h1 class="mt-4 text-base font-semibold text-slate-700">Halaman administrator</h1>
            <p class="mt-1 text-sm text-slate-400">Belum ada konten. Fitur akan ditambahkan di sini.</p>
        </div>
    </div>
@endsection
