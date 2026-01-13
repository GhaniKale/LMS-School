@extends('layouts.guru')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Course Saya</h1>
            <p class="text-sm text-slate-500">Course yang Anda ajar.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 md:grid-cols-2">
        @foreach ($courses as $course)
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $course->schoolClass?->name }}</p>
                        <h2 class="font-display text-lg font-semibold">{{ $course->title }}</h2>
                        <p class="text-sm text-slate-500">{{ $course->subject?->name }}</p>
                    </div>
                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-600">{{ $course->academicYear?->name }}</span>
                </div>
                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <a href="{{ route('guru.courses.modules.index', $course) }}" class="rounded-xl border border-indigo-200 px-3 py-2 text-indigo-600">Modul</a>
                    <a href="{{ route('guru.courses.quizzes.index', $course) }}" class="rounded-xl border border-purple-200 px-3 py-2 text-purple-600">Quiz</a>
                    <a href="{{ route('guru.courses.grades.edit', $course) }}" class="rounded-xl border border-emerald-200 px-3 py-2 text-emerald-600">Nilai</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $courses->links() }}</div>
@endsection
