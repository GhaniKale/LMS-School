@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl">
        <h1 class="font-display text-2xl font-semibold">Tambah Modul</h1>
        <p class="text-sm text-slate-500">Course: {{ $course->title }}</p>

        <form method="POST" action="{{ route('admin.courses.modules.store', $course) }}" class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label class="text-sm font-semibold">Judul</label>
                <input name="title" value="{{ old('title') }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <label class="text-sm font-semibold">Tipe</label>
                    <select name="type" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                        <option value="text">Text</option>
                        <option value="quiz">Quiz</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold">Urutan</label>
                    <input name="order" type="number" value="{{ old('order', 0) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-7">
                    <input id="is_locked" name="is_locked" type="checkbox" value="1" class="h-4 w-4 rounded border-slate-300">
                    <label for="is_locked" class="text-sm text-slate-600">Kunci modul</label>
                </div>
            </div>
            <div>
                <label class="text-sm font-semibold">Konten (Markdown)</label>
                <textarea name="content" rows="6" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">{{ old('content') }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                <a href="{{ route('admin.courses.modules.index', $course) }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </div>
@endsection
