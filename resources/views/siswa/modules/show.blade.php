@extends('layouts.siswa')

@section('content')
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="font-display text-2xl font-semibold">{{ $module->title }}</h1>
        <p class="text-sm text-slate-500">Course: {{ $module->course?->title }}</p>
    </div>

    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm markdown-content">
        {!! $html !!}
    </div>
@endsection
