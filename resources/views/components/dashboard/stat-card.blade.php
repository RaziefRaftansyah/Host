@props([
    'label',
    'value',
    'description',
    'valueClass' => 'text-4xl font-bold text-slate-900',
])

<div class="admin-stat-card">
    <p class="text-sm uppercase tracking-[0.28em] text-slate-500">{{ $label }}</p>
    <p class="mt-4 {{ $valueClass }}">{{ $value }}</p>
    <p class="mt-2 text-sm text-slate-500">{{ $description }}</p>
</div>
