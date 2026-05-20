@props([
    'items' => [],
    'tone' => 'dark',
])

@if (! empty($items))
    <div {{ $attributes->class(['flex flex-wrap gap-2']) }}>
        @foreach ($items as $item)
            <span @class([
                'rounded-full px-3 py-1 text-xs font-medium',
                'border border-white/10 bg-white/5 text-slate-200' => $tone === 'dark',
                'border border-slate-200 bg-slate-50 text-slate-700' => $tone === 'light',
            ])>
                {{ $item }}
            </span>
        @endforeach
    </div>
@endif
