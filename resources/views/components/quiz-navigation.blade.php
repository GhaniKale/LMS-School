@props([
    'questions',
    'answers',
])

<div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <h3 class="font-display text-sm font-semibold text-slate-700">Navigasi Soal</h3>
    <div class="mt-3 grid grid-cols-5 gap-2">
        @foreach ($questions as $index => $question)
            @php
                $answered = $answers->has($question->id);
            @endphp
            <a href="#soal-{{ $question->id }}"
                class="flex h-9 w-9 items-center justify-center rounded-xl text-xs font-semibold {{ $answered ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $index + 1 }}
            </a>
        @endforeach
    </div>
</div>
