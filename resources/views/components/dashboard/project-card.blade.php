@props(['project'])

<article class="admin-card p-6">
    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
        <div class="max-w-3xl">
            @if ($project->thumbnailUrl())
                <img src="{{ $project->thumbnailUrl() }}" alt="{{ $project->title }}" class="admin-project-thumbnail" />
            @endif

            <div class="flex flex-wrap items-center gap-3">
                <h4 class="text-xl font-semibold text-slate-900">{{ $project->title }}</h4>
                @if ($project->is_featured)
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Featured
                    </span>
                @endif
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">
                    Urutan {{ $project->sort_order }}
                </span>
            </div>

            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $project->summary }}</p>

            @if ($project->galleryCount() > 0)
                <div class="mt-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">{{ $project->galleryCount() }} foto gallery</p>
                    <div class="admin-gallery-grid mt-3 max-w-sm">
                        @foreach ($project->previewGalleryUrls() as $galleryUrl)
                            <img src="{{ $galleryUrl }}" alt="{{ $project->title }}" class="admin-gallery-image" />
                        @endforeach
                    </div>
                </div>
            @endif

            <x-project.stack-badges :items="$project->stack ?? []" tone="light" class="mt-5" />

            <div class="mt-5 flex flex-wrap gap-3 text-sm">
                @if ($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" rel="noreferrer" class="font-semibold text-cyan-700 transition hover:text-cyan-800">
                        Live demo
                    </a>
                @endif
                @if ($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" rel="noreferrer" class="font-semibold text-slate-700 transition hover:text-slate-900">
                        Repository
                    </a>
                @endif
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row lg:flex-col">
            <a href="{{ route('projects.edit', $project) }}" class="btn-muted justify-center">
                Edit
            </a>
            <form method="POST" action="{{ route('projects.destroy', $project) }}" data-project-delete-form data-project-title="{{ $project->title }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-full border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-semibold text-rose-700 transition hover:border-rose-300 hover:bg-rose-100">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</article>
