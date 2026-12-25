<?php

use App\Models\EmployeeSmsConsent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

function employeeSmsUser(bool $managesLeads = true): User
{
    $user = User::factory()->create();
    $user->forceFill(['permissions' => [
        'platform.index' => true,
        'platform.leads' => $managesLeads,
    ]])->save();

    return $user;
}

test('only signed-in staff with leads access can manage their own sms consent', function () {
    $url = route('platform.employee-sms.show');
    $this->get($url)->assertRedirect();
    $this->post($url)->assertRedirect();

    $this->actingAs(employeeSmsUser(false))->get($url)->assertForbidden();
    $this->post($url)->assertForbidden();
    $this->delete($url)->assertForbidden();
    expect(EmployeeSmsConsent::count())->toBe(0);
});

test('the mobile form presents an unchecked opt-in and links to public employee sms terms and privacy', function () {
    $this->actingAs(employeeSmsUser())
        ->get(route('platform.employee-sms.show'))
        ->assertOk()
        ->assertSee('type="checkbox" value="1" autocomplete="off"', false)
        ->assertDontSee('checked')
        ->assertSee('Message frequency may vary.')
        ->assertSee('Message and data rates may apply.')
        ->assertSee('Reply STOP to opt out or HELP for assistance.')
        ->assertSee('/privacy-policy#employee-sms-privacy')
        ->assertSee('/terms#employee-sms-terms');

    auth()->logout();
    $this->get('/privacy-policy')->assertOk()->assertSee('id="employee-sms-privacy"', false);
    $this->get('/terms')->assertOk()->assertSee('id="employee-sms-terms"', false);
});

test('sms consent requires explicit agreement and a signature for a valid mobile number', function () {
    $user = employeeSmsUser();
    $url = route('platform.employee-sms.store');
    $this->actingAs($user)->from($url)->post($url, ['phone' => '(650) 555-0101'])
        ->assertSessionHasErrors(['consent', 'signed_name']);
    $this->post($url, ['consent' => '1', 'signed_name' => 'Sam Rivera', 'phone' => '+44 7700 900123'])
        ->assertSessionHasErrors('phone');
    expect(EmployeeSmsConsent::count())->toBe(0);
});

test('sms consent is versioned, private, idempotent and can be replaced or withdrawn without sending texts', function () {
    Http::fake();
    $employee = employeeSmsUser();
    $other = employeeSmsUser();
    $url = route('platform.employee-sms.show');
    $payload = ['phone' => '(650) 555-0101', 'signed_name' => 'Sam Rivera', 'consent' => '1', 'user_id' => $other->id];

    $this->actingAs($employee)->post($url, $payload)->assertRedirect($url);
    $this->post($url, $payload)->assertRedirect($url);
    $first = EmployeeSmsConsent::query()->sole();
    expect($first->user_id)->toBe($employee->id)
        ->and($first->phone)->toBe('+16505550101')
        ->and($first->signed_name)->toBe('Sam Rivera')
        ->and($first->disclosure_version)->toBe(EmployeeSmsConsent::VERSION)
        ->and($first->disclosure)->toBe(EmployeeSmsConsent::DISCLOSURE)
        ->and($first->consented_at)->not->toBeNull()
        ->and(DB::table('employee_sms_consents')->where('id', $first->id)->value('phone'))->not->toBe('+16505550101');

    $this->actingAs($other)->get($url)->assertSee('No SMS consent is on file');
    $this->delete($url, ['user_id' => $employee->id])->assertRedirect($url);
    expect($first->refresh()->revoked_at)->toBeNull();

    $this->actingAs($employee)->get($url)->assertSee('0101')->assertDontSee('+16505550101');
    $this->post($url, array_replace($payload, ['phone' => '+1 650 555 0102']))->assertRedirect($url);
    expect($first->refresh()->revoked_at)->not->toBeNull();
    expect(EmployeeSmsConsent::query()->whereNull('revoked_at')->sole()->phone)->toBe('+16505550102');

    $this->delete($url)->assertRedirect($url);
    $this->delete($url)->assertRedirect($url);
    expect(EmployeeSmsConsent::count())->toBe(2)
        ->and(EmployeeSmsConsent::query()->whereNull('revoked_at')->count())->toBe(0);
    Http::assertNothingSent();
});
