@props([
    'project',
    'position' => 1,
    'delayClass' => '',
])

<article
    data-project-card
    data-project-payload='@json($project->portfolioPayload($position), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)'
    @class([
        'project-card animate-fade-up',
        $delayClass,
    ])
>
    @if ($project->thumbnailUrl())
        <img src="{{ $project->thumbnailUrl() }}" alt="{{ $project->title }}" class="project-card-thumbnail" />
    @endif

    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.28em] text-cyan-200">{{ $project->portfolioLabel($position) }}</p>
            <h3 class="mt-3 text-2xl font-semibold text-white">{{ $project->title }}</h3>
        </div>

        @if ($project->is_featured)
            <span class="rounded-full border border-emerald-400/25 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-200">
                Featured
            </span>
        @endif
    </div>

    <p class="mt-4 text-sm leading-7 text-slate-300">{{ $project->summary }}</p>

    {{-- Gallery stays hidden on the card and opens from the shared project modal. --}}
    <div class="project-media-hint mt-5">
        <button type="button" data-project-modal-trigger class="project-detail-trigger">
            Lihat detail
        </button>
    </div>

    <x-project.stack-badges :items="$project->stack ?? []" class="mt-5" />

    <div class="mt-6 flex flex-wrap gap-3">
        @if ($project->live_url)
            <a href="{{ $project->live_url }}" target="_blank" rel="noreferrer" class="btn-brand">
                Live Demo
            </a>
        @endif
        @if ($project->repository_url)
            <a href="{{ $project->repository_url }}" target="_blank" rel="noreferrer" class="btn-muted border-white/15 bg-white/5 text-white hover:bg-white/10">
                Source Code
            </a>
        @endif
    </div>
</article>
