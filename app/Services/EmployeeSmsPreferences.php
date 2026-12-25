<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EmployeeSmsConsent;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class EmployeeSmsPreferences
{
    /** @return array{phone: string, signed_name: string} */
    public function validateOptIn(Request $request): array
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:32'],
            'signed_name' => ['required', 'string', 'max:120'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Check the box only if you agree to receive these SMS alerts.',
        ]);
        $number = preg_replace('/[\s().-]+/', '', $validated['phone']);
        if (! preg_match('/\A(?:\+?1)?([2-9][0-9]{2}[2-9][0-9]{6})\z/', $number, $parts)) {
            throw ValidationException::withMessages(['phone' => 'Enter a valid US or Canadian mobile number.']);
        }

        return ['phone' => '+1'.$parts[1], 'signed_name' => $validated['signed_name']];
    }

    public function current(User $user): ?EmployeeSmsConsent
    {
        return $this->active($user)->latest('id')->first();
    }

    /**
     * A null opt-in withdraws consent. For email confirmations, reject a stale link
     * if the employee changed their preference while the link was pending.
     *
     * @param  array{phone: string, signed_name: string}|null  $optIn
     */
    public function change(User $user, ?array $optIn, ?int $expected = null, bool $checkExpected = false): bool
    {
        return DB::transaction(function () use ($user, $optIn, $expected, $checkExpected): bool {
            User::query()->lockForUpdate()->findOrFail($user->getKey());
            $current = $this->current($user);
            if ($checkExpected && $current?->id !== $expected) {
                return false;
            }
            if ($optIn !== null && $current?->phone === $optIn['phone'] && $current->disclosure_version === EmployeeSmsConsent::VERSION) {
                return true;
            }

            $time = now();
            $this->active($user)->update(['revoked_at' => $time]);

            if ($optIn !== null) {
                EmployeeSmsConsent::create([
                    ...$optIn,
                    'user_id' => $user->getKey(),
                    'disclosure_version' => EmployeeSmsConsent::VERSION,
                    'disclosure' => EmployeeSmsConsent::DISCLOSURE,
                    'consented_at' => $time,
                ]);
            }

            return true;
        });
    }

    /** @return Builder<EmployeeSmsConsent> */
    private function active(User $user): Builder
    {
        return EmployeeSmsConsent::query()->where('user_id', $user->getKey())->whereNull('revoked_at');
    }
}
