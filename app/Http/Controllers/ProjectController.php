<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Show the Breeze dashboard with project stats and the current project list.
     */
    public function index(): View
    {
        $projects = Project::query()->ordered()->get();

        return view('dashboard.projects.index', [
            'projects' => $projects,
            'stats' => $this->dashboardStats($projects),
        ]);
    }

    /**
     * Store a newly created project from the dashboard form.
     */
    public function store(ProjectRequest $request): RedirectResponse
    {
        Project::create($this->validatedPayload($request));

        return to_route('dashboard')->with('status', 'Project berhasil ditambahkan.');
    }

    /**
     * Show the edit form for an existing project.
     */
    public function edit(Project $project): View
    {
        return view('dashboard.projects.edit', [
            'project' => $project,
        ]);
    }

    /**
     * Persist edits to an existing project.
     */
    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($this->validatedPayload($request, $project));

        return to_route('dashboard')->with('status', 'Project berhasil diperbarui.');
    }

    /**
     * Delete the selected project and its related media files.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return to_route('dashboard')->with('status', 'Project berhasil dihapus.');
    }

    /**
     * Build the summary numbers shown at the top of the dashboard.
     *
     * @return array{total:int,featured:int}
     */
    protected function dashboardStats(Collection $projects): array
    {
        return [
            'total' => $projects->count(),
            'featured' => $projects->where('is_featured', true)->count(),
        ];
    }

    /**
     * Normalize text fields, booleans, and uploaded media before persistence.
     *
     * @return array<string, mixed>
     */
    protected function validatedPayload(ProjectRequest $request, ?Project $project = null): array
    {
        $validated = $request->validated();

        // Normalize the comma-separated stack input into the JSON array stored in MySQL.
        $validated['stack'] = $this->normalizedStack($validated['stack'] ?? null);

        // Keep the featured checkbox predictable even when it is unchecked.
        $validated['is_featured'] = $request->boolean('is_featured');

        // Sync the thumbnail file and remove the previous image when it is replaced.
        $validated = $this->syncThumbnail($request, $validated, $project);

        // Sync the gallery file set and store multiple images for each project.
        $validated = $this->syncGallery($request, $validated, $project);

        return $validated;
    }

    /**
     * Split the admin tech-stack input into a clean array for JSON storage.
     *
     * @return list<string>
     */
    protected function normalizedStack(?string $stack): array
    {
        return collect(explode(',', $stack ?? ''))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Replace or remove the stored project thumbnail when the form requests it.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function syncThumbnail(ProjectRequest $request, array $validated, ?Project $project): array
    {
        if ($request->hasFile('thumbnail')) {
            $this->deleteStoredMedia($project?->thumbnail_path);

            $validated['thumbnail_path'] = $this->storeImage(
                $request->file('thumbnail'),
                'projects/thumbnails',
            );

            return $validated;
        }

        if ($request->boolean('remove_thumbnail') && $project?->thumbnail_path) {
            $this->deleteStoredMedia($project->thumbnail_path);
            $validated['thumbnail_path'] = null;
        }

        return $validated;
    }

    /**
     * Replace or clear the stored project gallery when new files are submitted.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function syncGallery(ProjectRequest $request, array $validated, ?Project $project): array
    {
        if ($request->hasFile('gallery_images')) {
            $this->deleteStoredMedia($project?->gallery_images);

            $validated['gallery_images'] = collect($request->file('gallery_images'))
                ->map(fn (UploadedFile $file) => $this->storeImage($file, 'projects/gallery'))
                ->values()
                ->all();

            return $validated;
        }

        if ($request->boolean('clear_gallery') && $project?->gallery_images) {
            $this->deleteStoredMedia($project->gallery_images);
            $validated['gallery_images'] = [];
        }

        return $validated;
    }

    /**
     * Store a single uploaded image on the public disk and return its path.
     */
    protected function storeImage(UploadedFile $file, string $directory): string
    {
        // Use Laravel's public disk so media URLs stay predictable in Blade.
        return $file->store($directory, 'public');
    }

    /**
     * Delete one or many stored files while safely ignoring empty paths.
     *
     * @param  array<int, string>|string|null  $paths
     */
    protected function deleteStoredMedia(array|string|null $paths): void
    {
        $pathsToDelete = array_values(array_filter(
            is_array($paths) ? $paths : [$paths],
        ));

        if ($pathsToDelete === []) {
            return;
        }

        Storage::disk('public')->delete($pathsToDelete);
    }
}
