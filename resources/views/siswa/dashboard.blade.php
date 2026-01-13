@extends('layouts.siswa')

@section('content')
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <x-stat-card title="Course Aktif" :value="$stats['courses']" gradient="from-emerald-500 to-emerald-600" />
        <x-stat-card title="Modul" :value="$stats['modules']" gradient="from-blue-500 to-blue-600" />
        <x-stat-card title="Quiz Dikerjakan" :value="$stats['quizzes']" gradient="from-purple-500 to-purple-600" />
        <x-stat-card title="Tugas" :value="$stats['tasks']" gradient="from-orange-500 to-orange-600" />
        <x-stat-card title="Rata-rata Nilai" :value="$stats['avg_score']" gradient="from-pink-500 to-pink-600" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-display text-lg font-semibold">Highlight Minggu Ini</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-100 p-4">
                    <p class="text-sm font-semibold">Modul Baru</p>
                    <p class="text-xs text-slate-500">Pelajari materi Metamorfosis lengkap.</p>
                </div>
                <div class="rounded-2xl border border-slate-100 p-4">
                    <p class="text-sm font-semibold">Quiz Cepat</p>
                    <p class="text-xs text-slate-500">Uji pemahaman kamu dengan 2 soal.</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-display text-lg font-semibold">Progres Belajar</h2>
            <p class="mt-2 text-sm text-slate-500">Pantau konsistensi belajarmu.</p>
            <div class="mt-4 space-y-3">
                <div class="rounded-2xl border border-slate-100 p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold">Target Mingguan</p>
                        <span class="text-xs text-emerald-600">72%</span>
                    </div>
                    <x-progress-bar :value="72" :max="100" />
                </div>
                <div class="rounded-2xl border border-slate-100 p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold">Quiz Selesai</p>
                        <span class="text-xs text-emerald-600">65%</span>
                    </div>
                    <x-progress-bar :value="65" :max="100" />
                </div>
            </div>
        </div>
    </div>
@endsection
