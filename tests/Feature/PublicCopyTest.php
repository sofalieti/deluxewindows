<?php

use App\Models\Webflow\DoorTypesWebflowItem;
use App\Models\Webflow\WindowsWebflowItem;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

test('the homepage shows corrected window, warranty and footer copy', function () {
    foreach ([
        'fiberglass' => 'Fiberglass is durable, low-maintenance, and pairs well with wood interiors. All fiberglass win',
        'steel' => 'Stainless steel profiles stand out with polished, weather-resistant finishes.',
    ] as $material => $excerpt) {
        WindowsWebflowItem::query()->create([
            'webflow_item_id' => 'copy-test-'.$material,
            'field_data' => [
                'slug' => $material.'-windows',
                'name' => ucfirst($material).' Windows',
                'parent-collection' => 'Windows',
                'property-listing---excerpt' => $excerpt,
            ],
        ]);
    }

    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toContain('<div>Contact Us</div>')
        ->not->toContain('Contacts Us', '>Aluminium</a', 'Aluminium windows are strong', 'All fiberglass win', 'Stainless steel profiles')
        ->toContain('Fiberglass is durable, low-maintenance, and pairs well with wood interiors.')
        ->toContain('Steel window frames offer slim profiles and clean sightlines.');

    $guarantee = view('partials.guarantee')->render();
    expect($guarantee)
        ->toContain('Full lifetime transferable warranty', '20-year warranty', '10-year warranty')
        ->not->toContain("\u{200D}", '<br', 'lifetime**');
});

test('the aluminum door name is consistent without changing its original URL', function () {
    $door = new DoorTypesWebflowItem(['field_data' => [
        'name' => 'Italwindows Aluminium Doors',
        'slug' => 'italwindows-aluminium-doors',
        'property-listing---about' => '<h2>Why Choose Italwindows Aluminium Doors</h2>',
    ]]);

    expect($door->publicFieldData())
        ->toMatchArray([
            'name' => 'Italwindows Aluminum Doors',
            'slug' => 'italwindows-aluminium-doors',
            'property-listing---about' => '<h2>Why Choose Italwindows Aluminum Doors</h2>',
        ]);
});
