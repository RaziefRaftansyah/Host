<x-layouts.portfolio :portfolio="$portfolio">
    <main>
        {{-- Hero section for the homepage introduction and primary call to action. --}}
        <section id="beranda" class="relative">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 md:py-24 lg:grid-cols-[1.1fr_0.9fr] lg:items-start lg:px-8">
                <div class="animate-fade-up">
                    <h1 class="mt-6 max-w-3xl text-balance font-display text-5xl leading-tight text-white sm:text-6xl lg:text-7xl">
                        {{ $portfolio['headline'] }}
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                        {{ $portfolio['summary'] }}
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#kontak" class="btn-brand justify-center">
                            Diskusi project
                        </a>
                        <a href="#project-preview" class="btn-muted justify-center border-white/15 bg-white/5 text-white hover:bg-white/10">
                            Lihat project
                        </a>
                    </div>

                    <div class="mt-10 max-w-sm">
                        <div class="glass-panel animate-fade-up reveal-delay-1">
                            <p class="text-3xl font-bold text-white">{{ $projectCount }}</p>
                            <p class="mt-2 text-sm text-slate-400">Project</p>
                        </div>
                    </div>
                </div>

                {{-- Hero portrait area uses a local public image when the configured file is available. --}}
                <div class="animate-fade-up reveal-delay-2">
                    <div class="glass-panel hero-photo-card relative overflow-hidden p-4 sm:p-5">
                        <div class="absolute right-0 top-0 h-28 w-28 rounded-full bg-cyan-400/20 blur-3xl"></div>
                        <div class="absolute bottom-0 left-0 h-28 w-28 rounded-full bg-amber-300/10 blur-3xl"></div>

                        @if ($heroImageUrl)
                            <img src="{{ $heroImageUrl }}" alt="{{ $portfolio['hero_image_alt'] }}" class="hero-photo-image relative" />
                        @else
                            <div class="hero-photo-fallback relative">
                                <p class="text-xs uppercase tracking-[0.32em] text-cyan-200">Hero Photo</p>
                                <h2 class="mt-4 text-2xl font-semibold text-white sm:text-3xl">Foto hero belum tersedia sebagai file project.</h2>
                                <p class="mt-4 text-sm leading-7 text-slate-300">
                                    Simpan foto ke <span class="font-semibold text-white">public/images/hero-photo.jpeg</span> agar tampil otomatis di area ini.
                                </p>
                            </div>
                        @endif

                        <div class="hero-photo-meta">
                            <p class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs uppercase tracking-[0.28em] text-cyan-200">
                                {{ $portfolio['location'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Project preview section that reads featured projects from the dashboard database. --}}
            <div id="project-preview" class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
                <div class="glass-panel p-6 sm:p-8">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="section-label">Project Preview</p>
                            <h2 class="mt-4 font-display text-3xl text-white sm:text-4xl">Project pilihan yang tampil langsung dari dashboard</h2>
                        </div>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-muted border-white/15 bg-white/5 text-white hover:bg-white/10">
                                Kelola project
                            </a>
                        @endauth
                    </div>

                    <div class="mt-8 grid gap-5 lg:grid-cols-2">
                        @forelse ($projects as $project)
                            <x-portfolio.project-card
                                :project="$project"
                                :position="$loop->iteration"
                                :delay-class="'reveal-delay-'.min($loop->iteration, 6)"
                            />
                        @empty
                            <div class="project-card lg:col-span-2">
                                <p class="text-xs uppercase tracking-[0.28em] text-cyan-200">Belum ada project</p>
                                <h3 class="mt-3 text-2xl font-semibold text-white">Tambahkan project pertama dari dashboard Breeze.</h3>
                                <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">
                                    Setelah login, buka dashboard lalu isi nama project, ringkasan, stack, dan link demo atau repository. Project unggulan akan otomatis muncul di area ini.
                                </p>
                                @auth
                                    <a href="{{ route('dashboard') }}" class="btn-brand mt-6">
                                        Buka dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-brand mt-6">
                                        Login admin
                                    </a>
                                @endauth
                            </div>
                        @endforelse
                    </div>

                    <x-portfolio.project-modal />
                </div>
            </div>
        </section>

        {{-- Skills section that summarizes programming capabilities. --}}
        <section id="keahlian" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="section-label">Keahlian Programming</p>
                    <h2 class="mt-4 font-display text-3xl text-white sm:text-4xl">Teknologi yang saya pakai untuk membangun produk web yang siap jalan.</h2>
                </div>
                <p class="max-w-xl text-sm leading-7 text-slate-300">
                    Fokus utamanya ada pada Laravel, UI yang responsif, dan workflow pengembangan yang mudah dirawat saat project bertambah besar.
                </p>
            </div>

            <div class="mt-8 grid gap-5 lg:grid-cols-3">
                @foreach ($portfolio['skills'] as $skill)
                    <x-portfolio.skill-card
                        :skill="$skill"
                        :position="$loop->iteration"
                        :delay-class="'reveal-delay-'.min($loop->iteration + 1, 6)"
                    />
                @endforeach
            </div>
        </section>
    </main>

    {{-- Footer doubles as the contact section for the public portfolio. --}}
    <footer id="kontak" class="border-t border-white/10 bg-slate-950/90">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <p class="section-label">Contact Info</p>
                    <h2 class="mt-4 font-display text-3xl text-white sm:text-4xl">Siap membantu untuk landing page, dashboard admin, atau website custom.</h2>
                    <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300">
                        Jika kamu ingin website yang tampil rapi di depan sekaligus enak dikelola dari belakang, kita bisa mulai dari kebutuhan project dan alur admin yang kamu butuhkan.
                    </p>
                    <div class="mt-8 inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/5 px-5 py-3 text-sm text-slate-200">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                        {{ $portfolio['location'] }}
                    </div>
                </div>

                <div class="grid gap-4">
                    @foreach ($portfolio['contact'] as $contact)
                        <x-portfolio.contact-card :contact="$contact" />
                    @endforeach
                </div>
            </div>

            <div class="mt-10 border-t border-white/10 pt-6 text-sm text-slate-400">
                <p>&copy; {{ now()->year }}. Dibangun dengan Laravel.</p>
            </div>
        </div>
    </footer>
</x-layouts.portfolio>
