<?php

declare(strict_types=1);

use App\Models\Lead;
use App\Support\CompetitorCompare;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\postJson;

uses(RefreshDatabase::class);

test('the generic compare page hides competitor names and stays out of search', function () {
    $html = $this->get('/compare')->assertOk()->getContent();

    expect($html)
        ->toContain('name="robots" content="noindex,nofollow"')
        ->toContain('How Does Deluxe Windows Compare?')
        ->toContain('Ask any other installer')
        ->toContain('name="compared_with" value="generic"')
        ->toContain('name="form_id" value="compare"')
        ->toContain('class="form-block-2 w-form"')
        ->toContain('class="field-label"')
        ->toContain('class="inside-input-button text-light w-button"')
        ->toContain('Do you already have a quote from another company?')
        ->not->toContain('Comparing Deluxe Windows and Bay Area Window Pros?')
        ->not->toContain('is a trademark of its owner');

    expect(config('services.sitemap.excluded_paths'))->toContain('/compare');
});

test('a whitelisted competitor name is rendered and an unknown value is not', function () {
    $named = $this->get('/compare?vs=bay-area-window-pros')->assertOk()->getContent();

    expect($named)
        ->toContain('Comparing Deluxe Windows and Bay Area Window Pros?')
        ->toContain('Deluxe Windows vs. Bay Area Window Pros | Compare Before You Choose')
        ->toContain('Ask Bay Area Window Pros')
        ->toContain('Have a Quote from Bay Area Window Pros?')
        ->toContain('Bay Area Window Pros is a trademark of its owner.')
        ->toContain('name="compared_with" value="bay-area-window-pros"')
        ->toContain('compared_with: "bay-area-window-pros"');

    $this->get('/compare?vs=caldwells-doors')
        ->assertOk()
        ->assertSee("Comparing Deluxe Windows and Caldwell's Doors?")
        ->assertSee('Before you sign with a door company')
        ->assertSee('Entry, patio, and multi-slide doors');

    $unknown = $this->get('/compare?vs=lumber%20company')->assertOk()->getContent();

    expect($unknown)
        ->toContain('How Does Deluxe Windows Compare?')
        ->toContain('name="compared_with" value="generic"')
        ->not->toContain('lumber');

    expect(CompetitorCompare::acceptedSlug('bay area window pros'))->toBe('generic')
        ->and(CompetitorCompare::acceptedSlug('renewal-by-andersen'))->toBe('renewal-by-andersen');
});

test('a compare form stores the whitelisted competitor and the quote answer', function () {
    postJson('/contact-form', [
        'Name' => 'Ada Lovelace',
        'Phone' => '6505551212',
        'Email' => 'ada@example.com',
        'form_id' => 'compare',
        'window_count' => '3-5',
        'compared_with' => 'bay-area-window-pros',
        'audience_answers' => [[
            'question' => 'Do you already have a quote from another company?',
            'answer' => 'Yes',
        ]],
        'page_url' => 'https://www.deluxewindows.com/compare?vs=bay-area-window-pros',
    ])->assertOk()->assertJson(['ok' => true, 'spam' => false]);

    $lead = Lead::query()->sole();

    expect($lead->meta['compared_with'] ?? null)->toBe('bay-area-window-pros')
        ->and($lead->meta['window_count'] ?? null)->toBe('3-5')
        ->and($lead->meta['form_id'] ?? null)->toBe('compare')
        ->and($lead->message)->toContain('Compared with: Bay Area Window Pros')
        ->and($lead->message)->toContain('Do you already have a quote from another company? Yes');
});

test('an unlisted competitor value is stored as generic and never copied into the lead', function () {
    postJson('/contact-form', [
        'Name' => 'Grace Hopper',
        'Phone' => '6505551213',
        'Email' => 'grace@example.com',
        'form_id' => 'compare',
        'window_count' => '2',
        'compared_with' => 'lumber company <script>',
        'page_url' => 'https://www.deluxewindows.com/compare?vs=lumber+company',
    ])->assertOk();

    $lead = Lead::query()->sole();

    expect($lead->meta['compared_with'] ?? null)->toBe('generic')
        ->and($lead->message)->toContain('Compared with: other installers')
        ->and($lead->message)->not->toContain('lumber')
        ->and($lead->message)->not->toContain('script');
});
