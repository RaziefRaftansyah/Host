<?php

use App\Models\Project;

test('portfolio landing page shows featured projects', function () {
    Project::create([
        'title' => 'Company Profile Modern',
        'summary' => 'Website company profile dengan dashboard admin dan layout responsif.',
        'stack' => ['Laravel', 'Tailwind CSS'],
        'live_url' => 'https://example.com',
        'repository_url' => 'https://github.com/example/repo',
        'is_featured' => true,
        'sort_order' => 1,
    ]);

    $response = $this->get('/');

    $response
        ->assertOk()
        ->assertSee('Keahlian Programming')
        ->assertSee('Company Profile Modern');
});
