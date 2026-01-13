@props([
    'value' => 0,
    'max' => 100,
])

@php
    $percent = $max > 0 ? min(100, max(0, round(($value / $max) * 100))) : 0;
@endphp

<div class="w-full">
    <div class="h-2 w-full rounded-full bg-slate-100">
        <div class="h-2 rounded-full bg-emerald-500 transition-all" style="width: {{ $percent }}%"></div>
    </div>
    <div class="mt-1 text-xs text-slate-500">{{ $percent }}%</div>
</div>
