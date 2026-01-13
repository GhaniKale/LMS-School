@props([
    'title',
    'value',
    'gradient' => 'from-blue-500 to-blue-600',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl p-5 text-white shadow-sm bg-gradient-to-r ' . $gradient]) }}>
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm/5 opacity-90">{{ $title }}</p>
            <p class="font-display text-2xl font-semibold mt-1">{{ $value }}</p>
        </div>
        <div class="rounded-xl bg-white/20 p-2">
            {{ $icon ?? '' }}
        </div>
    </div>
</div>
