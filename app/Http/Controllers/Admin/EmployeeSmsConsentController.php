<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeSmsConsent;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Orchid\Access\Impersonation;

class EmployeeSmsConsentController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $this->employee($request);

        return response()->view('admin.employee-sms-consent', [
            'consent' => $this->activeConsents($user)->latest('id')->first(),
            'disclosure' => EmployeeSmsConsent::DISCLOSURE,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->employee($request);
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
        $phone = '+1'.$parts[1];

        DB::transaction(function () use ($user, $phone, $validated): void {
            User::query()->lockForUpdate()->findOrFail($user->getKey());
            $current = $this->activeConsents($user)->latest('id')->first();
            if ($current?->phone === $phone && $current->disclosure_version === EmployeeSmsConsent::VERSION) {
                return;
            }

            $time = now();
            $this->activeConsents($user)->update(['revoked_at' => $time]);

            EmployeeSmsConsent::create([
                'user_id' => $user->getKey(),
                'phone' => $phone,
                'signed_name' => $validated['signed_name'],
                'disclosure_version' => EmployeeSmsConsent::VERSION,
                'disclosure' => EmployeeSmsConsent::DISCLOSURE,
                'consented_at' => $time,
            ]);
        });

        return redirect()->route('platform.employee-sms.show')->with('status', 'Your SMS consent was recorded.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $this->employee($request);

        DB::transaction(function () use ($user): void {
            User::query()->lockForUpdate()->findOrFail($user->getKey());
            $this->activeConsents($user)->update(['revoked_at' => now()]);
        });

        return redirect()->route('platform.employee-sms.show')->with('status', 'Your SMS consent was withdrawn.');
    }

    private function employee(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasAnyAccess('platform.leads') && ! Impersonation::isSwitch(), 403);

        return $user;
    }

    /** @return Builder<EmployeeSmsConsent> */
    private function activeConsents(User $user): Builder
    {
        return EmployeeSmsConsent::query()->where('user_id', $user->getKey())->whereNull('revoked_at');
    }
}
