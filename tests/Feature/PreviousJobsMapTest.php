<?php

test('public jobs map replaces the old widget wherever certifications are shown', function (string $path) {
    config(['services.google_maps.browser_key' => 'browser-test-key']);

    $this->get($path)
        ->assertOk()
        ->assertSee('data-jobs-map-canvas', false)
        ->assertSee('data-google-maps-key="browser-test-key"', false)
        ->assertSee('/data/previous-jobs.json?v=', false)
        ->assertSee('/webflow-overrides/previous-jobs-map.js?v=', false)
        ->assertSeeInOrder([
            'data-jobs-map-canvas',
            '*Sold by Felix in his previous capacity working with Bay Area Window Pros.',
        ], false)
        ->assertDontSee('Postal locations:')
        ->assertDontSee('elfsight-app-52cd283b-2339-4964-ade7-7ada818548f7');
})->with(['/', '/new-construction', '/doors?landing=1']);

test('jobs data contains only aggregate Bay Area locations and conserved counts', function () {
    $data = json_decode(file_get_contents(public_path('data/previous-jobs.json')), true, flags: JSON_THROW_ON_ERROR);

    expect($data['total'])->toBe(5418)
        ->and($data['postalAttribution']['name'])->toBe('GeoNames')
        ->and(array_sum(array_column($data['points'], 'count')))->toBe($data['total']);

    foreach ($data['points'] as $point) {
        expect(array_keys($point))->toBe(['lat', 'lng', 'count', 'areas'])
            ->and($point['lat'])->toBeGreaterThan(36.8)->toBeLessThan(39)
            ->and($point['lng'])->toBeGreaterThan(-124)->toBeLessThan(-121)
            ->and(array_sum(array_column($point['areas'], 'count')))->toBe($point['count']);

        foreach ($point['areas'] as $area) {
            expect(array_diff(array_keys($area), ['city', 'zip', 'count']))->toBe([])
                ->and($area['city'])->not->toBeIn(['Sacramento', 'Santa Cruz', 'Fresno', 'Chicago'])
                ->and($area['count'])->toBeGreaterThan(0);
        }
    }
});
