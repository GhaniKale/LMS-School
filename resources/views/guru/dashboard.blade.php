@extends('layouts.guru')

@section('content')
    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card title="Course Saya" :value="$stats['courses']" gradient="from-indigo-500 to-indigo-600" />
        <x-stat-card title="Modul" :value="$stats['modules']" gradient="from-emerald-500 to-emerald-600" />
        <x-stat-card title="Quiz" :value="$stats['quizzes']" gradient="from-orange-500 to-orange-600" />
    </div>

    <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-display text-lg font-semibold">Fokus Minggu Ini</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-slate-100 p-4">
                <p class="text-sm font-semibold">Perbarui Modul</p>
                <p class="text-xs text-slate-500">Tinjau modul lama dan tambahkan contoh soal.</p>
            </div>
            <div class="rounded-2xl border border-slate-100 p-4">
                <p class="text-sm font-semibold">Review Quiz</p>
                <p class="text-xs text-slate-500">Pastikan opsi jawaban sudah tepat.</p>
            </div>
            <div class="rounded-2xl border border-slate-100 p-4">
                <p class="text-sm font-semibold">Input Nilai</p>
                <p class="text-xs text-slate-500">Selesaikan penilaian tugas siswa.</p>
            </div>
        </div>
    </div>
@endsection
