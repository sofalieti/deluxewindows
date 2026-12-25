<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Mail\EmployeeSmsConfirmationMail;
use App\Models\EmployeeSmsConsent;
use App\Models\User;
use App\Services\EmployeeSmsPreferences;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class PublicEmployeeSmsConsentController extends Controller
{
    public function __construct(private readonly EmployeeSmsPreferences $preferences) {}

    public function show(): Response
    {
        return $this->page();
    }

    public function requestConfirmation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'intent' => ['required', 'in:subscribe,withdraw'],
        ]);
        $optIn = $validated['intent'] === 'subscribe' ? $this->preferences->validateOptIn($request) : null;
        $email = strtolower($validated['email']);

        RateLimiter::attempt('employee-sms:mail:'.hash('sha256', $email), 3, function () use ($email, $optIn): void {
            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
            if (! $user?->hasAnyAccess('platform.leads')) {
                return;
            }

            $token = bin2hex(random_bytes(32));
            $key = $this->cacheKey($token);
            Cache::put($key, Crypt::encrypt([
                'user_id' => $user->getKey(),
                'email' => $email,
                'opt_in' => $optIn,
                'version' => EmployeeSmsConsent::VERSION,
                'current_id' => $this->preferences->current($user)?->id,
            ]), now()->addMinutes(30));

            try {
                $url = rtrim((string) config('app.url'), '/').route('employee-sms.confirm', ['token' => $token], false);
                Mail::to($user->email)->send(new EmployeeSmsConfirmationMail($url, $optIn === null));
            } catch (Throwable $exception) {
                Cache::forget($key);
                report($exception);
            }
        }, 3600);

        return redirect()->route('employee-sms.show')->with('status',
            'If this email belongs to an eligible employee account, check its inbox for a confirmation link. Your preferences have not changed yet.');
    }

    public function showConfirmation(string $token): Response|RedirectResponse
    {
        $pending = $this->pending($this->cacheKey($token));

        return $pending === null
            ? $this->expired()
            : $this->page([
                'confirmation' => $token,
                'lastFour' => $pending['opt_in'] === null ? null : substr($pending['opt_in']['phone'], -4),
            ]);
    }

    public function confirm(string $token): RedirectResponse
    {
        $key = $this->cacheKey($token);
        $message = Cache::lock($key.':processing', 30)->get(function () use ($key): ?string {
            $pending = $this->pending($key);
            if ($pending === null) {
                return null;
            }

            $user = User::query()->find($pending['user_id']);
            if (! $user?->hasAnyAccess('platform.leads') || strtolower($user->email) !== $pending['email']) {
                Cache::forget($key);

                return null;
            }

            $saved = $this->preferences->change($user, $pending['opt_in'], $pending['current_id'], checkExpected: true);
            Cache::forget($key);
            if (! $saved) {
                return null;
            }

            return $pending['opt_in'] === null ? 'Your SMS consent was withdrawn.' : 'Your SMS consent was recorded.';
        });

        return is_string($message)
            ? redirect()->route('employee-sms.show')->with('status', $message)
            : $this->expired();
    }

    private function cacheKey(string $token): string
    {
        return 'employee-sms:confirm:'.hash('sha256', $token);
    }

    private function pending(string $key): ?array
    {
        $encrypted = Cache::get($key);
        if (! is_string($encrypted)) {
            return null;
        }

        try {
            $pending = Crypt::decrypt($encrypted);
        } catch (DecryptException) {
            return null;
        }

        return $pending['opt_in'] === null || $pending['version'] === EmployeeSmsConsent::VERSION ? $pending : null;
    }

    private function expired(): RedirectResponse
    {
        return redirect()->route('employee-sms.show')->with('status',
            'This link had expired, was already used, or no longer applies. Submit the form to request a new link.');
    }

    private function page(array $data = []): Response
    {
        return response()->view('admin.employee-sms-consent', [
            'publicForm' => true,
            'consent' => null,
            'disclosure' => EmployeeSmsConsent::DISCLOSURE,
            ...$data,
        ])->withHeaders(['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer']);
    }
}
