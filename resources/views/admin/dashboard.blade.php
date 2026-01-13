@extends('layouts.admin')

@section('content')
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <x-stat-card title="Total User" :value="$stats['users']" gradient="from-blue-500 to-blue-600" />
        <x-stat-card title="Course" :value="$stats['courses']" gradient="from-emerald-500 to-emerald-600" />
        <x-stat-card title="Modul" :value="$stats['modules']" gradient="from-purple-500 to-purple-600" />
        <x-stat-card title="Quiz" :value="$stats['quizzes']" gradient="from-orange-500 to-orange-600" />
        <x-stat-card title="Nilai" :value="$stats['grades']" gradient="from-pink-500 to-pink-600" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-display text-lg font-semibold">Aktivitas Terbaru</h2>
            <p class="mt-2 text-sm text-slate-500">Pantau pendaftaran course, update modul, dan pengisian nilai.</p>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div class="rounded-xl border border-slate-100 p-4">3 user baru bergabung minggu ini.</div>
                <div class="rounded-xl border border-slate-100 p-4">2 course diperbarui oleh guru.</div>
                <div class="rounded-xl border border-slate-100 p-4">24 quiz attempt tersimpan.</div>
            </div>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-display text-lg font-semibold">Ringkasan Sistem</h2>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div class="flex items-center justify-between rounded-xl border border-slate-100 p-4">
                    <span>Server Status</span>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-600">Stabil</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-100 p-4">
                    <span>Database</span>
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-600">Online</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-100 p-4">
                    <span>Rata-rata Aktivitas</span>
                    <span class="text-sm font-semibold">84%</span>
                </div>
            </div>
        </div>
    </div>
@endsection
