@extends('layouts.siswa')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-semibold">Rapor</h1>
            <p class="text-sm text-slate-500">Rekap nilai per tahun ajaran.</p>
        </div>
    </div>

    <div class="mt-6 space-y-6">
        @forelse ($groupedGrades as $year => $grades)
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-display text-lg font-semibold">{{ $year }}</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Course</th>
                                <th class="px-4 py-3">Mapel</th>
                                <th class="px-4 py-3">Final</th>
                                <th class="px-4 py-3">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($grades as $grade)
                                <tr>
                                    <td class="px-4 py-3 font-semibold">{{ $grade->course?->title }}</td>
                                    <td class="px-4 py-3">{{ $grade->course?->subject?->name }}</td>
                                    <td class="px-4 py-3">{{ $grade->final_score ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">{{ $grade->grade_letter ?? '-' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-6 text-sm text-slate-500 shadow-sm">Belum ada data rapor.</div>
        @endforelse
    </div>
@endsection
