@extends('layouts.siswa')

@section('content')
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="font-display text-2xl font-semibold">Hasil Quiz</h1>
        <p class="text-sm text-slate-500">{{ $quiz->title }}</p>

        <div class="mt-4 flex flex-wrap gap-4">
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                Nilai: <span class="font-semibold">{{ $attempt->score }}%</span>
            </div>
            <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                Benar: <span class="font-semibold">{{ $correct }}</span> / {{ $total }}
            </div>
        </div>
    </div>

    <div class="mt-6 space-y-4">
        @foreach ($quiz->questions as $index => $question)
            @php
                $answer = $answers->get($question->id);
                $correctOption = $question->options->firstWhere('is_correct', true);
            @endphp
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Soal {{ $index + 1 }}</p>
                <h2 class="font-display text-lg font-semibold">{{ $question->text }}</h2>
                <div class="mt-3 text-sm text-slate-600">
                    Jawaban kamu:
                    <span class="font-semibold">{{ $answer?->option?->label ?? '-' }}. {{ $answer?->option?->text ?? 'Belum dijawab' }}</span>
                </div>
                <div class="mt-2 text-sm text-emerald-600">
                    Jawaban benar:
                    <span class="font-semibold">{{ $correctOption?->label ?? '-' }}. {{ $correctOption?->text ?? '-' }}</span>
                </div>
            </div>
        @endforeach
    </div>
@endsection
