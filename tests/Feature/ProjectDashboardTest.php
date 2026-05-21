<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('verified users can create projects from dashboard', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $thumbnail = UploadedFile::fake()->image('thumbnail.jpg');
    $galleryImages = [
        UploadedFile::fake()->image('gallery-1.jpg'),
        UploadedFile::fake()->image('gallery-2.jpg'),
    ];

    $response = $this
        ->actingAs($user)
        ->post('/projects', [
            'title' => 'SaaS Analytics Dashboard',
            'summary' => 'Dashboard internal untuk memantau performa kampanye secara real-time.',
            'stack' => 'Backend API, Responsive UI, Relational Database',
            'thumbnail' => $thumbnail,
            'gallery_images' => $galleryImages,
            'live_url' => 'https://example.com/demo',
            'repository_url' => 'https://github.com/example/analytics',
            'sort_order' => 0,
            'is_featured' => '1',
        ]);

    $response->assertRedirect('/dashboard');

    $this->assertDatabaseHas('projects', [
        'title' => 'SaaS Analytics Dashboard',
        'is_featured' => true,
    ]);

    $project = Project::first();

    expect($project?->stack)->toBe(['Backend API', 'Responsive UI', 'Relational Database']);
    expect($project?->thumbnail_path)->not->toBeNull();
    expect($project?->gallery_images)->toHaveCount(2);

    Storage::disk('public')->assertExists($project->thumbnail_path);

    foreach ($project->gallery_images as $galleryImagePath) {
        Storage::disk('public')->assertExists($galleryImagePath);
    }
});
