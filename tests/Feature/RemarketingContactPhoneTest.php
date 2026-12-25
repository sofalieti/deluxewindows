<?php

declare(strict_types=1);

use App\Models\Lead;
use App\Support\RemarketingContactPhone;

test('remarketing phone falls back to the general site number when the city is unknown', function () {
    $phone = RemarketingContactPhone::resolve();

    expect($phone['phone_display'])->toBe(site_phone_display())
        ->and($phone['phone_tel'])->toBe(site_phone_tel())
        ->and($phone['city_name'])->toBeNull();
});

test('remarketing phone uses the local number for a known city name', function (string $city, string $display, string $tel) {
    $phone = RemarketingContactPhone::resolve(city: $city);

    expect($phone['phone_display'])->toBe($display)
        ->and($phone['phone_tel'])->toBe($tel)
        ->and($phone['city_name'])->not->toBeNull();
})->with([
    'Oakland' => ['Oakland', '(510) 244-6500', '+15102446500'],
    'San Jose' => ['san jose', '(408) 516-1200', '+14085161200'],
    'Burlingame slug' => ['burlingame', '(650) 461-4446', '+16504614446'],
]);

test('remarketing phone uses utm_city when the form city is empty', function () {
    $phone = RemarketingContactPhone::resolve(utmCity: 'palo-alto');

    expect($phone['phone_display'])->toBe('(650) 461-4446')
        ->and($phone['city_name'])->toBe('Palo Alto');
});

test('remarketing phone prefers the form city over utm_city', function () {
    $phone = RemarketingContactPhone::resolve(city: 'Oakland', utmCity: 'san-jose');

    expect($phone['phone_display'])->toBe('(510) 244-6500')
        ->and($phone['city_name'])->toBe('Oakland');
});

test('remarketing phone reads city and utm_city from a lead', function () {
    $lead = new Lead([
        'city' => '',
        'utm_source' => 'google',
        'meta' => ['utm_city' => 'fremont', 'gclid' => 'test-click'],
    ]);

    $phone = RemarketingContactPhone::forLead($lead);

    expect($phone['phone_display'])->toBe('(510) 244-6500')
        ->and($phone['city_name'])->toBe('Fremont');
});
