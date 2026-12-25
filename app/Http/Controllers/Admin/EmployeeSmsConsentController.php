<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeSmsConsent;
use App\Models\User;
use App\Services\EmployeeSmsPreferences;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Orchid\Access\Impersonation;

class EmployeeSmsConsentController extends Controller
{
    public function __construct(private readonly EmployeeSmsPreferences $preferences) {}

    public function show(Request $request): Response
    {
        $user = $this->employee($request);

        return response()->view('admin.employee-sms-consent', [
            'consent' => $this->preferences->current($user),
            'disclosure' => EmployeeSmsConsent::DISCLOSURE,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->employee($request);
        $this->preferences->change($user, $this->preferences->validateOptIn($request));

        return redirect()->route('platform.employee-sms.show')->with('status', 'Your SMS consent was recorded.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->preferences->change($this->employee($request), null);

        return redirect()->route('platform.employee-sms.show')->with('status', 'Your SMS consent was withdrawn.');
    }

    private function employee(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasAnyAccess('platform.leads') && ! Impersonation::isSwitch(), 403);

        return $user;
    }
}
