<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the public portfolio landing page with curated project data.
     */
    public function __invoke(): View
    {
        $projects = $this->resolveHomepageProjects();

        return view('portfolio.index', [
            'portfolio' => config('portfolio'),
            'projects' => $projects,
            'projectCount' => Project::query()->count(),
            'heroImageUrl' => $this->resolveHeroImageUrl(),
        ]);
    }

    /**
     * Prefer featured projects on the landing page and fall back to the newest ordered records.
     */
    protected function resolveHomepageProjects(): Collection
    {
        $featuredProjects = Project::query()
            ->where('is_featured', true)
            ->ordered()
            ->take(4)
            ->get();

        if ($featuredProjects->isNotEmpty()) {
            return $featuredProjects;
        }

        return Project::query()->ordered()->take(4)->get();
    }

    /**
     * Resolve the configured hero image only when the file exists in the public directory.
     */
    protected function resolveHeroImageUrl(): ?string
    {
        $heroImagePath = config('portfolio.hero_image');

        if (! $heroImagePath || ! file_exists(public_path($heroImagePath))) {
            return null;
        }

        return asset($heroImagePath);
    }
}
