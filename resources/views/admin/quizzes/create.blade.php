@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl">
        <h1 class="font-display text-2xl font-semibold">Tambah Quiz</h1>
        <p class="text-sm text-slate-500">Course: {{ $course->title }}</p>

        <form method="POST" action="{{ route('admin.courses.quizzes.store', $course) }}" class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label class="text-sm font-semibold">Judul</label>
                <input name="title" value="{{ old('title') }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold">Limit Waktu (menit)</label>
                    <input name="time_limit" type="number" value="{{ old('time_limit') }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-semibold">Attempt</label>
                    <input name="attempts" type="number" value="{{ old('attempts', 1) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                <a href="{{ route('admin.courses.quizzes.index', $course) }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </div>
@endsection
