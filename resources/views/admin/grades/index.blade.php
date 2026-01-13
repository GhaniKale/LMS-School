@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-semibold">Monitoring Nilai</h1>
            <p class="text-sm text-slate-500">Rekap nilai semua course.</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <select name="course_id" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                <option value="">Semua Course</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->title }}</option>
                @endforeach
            </select>
            <button class="rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
    </div>

    <div class="mt-6">
        <x-table>
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Siswa</th>
                    <th class="px-4 py-3">Course</th>
                    <th class="px-4 py-3">Quiz</th>
                    <th class="px-4 py-3">Tugas</th>
                    <th class="px-4 py-3">Final</th>
                    <th class="px-4 py-3">Grade</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($grades as $grade)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $grade->student?->name }}</td>
                        <td class="px-4 py-3">{{ $grade->course?->title }}</td>
                        <td class="px-4 py-3">{{ $grade->quiz_score_avg ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $grade->task_score_avg ?? '-' }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $grade->final_score ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">{{ $grade->grade_letter ?? '-' }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>
    </div>

    <div class="mt-4">{{ $grades->links() }}</div>
@endsection
