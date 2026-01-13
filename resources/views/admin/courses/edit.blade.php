@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl">
        <h1 class="font-display text-2xl font-semibold">Edit Course</h1>

        <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="text-sm font-semibold">Judul</label>
                <input name="title" value="{{ old('title', $course->title) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold">Mata Pelajaran</label>
                    <select name="subject_id" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected(old('subject_id', $course->subject_id) == $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold">Kelas</label>
                    <select name="class_id" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected(old('class_id', $course->class_id) == $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold">Tahun Ajaran</label>
                    <select name="academic_year_id" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                        @foreach ($years as $year)
                            <option value="{{ $year->id }}" @selected(old('academic_year_id', $course->academic_year_id) == $year->id)>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold">Guru</label>
                    <select name="teacher_id" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected(old('teacher_id', $course->teacher_id) == $teacher->id)>{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="text-sm font-semibold">Deskripsi</label>
                <textarea name="description" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">{{ old('description', $course->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                <a href="{{ route('admin.courses.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </div>
@endsection
