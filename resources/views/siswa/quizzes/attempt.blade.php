@extends('layouts.siswa')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.5fr_0.6fr]">
        <div class="space-y-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h1 class="font-display text-2xl font-semibold">{{ $quiz->title }}</h1>
                <p class="text-sm text-slate-500">Pilih jawaban terbaik untuk setiap soal.</p>
            </div>

            <div class="space-y-6">
                @foreach ($quiz->questions as $index => $question)
                    <div id="soal-{{ $question->id }}" class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Soal {{ $index + 1 }}</p>
                                <h2 class="font-display text-lg font-semibold">{{ $question->text }}</h2>
                            </div>
                        </div>
                        <div class="mt-4 space-y-3">
                            @foreach ($question->options as $option)
                                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-100 p-3 hover:border-emerald-200">
                                    <input type="radio" name="answer[{{ $question->id }}]" value="{{ $option->id }}"
                                        data-question="{{ $question->id }}"
                                        data-route="{{ route('siswa.quizzes.answer', [$quiz, $attempt]) }}"
                                        @checked(optional($answers->get($question->id))->option_id === $option->id)
                                        class="h-4 w-4 text-emerald-600">
                                    <span class="text-sm text-slate-700">{{ $option->label }}. {{ $option->text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('siswa.quizzes.submit', [$quiz, $attempt]) }}" class="rounded-2xl bg-white p-6 shadow-sm">
                @csrf
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-slate-500">Pastikan semua jawaban sudah terisi.</p>
                    <button class="rounded-2xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Submit Quiz</button>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            <x-quiz-navigation :questions="$quiz->questions" :answers="$answers" />
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4 text-xs text-emerald-700">
                Jawaban tersimpan otomatis saat kamu memilih opsi.
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('input[type="radio"][data-route]').forEach((radio) => {
            radio.addEventListener('change', (event) => {
                const optionId = event.target.value;
                const questionId = event.target.getAttribute('data-question');
                const route = event.target.getAttribute('data-route');

                fetch(route, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        question_id: questionId,
                        option_id: optionId,
                    })
                });
            });
        });
    </script>
@endsection
