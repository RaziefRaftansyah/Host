@push('page-vite')
    @vite(['resources/css/pages/dashboard.css', 'resources/js/pages/dashboard.js'])
@endpush

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.28em] text-cyan-600">Dashboard Project</p>
                <h2 class="mt-2 font-display text-3xl text-slate-900">Edit Project</h2>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full border border-slate-300 px-5 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">
                Kembali ke dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="admin-card p-6 sm:p-8">
                {{-- Edit form reuses the same fields as the create form to keep project data consistent. --}}
                <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('dashboard.projects.partials.form-fields', ['project' => $project])

                    <div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-slate-500">Perubahan akan langsung memengaruhi daftar project di beranda.</p>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('dashboard') }}" class="btn-muted text-center">
                                Batal
                            </a>
                            <button type="submit" class="btn-brand">
                                Simpan perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
