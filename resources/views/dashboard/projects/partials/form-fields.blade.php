{{-- Basic project identity shown on the public project cards. --}}
<div>
    <x-input-label for="title" value="Nama project" />
    <x-text-input
        id="title"
        name="title"
        type="text"
        class="admin-input"
        :value="old('title', isset($project) ? $project->title : '')"
        required
    />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div>
    <x-input-label for="summary" value="Ringkasan project" />
    <textarea
        id="summary"
        name="summary"
        rows="5"
        class="admin-input min-h-32"
        required
    >{{ old('summary', isset($project) ? $project->summary : '') }}</textarea>
    <x-input-error :messages="$errors->get('summary')" class="mt-2" />
</div>

{{-- Thumbnail project shown as the main project image on cards and previews. --}}
<div class="space-y-4">
    <div>
        <x-input-label for="thumbnail" value="Thumbnail project" />
        <input
            id="thumbnail"
            name="thumbnail"
            type="file"
            accept="image/*"
            class="admin-file-input"
        />
        <p class="mt-2 text-xs text-slate-500">Gunakan 1 gambar utama sebagai thumbnail. Format gambar maksimal 4 MB.</p>
        <x-input-error :messages="$errors->get('thumbnail')" class="mt-2" />
    </div>

    @if (isset($project) && $project->thumbnailUrl())
        <div class="admin-media-panel">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Thumbnail saat ini</p>
                    <p class="mt-1 text-sm text-slate-500">Kosongkan upload jika ingin mempertahankan gambar ini.</p>
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500" />
                    Hapus thumbnail
                </label>
            </div>

            <img src="{{ $project->thumbnailUrl() }}" alt="{{ $project->title }}" class="admin-preview-image mt-4" />
        </div>
    @endif
</div>

{{-- Gallery upload accepts several images for richer project previews. --}}
<div class="space-y-4">
    <div>
        <x-input-label for="gallery_images" value="Foto project" />
        <input
            id="gallery_images"
            name="gallery_images[]"
            type="file"
            accept="image/*"
            multiple
            class="admin-file-input"
        />
        <p class="mt-2 text-xs text-slate-500">Bisa unggah beberapa foto sekaligus. Upload baru akan menggantikan gallery lama.</p>
        <x-input-error :messages="$errors->get('gallery_images')" class="mt-2" />
        <x-input-error :messages="$errors->get('gallery_images.*')" class="mt-2" />
    </div>

    @if (isset($project) && $project->galleryCount() > 0)
        <div class="admin-media-panel">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Gallery saat ini</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $project->galleryCount() }} foto tersimpan untuk project ini.</p>
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="clear_gallery" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500" />
                    Hapus semua gallery
                </label>
            </div>

            <div class="admin-gallery-grid mt-4">
                @foreach ($project->galleryUrls() as $galleryUrl)
                    <img src="{{ $galleryUrl }}" alt="{{ $project->title }}" class="admin-gallery-image" />
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Metadata fields used for stack display and card ordering. --}}
<div class="grid gap-5 md:grid-cols-2">
    <div>
        <x-input-label for="stack" value="Tech stack" />
        <x-text-input
            id="stack"
            name="stack"
            type="text"
            class="admin-input"
            :value="old('stack', isset($project) ? collect($project->stack)->implode(', ') : '')"
            placeholder="Backend API, Responsive UI, Relational Database"
        />
        <p class="mt-2 text-xs text-slate-500">Pisahkan teknologi dengan koma.</p>
        <x-input-error :messages="$errors->get('stack')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="sort_order" value="Urutan tampil" />
        <x-text-input
            id="sort_order"
            name="sort_order"
            type="number"
            min="0"
            class="admin-input"
            :value="old('sort_order', isset($project) ? $project->sort_order : 0)"
            required
        />
        <x-input-error :messages="$errors->get('sort_order')" class="mt-2" />
    </div>
</div>

{{-- External links rendered as call-to-action buttons on the landing page. --}}
<div class="grid gap-5 md:grid-cols-2">
    <div>
        <x-input-label for="live_url" value="Link demo" />
        <x-text-input
            id="live_url"
            name="live_url"
            type="url"
            class="admin-input"
            :value="old('live_url', isset($project) ? $project->live_url : '')"
            placeholder="https://example.com"
        />
        <x-input-error :messages="$errors->get('live_url')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="repository_url" value="Link repository" />
        <x-text-input
            id="repository_url"
            name="repository_url"
            type="url"
            class="admin-input"
            :value="old('repository_url', isset($project) ? $project->repository_url : '')"
            placeholder="https://github.com/username/project"
        />
        <x-input-error :messages="$errors->get('repository_url')" class="mt-2" />
    </div>
</div>

{{-- Featured toggle controls whether the project is eligible for homepage preview. --}}
<label class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm text-slate-700">
    <input
        type="checkbox"
        name="is_featured"
        value="1"
        class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-500"
        @checked(old('is_featured', isset($project) ? $project->is_featured : true))
    />
    Tampilkan di beranda sebagai project unggulan
</label>
