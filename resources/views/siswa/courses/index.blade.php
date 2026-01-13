@extends('layouts.siswa')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Course Saya</h1>
            <p class="text-sm text-slate-500">Pilih course untuk mulai belajar.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 md:grid-cols-2">
        @foreach ($courses as $course)
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $course->schoolClass?->name }}</p>
                        <h2 class="font-display text-lg font-semibold">{{ $course->title }}</h2>
                        <p class="text-sm text-slate-500">{{ $course->subject?->name }} · {{ $course->teacher?->name }}</p>
                    </div>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">{{ $course->modules_count }} Modul</span>
                </div>
                <div class="mt-4">
                    <x-progress-bar :value="$course->modules_count" :max="10" />
                </div>
                <a href="{{ route('siswa.courses.show', $course) }}" class="mt-4 inline-flex rounded-2xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">
                    Lihat Detail
                </a>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $courses->links() }}</div>
@endsection
