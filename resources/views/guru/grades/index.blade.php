@extends('layouts.guru')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Kelola Nilai</h1>
            <p class="text-sm text-slate-500">Pilih course untuk input nilai.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @foreach ($courses as $course)
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <h2 class="font-display text-lg font-semibold">{{ $course->title }}</h2>
                <p class="text-sm text-slate-500">{{ $course->schoolClass?->name }} · {{ $course->subject?->name }}</p>
                <a href="{{ route('guru.courses.grades.edit', $course) }}" class="mt-4 inline-flex rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">
                    Input Nilai
                </a>
            </div>
        @endforeach
    </div>
@endsection
