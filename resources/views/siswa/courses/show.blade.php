@extends('layouts.siswa')

@section('content')
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $course->schoolClass?->name }}</p>
                <h1 class="font-display text-2xl font-semibold">{{ $course->title }}</h1>
                <p class="text-sm text-slate-500">{{ $course->subject?->name }} · {{ $course->teacher?->name }}</p>
            </div>
            <div class="w-48">
                <x-progress-bar :value="$course->modules->count()" :max="10" />
            </div>
        </div>
        <p class="mt-4 text-sm text-slate-600">{{ $course->description }}</p>
    </div>

    <div class="mt-6 grid gap-4">
        @foreach ($course->modules as $module)
            <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $module->type }}</p>
                        <h2 class="font-display text-lg font-semibold">{{ $module->title }}</h2>
                    </div>
                    @if ($module->type === 'quiz')
                        @if ($course->quizzes->isNotEmpty())
                            <a href="{{ route('siswa.quizzes.start', $course->quizzes->first()) }}" class="rounded-2xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Mulai Quiz</a>
                        @else
                            <span class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-400">Quiz belum tersedia</span>
                        @endif
                    @else
                        <a href="{{ route('siswa.modules.show', $module) }}" class="rounded-2xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-600">Buka Modul</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
