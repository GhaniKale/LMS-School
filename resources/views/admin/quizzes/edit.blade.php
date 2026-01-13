@extends('layouts.admin')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="font-display text-2xl font-semibold">Edit Quiz</h1>
            <p class="text-sm text-slate-500">Course: {{ $course->title }}</p>

            <form method="POST" action="{{ route('admin.courses.quizzes.update', [$course, $quiz]) }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="text-sm font-semibold">Judul</label>
                    <input name="title" value="{{ old('title', $quiz->title) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Limit Waktu (menit)</label>
                        <input name="time_limit" type="number" value="{{ old('time_limit', $quiz->time_limit) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Attempt</label>
                        <input name="attempts" type="number" value="{{ old('attempts', $quiz->attempts) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                    </div>
                </div>
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Simpan Quiz</button>
            </form>

            <div class="mt-8">
                <h2 class="font-display text-lg font-semibold">Soal & Opsi</h2>
                <div class="mt-4 space-y-4">
                    @foreach ($quiz->questions as $question)
                        <div class="rounded-2xl border border-slate-100 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <p class="text-sm font-semibold text-slate-700">{{ $question->text }}</p>
                                <form method="POST" action="{{ route('admin.courses.quizzes.questions.destroy', [$course, $quiz, $question]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-xs text-rose-600">Hapus</button>
                                </form>
                            </div>
                            <div class="mt-3 space-y-2 text-sm text-slate-600">
                                @foreach ($question->options as $option)
                                    <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2">
                                        <span class="{{ $option->is_correct ? 'font-semibold text-emerald-600' : '' }}">
                                            {{ $option->label }}. {{ $option->text }}
                                        </span>
                                        <form method="POST" action="{{ route('admin.courses.quizzes.options.destroy', [$course, $quiz, $question, $option]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs text-rose-600">Hapus</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>

                            <form method="POST" action="{{ route('admin.courses.quizzes.options.store', [$course, $quiz, $question]) }}" class="mt-3 grid gap-3 md:grid-cols-[80px_1fr_auto]">
                                @csrf
                                <input name="label" placeholder="A" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                <input name="text" placeholder="Teks opsi" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                <label class="flex items-center gap-2 text-xs text-slate-500">
                                    <input type="checkbox" name="is_correct" value="1" class="h-4 w-4 rounded border-slate-300">
                                    Jawaban
                                </label>
                                <div class="md:col-span-3">
                                    <button class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-600">Tambah Opsi</button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-display text-lg font-semibold">Tambah Soal</h2>
            <form method="POST" action="{{ route('admin.courses.quizzes.questions.store', [$course, $quiz]) }}" class="mt-4 space-y-3">
                @csrf
                <textarea name="text" rows="5" placeholder="Tulis soal di sini..." class="w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm"></textarea>
                <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah Soal</button>
            </form>
            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 p-4 text-xs text-slate-500">
                Tips: tandai satu opsi sebagai jawaban benar. Sistem akan menyesuaikan pilihan benar terakhir.
            </div>
        </div>
    </div>
@endsection
