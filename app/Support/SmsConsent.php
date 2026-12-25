<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Contact;

final class SmsConsent
{
    public const DISCLOSURE = 'I agree to receive SMS messages from Deluxe Windows regarding my inquiries, estimates, appointments, project updates, and customer support. Message frequency may vary. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.';

    // Keep existing versions in stored records when the public disclosure changes.
    public const VERSION = 'website-sms-v1';

    public static function previewEnabled(): bool
    {
        return (request()->query()['ringcentral'] ?? null) === 'true';
    }

    /** @return array{sms_consent?: bool, sms_consent_at?: string, sms_consent_version?: string, sms_consent_phone?: string} */
    public static function metadata(mixed $value, ?string $phone, bool $presented = false): array
    {
        if ($value === null && ! $presented) {
            return [];
        }

        $number = self::phone($phone);
        if (! in_array($value, [true, 1, '1'], true) || $number === '') {
            return ['sms_consent' => false];
        }

        return [
            'sms_consent' => true,
            'sms_consent_at' => now()->toIso8601String(),
            'sms_consent_version' => self::VERSION,
            'sms_consent_phone' => $number,
        ];
    }

    public static function label(?array $meta, ?string $phone): string
    {
        return match ($meta['sms_consent'] ?? null) {
            true => ($meta['sms_consent_phone'] ?? null) === self::phone($phone)
                ? 'Opted in'
                : 'Opted in for a different phone number',
            false => 'Not opted in',
            default => 'Not recorded',
        };
    }

    private static function phone(?string $phone): string
    {
        $digits = Contact::normalizePhone($phone) ?? '';

        return strlen($digits) === 11 && str_starts_with($digits, '1')
            ? substr($digits, 1)
            : $digits;
    }
}
