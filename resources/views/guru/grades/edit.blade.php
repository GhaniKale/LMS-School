@extends('layouts.guru')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-semibold">Nilai: {{ $course->title }}</h1>
            <p class="text-sm text-slate-500">{{ $course->schoolClass?->name }} · {{ $course->subject?->name }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('guru.courses.grades.update', $course) }}" class="mt-6 space-y-6">
        @csrf
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-display text-lg font-semibold">Bobot Penilaian</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold">Quiz (%)</label>
                    <input name="quiz_weight" type="number" value="{{ old('quiz_weight', $weights->quiz_weight) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-semibold">Tugas (%)</label>
                    <input name="task_weight" type="number" value="{{ old('task_weight', $weights->task_weight) }}" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                </div>
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button class="rounded-2xl border border-indigo-200 px-4 py-2 text-sm font-semibold text-indigo-600">Hitung Otomatis</button>
                <button class="rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Simpan Semua</button>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-display text-lg font-semibold">Input Nilai</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Siswa</th>
                            <th class="px-4 py-3">Quiz</th>
                            <th class="px-4 py-3">Tugas</th>
                            <th class="px-4 py-3">Final</th>
                            <th class="px-4 py-3">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($enrollments as $enrollment)
                            @php
                                $grade = $grades[$enrollment->student_id] ?? null;
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $enrollment->student?->name }}</td>
                                <td class="px-4 py-3">
                                    <input name="quiz_score_avg[{{ $enrollment->student_id }}]" type="number" step="0.01"
                                        value="{{ old('quiz_score_avg.' . $enrollment->student_id, $grade?->quiz_score_avg) }}"
                                        class="w-24 rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                </td>
                                <td class="px-4 py-3">
                                    <input name="task_score_avg[{{ $enrollment->student_id }}]" type="number" step="0.01"
                                        value="{{ old('task_score_avg.' . $enrollment->student_id, $grade?->task_score_avg) }}"
                                        class="w-24 rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                </td>
                                <td class="px-4 py-3 font-semibold">{{ $grade?->final_score ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">{{ $grade?->grade_letter ?? '-' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
@endsection
