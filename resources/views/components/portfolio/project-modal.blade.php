{{-- Shared modal keeps gallery hidden until a project detail button is pressed. --}}
<div data-project-modal aria-hidden="true" class="project-modal">
    <div data-project-modal-backdrop class="project-modal-backdrop"></div>

    <div class="project-modal-panel" role="dialog" aria-modal="true" aria-labelledby="project-modal-title">
        <button type="button" data-project-modal-close class="project-modal-close" aria-label="Tutup detail project">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>

        <div class="project-modal-scroll">
            <div class="project-modal-content">
                <div class="project-modal-media">
                    <img data-project-modal-cover alt="" class="project-modal-cover hidden" />
                    <div data-project-modal-cover-empty class="project-modal-empty hidden">
                        Belum ada thumbnail atau cover image untuk project ini.
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-cyan-200">Gallery Project</p>
                        <p data-project-modal-gallery-count class="text-xs uppercase tracking-[0.24em] text-slate-400">0 foto project</p>
                    </div>

                    <div data-project-modal-gallery class="project-modal-gallery mt-4"></div>
                    <div data-project-modal-gallery-empty class="project-modal-empty hidden">
                        Foto gallery belum ditambahkan untuk project ini.
                    </div>
                </div>

                <div class="project-modal-body">
                    <p data-project-modal-label class="text-xs uppercase tracking-[0.28em] text-cyan-200">Project</p>

                    <div class="mt-4 flex items-start justify-between gap-4">
                        <h3 id="project-modal-title" data-project-modal-title class="text-3xl font-semibold text-white sm:text-4xl"></h3>
                        <span data-project-modal-featured class="hidden rounded-full border border-emerald-400/25 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-200">
                            Featured
                        </span>
                    </div>

                    <p data-project-modal-summary class="mt-5 text-sm leading-8 text-slate-300"></p>

                    <div data-project-modal-stack-wrap class="mt-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Tech Stack</p>
                        <div data-project-modal-stack class="mt-3 flex flex-wrap gap-2"></div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a data-project-modal-live href="#" target="_blank" rel="noreferrer" class="btn-brand hidden">
                            Live Demo
                        </a>
                        <a data-project-modal-repository href="#" target="_blank" rel="noreferrer" class="btn-muted hidden border-white/15 bg-white/5 text-white hover:bg-white/10">
                            Source Code
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
