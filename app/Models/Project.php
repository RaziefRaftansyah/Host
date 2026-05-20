<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'summary',
        'stack',
        'thumbnail_path',
        'gallery_images',
        'live_url',
        'repository_url',
        'is_featured',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stack' => 'array',
            'gallery_images' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Remove stored project media whenever the record is deleted.
     */
    protected static function booted(): void
    {
        static::deleting(function (Project $project): void {
            // Clean up stored media when a project is removed from the portfolio.
            Storage::disk('public')->delete($project->storedMediaPaths());
        });
    }

    /**
     * Keep project ordering stable for the public portfolio and dashboard lists.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order')
            ->orderByDesc('updated_at');
    }

    /**
     * Resolve the public thumbnail URL when a thumbnail exists.
     */
    public function thumbnailUrl(): ?string
    {
        return $this->thumbnail_path
            ? asset('storage/'.ltrim($this->thumbnail_path, '/'))
            : null;
    }

    /**
     * @return list<string>
     */
    public function galleryUrls(): array
    {
        return collect($this->gallery_images ?? [])
            ->filter()
            ->map(fn (string $path) => asset('storage/'.ltrim($path, '/')))
            ->values()
            ->all();
    }

    /**
     * Return the stored gallery URLs limited to the preview count used in cards.
     *
     * @return list<string>
     */
    public function previewGalleryUrls(int $limit = 3): array
    {
        return array_slice($this->galleryUrls(), 0, $limit);
    }

    /**
     * Return the number of gallery images attached to the project.
     */
    public function galleryCount(): int
    {
        return count($this->gallery_images ?? []);
    }

    /**
     * Build the display label used by the portfolio cards and project modal.
     */
    public function portfolioLabel(int $position): string
    {
        return 'Project '.str_pad((string) $position, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Provide a single reusable payload for the portfolio project modal.
     *
     * @return array<string, mixed>
     */
    public function portfolioPayload(int $position): array
    {
        return [
            'label' => $this->portfolioLabel($position),
            'title' => $this->title,
            'summary' => $this->summary,
            'featured' => $this->is_featured,
            'thumbnail' => $this->thumbnailUrl(),
            'gallery' => $this->galleryUrls(),
            'stack' => $this->stack ?? [],
            'liveUrl' => $this->live_url,
            'repositoryUrl' => $this->repository_url,
        ];
    }

    /**
     * Collect every stored media path so cleanup code can stay centralized.
     *
     * @return list<string>
     */
    public function storedMediaPaths(): array
    {
        return array_values(array_filter([
            $this->thumbnail_path,
            ...($this->gallery_images ?? []),
        ]));
    }
}
