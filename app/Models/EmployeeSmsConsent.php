<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSmsConsent extends Model
{
    public const VERSION = 'employee-sms-v1';

    public const PROGRAM = 'automated internal SMS alerts from Deluxe Windows, Inc. about new leads, appointment changes, and tasks that need your attention';

    public const DISCLOSURE = 'I agree to receive '.self::PROGRAM.'. Message frequency may vary. Message and data rates may apply. Reply STOP to opt out or HELP for assistance. Consent is voluntary and is not required for employment. By checking this box and submitting this form, I sign this consent electronically.';

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'phone', 'signed_name', 'disclosure_version', 'disclosure', 'consented_at', 'revoked_at',
    ];

    protected $hidden = ['phone', 'signed_name'];

    protected function casts(): array
    {
        return [
            'phone' => 'encrypted',
            'signed_name' => 'encrypted',
            'consented_at' => 'immutable_datetime',
            'revoked_at' => 'immutable_datetime',
        ];
    }
}
