@extends('layouts.siswa')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Nilai Saya</h1>
            <p class="text-sm text-slate-500">Rekap nilai per course.</p>
        </div>
    </div>

    <div class="mt-6">
        <x-table>
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Course</th>
                    <th class="px-4 py-3">Mapel</th>
                    <th class="px-4 py-3">Quiz</th>
                    <th class="px-4 py-3">Tugas</th>
                    <th class="px-4 py-3">Final</th>
                    <th class="px-4 py-3">Grade</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach ($grades as $grade)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $grade->course?->title }}</td>
                        <td class="px-4 py-3">{{ $grade->course?->subject?->name }}</td>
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
