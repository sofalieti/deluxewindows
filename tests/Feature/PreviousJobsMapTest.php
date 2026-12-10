<?php

test('public jobs map replaces the old widget wherever certifications are shown', function (string $path) {
    config(['services.google_maps.browser_key' => 'browser-test-key']);

    $this->get($path)
        ->assertOk()
        ->assertSee('data-jobs-map-canvas', false)
        ->assertSee('data-google-maps-key="browser-test-key"', false)
        ->assertSee('/data/previous-jobs.json?v=', false)
        ->assertSee('/webflow-overrides/previous-jobs-map.js?v=', false)
        ->assertSee('Dashed circles show approximate locations.')
        ->assertSeeInOrder([
            'data-jobs-map-canvas',
            '<p class="jobs-map-credit">*Sold by Felix in his previous capacity working with Bay Area Window Pros.</p>',
            '<noscript><p class="jobs-map-status">',
        ], false)
        ->assertDontSee('Postal locations:')
        ->assertDontSee('elfsight-app-52cd283b-2339-4964-ade7-7ada818548f7');
})->with(['/', '/new-construction', '/doors?landing=1']);

test('job details conserve all counts and contain no customer identifiers', function () {
    $data = json_decode(file_get_contents(public_path('data/previous-jobs.json')), true, flags: JSON_THROW_ON_ERROR);

    expect($data['total'])->toBe(5418)
        ->and($data['postalAttribution']['name'])->toBe('GeoNames')
        ->and($data['addressAttribution']['name'])->toContain('Overture Maps Foundation')
        ->and(array_sum(array_column($data['points'], 'count')))->toBe($data['total'])
        ->and(array_sum(array_column($data['towns'], 'count')))->toBe($data['total']);

    $cityCounts = [];
    $byPrecision = [];
    foreach ($data['points'] as $point) {
        expect(array_keys($point))->toBe(['lat', 'lng', 'precision', 'count', 'areas'])
            ->and($point['precision'])->toBeIn(['address', 'street', 'postal', 'city'])
            ->and($point['lat'])->toBeGreaterThan(36.8)->toBeLessThan(39)
            ->and($point['lng'])->toBeGreaterThan(-124)->toBeLessThan(-121)
            ->and(array_sum(array_column($point['areas'], 'count')))->toBe($point['count']);

        $precision = $point['precision'];
        $byPrecision[$precision] = ($byPrecision[$precision] ?? 0) + $point['count'];
        foreach ($point['areas'] as $area) {
            expect(array_keys($area))->toBe(['city', 'count', 'projects'])
                ->and($area['city'])->not->toBeIn(['Sacramento', 'Santa Cruz', 'Fresno', 'Chicago'])
                ->and($area['count'])->toBeGreaterThan(0)
                ->and($area['projects'])->toHaveCount($area['count']);

            $slug = \Illuminate\Support\Str::slug($area['city']);
            $cityCounts[$slug] = ($cityCounts[$slug] ?? 0) + $area['count'];
            foreach ($area['projects'] as $project) {
                expect(array_diff(array_keys($project), ['year', 'windows', 'doors']))->toBe([]);
                foreach ($project as $value) {
                    expect($value)->toBeInt()->toBeGreaterThanOrEqual(0);
                }
            }
        }
    }

    expect($byPrecision['address'])->toBeGreaterThan(4000)
        ->and(array_sum($byPrecision))->toBe($data['total']);

    foreach ($data['towns'] as $slug => $town) {
        expect($town['count'])->toBe($cityCounts[$slug] ?? 0)
            ->and($town['center']['lat'])->toBeGreaterThan(36.8)->toBeLessThan(39)
            ->and($town['center']['lng'])->toBeGreaterThan(-124)->toBeLessThan(-121);
    }

    $serviceCities = json_decode(file_get_contents(database_path('data/service-area-regions.json')), true)['cities'];
    expect(array_diff_key($serviceCities, $data['towns']))->toBe([]);
});

test('a town landing page shows its own count before client-side personalization', function () {
    $this->get('/window-replacement/oakland')->assertOk()
        ->assertSee('5,418 completed Bay Area projects')
        ->assertSee('306 in Oakland');
});
