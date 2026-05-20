@props([
    'skill',
    'position' => 1,
    'delayClass' => '',
])

<article @class([
    'skill-card animate-fade-up',
    $delayClass,
])>
    <p class="text-xs uppercase tracking-[0.28em] text-cyan-200">{{ str_pad((string) $position, 2, '0', STR_PAD_LEFT) }}</p>
    <h3 class="mt-4 text-2xl font-semibold text-white">{{ $skill['title'] }}</h3>
    <p class="mt-3 text-sm leading-7 text-slate-300">{{ $skill['description'] }}</p>

    <x-project.stack-badges :items="$skill['items']" class="mt-6" />
</article>
