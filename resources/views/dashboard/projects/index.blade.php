@push('page-vite')
    @vite(['resources/css/pages/dashboard.css', 'resources/js/pages/dashboard.js'])
@endpush

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.28em] text-cyan-600">Breeze Dashboard</p>
                <h2 class="mt-2 font-display text-3xl text-slate-900">Kelola Project Portfolio</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
                    Tambahkan project baru, atur urutan tampil, dan tentukan mana yang muncul sebagai unggulan di beranda.
                </p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('home') }}" class="btn-muted justify-center">
                    Lihat beranda
                </a>
                <a href="#form-project" class="btn-brand justify-center">
                    Tambah project
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Dashboard summary cards for project totals and publishing workflow. --}}
            <div class="grid gap-5 md:grid-cols-3">
                <x-dashboard.stat-card
                    label="Total project"
                    :value="$stats['total']"
                    description="Semua project yang tersimpan di database."
                />
                <x-dashboard.stat-card
                    label="Featured"
                    :value="$stats['featured']"
                    description="Project yang otomatis muncul di beranda."
                />
                <x-dashboard.stat-card
                    label="Workflow"
                    value="Create, edit, publish"
                    description="Cukup isi form, lalu landing page akan ikut terbarui."
                    value-class="text-2xl font-bold text-slate-900"
                />
            </div>

            <div class="grid gap-8 xl:grid-cols-[0.95fr_1.05fr]">
                {{-- Create form for new portfolio projects. --}}
                <section id="form-project" class="admin-card p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium uppercase tracking-[0.28em] text-cyan-600">Input Project</p>
                            <h3 class="mt-2 text-2xl font-semibold text-slate-900">Tambah project baru</h3>
                        </div>
                        <span class="rounded-full border border-cyan-200 bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-700">Admin</span>
                    </div>

                    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" class="mt-8 space-y-6">
                        @csrf

                        @include('dashboard.projects.partials.form-fields')

                        <button type="submit" class="btn-brand w-full justify-center">
                            Simpan project
                        </button>
                    </form>
                </section>

                {{-- Existing project list with edit and delete actions. --}}
                <section class="space-y-5">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium uppercase tracking-[0.28em] text-cyan-600">Daftar Project</p>
                            <h3 class="mt-2 text-2xl font-semibold text-slate-900">Project yang sudah kamu masukkan</h3>
                        </div>
                    </div>

                    @forelse ($projects as $project)
                        <x-dashboard.project-card :project="$project" />
                    @empty
                        <div class="admin-card p-8">
                            <p class="text-lg font-semibold text-slate-900">Belum ada project.</p>
                            <p class="mt-3 text-sm leading-7 text-slate-600">
                                Isi form di sebelah kiri untuk menambahkan project pertama. Setelah tersimpan, project bisa langsung tampil di landing page.
                            </p>
                        </div>
                    @endforelse
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
