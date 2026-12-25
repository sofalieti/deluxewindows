<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Lead;
use App\Services\ServiceAreaRegions;

/**
 * Phone number for a remarketing letter: the local city number when the lead's
 * city is known, otherwise the general site number.
 */
final class RemarketingContactPhone
{
    /**
     * @return array{phone_display: string, phone_tel: string, city_name: string|null}
     */
    public static function forLead(?Lead $lead): array
    {
        if ($lead === null) {
            return self::resolve();
        }

        return self::resolve(
            city: $lead->city,
            utmCity: $lead->metaValue('utm_city') ?: $lead->metaValue('first_utm_city'),
            platform: app(ServiceAreaRegions::class)->platformFromAttribution([
                'msclkid' => $lead->metaValue('msclkid'),
                'gclid' => $lead->metaValue('gclid'),
                'gbraid' => $lead->metaValue('gbraid'),
                'wbraid' => $lead->metaValue('wbraid'),
                'utm_source' => (string) ($lead->utm_source ?? ''),
            ]),
        );
    }

    /**
     * @return array{phone_display: string, phone_tel: string, city_name: string|null}
     */
    public static function resolve(?string $city = null, ?string $utmCity = null, ?string $platform = null): array
    {
        $regions = app(ServiceAreaRegions::class);

        foreach ([$city, $utmCity] as $value) {
            $resolved = $regions->resolveUtmCity($value, $platform);
            $region = $resolved['region'] ?? null;

            if (! is_array($region) || ($region['phone_tel'] ?? '') === '') {
                continue;
            }

            return [
                'phone_display' => $region['phone_display'],
                'phone_tel' => $region['phone_tel'],
                'city_name' => $resolved['name'] ?? null,
            ];
        }

        return [
            'phone_display' => site_phone_display(),
            'phone_tel' => site_phone_tel(),
            'city_name' => null,
        ];
    }
}
