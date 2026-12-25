<?php

use App\Models\LsaLeadComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Orchid\Platform\Http\Middleware\Access;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();

    config()->set('services.google_lsa', [
        'client_id' => 'lsa-client',
        'client_secret' => 'lsa-secret',
        'refresh_token' => 'lsa-refresh',
        'manager_customer_id' => '1234567890',
        'customer_id' => '999',
        'oauth_token_url' => 'https://oauth2.test/token',
        'oauth_redirect_uri' => 'http://localhost',
        'oauth_state' => 'state',
        'api_base_url' => 'https://localservices.test',
    ]);

    config()->set('services.google_ads.developer_token', 'dev-token');
    config()->set('services.google_ads.api_base_url', 'https://googleads.test');
    config()->set('services.google_ads.api_version', 'v25');
    config()->set('services.google_ads.client_id', '');
    config()->set('services.google_ads.client_secret', '');
    config()->set('services.google_ads.refresh_token', '');
    config()->set('services.google_ads.login_customer_id', '');
    config()->set('services.google_ads.customer_id', '');
});

test('the lsa menu lists calls and messages from google ads', function () {
    fakeLsa([
        'results' => [
            ['localServicesLead' => lsaPhoneLead()],
            ['localServicesLead' => lsaMessageLead()],
        ],
    ]);

    $this->withoutMiddleware(Access::class)
        ->actingAs(lsaAdmin())
        ->get(route('platform.lsa'))
        ->assertOk()
        ->assertSee('Maria Lopez')
        ->assertSee('Sam Rivera')
        ->assertSee('Calls')
        ->assertSee('Messages')
        ->assertDontSee('lsa-refresh')
        ->assertDontSee('dev-token');

    Http::assertSent(function ($request) {
        return str_contains($request->url(), '/customers/999/googleAds:search')
            && $request->hasHeader('developer-token', 'dev-token')
            && $request->hasHeader('login-customer-id', '1234567890');
    });
});

test('a call can be played, kept, or disputed', function () {
    fakeLsa();

    $this->withoutMiddleware(Access::class)
        ->actingAs(lsaAdmin())
        ->get(route('platform.lsa.lead', ['customer' => '999', 'lead' => '42']))
        ->assertOk()
        ->assertSee('Maria Lopez')
        ->assertSee('extension 013')
        ->assertSee('Called about vinyl')
        ->assertSee('lsa/999/42/recording/7')
        ->assertDontSee('googleads.test/recordings/7');

    $this->actingAs(lsaAdmin())
        ->get(route('platform.lsa.recording', ['customer' => '999', 'lead' => '42', 'conversation' => '7']))
        ->assertOk()
        ->assertHeader('content-type', 'audio/mpeg');

    $this->withoutMiddleware(Access::class)
        ->actingAs(lsaAdmin())
        ->post(route('platform.lsa.lead', ['customer' => '999', 'lead' => '42', 'method' => 'markValid']), [
            'reason' => 'SERVICE_RELATED',
        ])
        ->assertRedirect();

    Http::assertSent(function ($request) {
        return str_contains($request->url(), 'localServicesLeads/42:provideLeadFeedback')
            && ($request->data()['surveyAnswer'] ?? '') === 'SATISFIED'
            && ($request->data()['surveySatisfied']['surveySatisfiedReason'] ?? '') === 'SERVICE_RELATED';
    });

    $this->withoutMiddleware(Access::class)
        ->actingAs(lsaAdmin())
        ->post(route('platform.lsa.lead', ['customer' => '999', 'lead' => '42', 'method' => 'dispute']), [
            'reason' => 'SPAM',
        ])
        ->assertRedirect();

    Http::assertSent(function ($request) {
        return str_contains($request->url(), 'localServicesLeads/42:provideLeadFeedback')
            && ($request->data()['surveyAnswer'] ?? '') === 'DISSATISFIED'
            && ($request->data()['surveyDissatisfied']['surveyDissatisfiedReason'] ?? '') === 'SPAM';
    });
});

test('a message lead can be answered and commented on', function () {
    fakeLsa();
    $admin = lsaAdmin();

    $this->withoutMiddleware(Access::class)
        ->actingAs($admin)
        ->post(route('platform.lsa.lead', ['customer' => '999', 'lead' => '43', 'method' => 'reply']), [
            'message' => 'We can measure on Thursday.',
        ])
        ->assertRedirect();

    Http::assertSent(function ($request) {
        $conversation = $request->data()['conversations'][0] ?? [];

        return str_contains($request->url(), '/customers/999/localServices:appendLeadConversation')
            && ($conversation['localServicesLead'] ?? '') === 'customers/999/localServicesLeads/43'
            && ($conversation['text'] ?? '') === 'We can measure on Thursday.';
    });

    $this->withoutMiddleware(Access::class)
        ->actingAs($admin)
        ->post(route('platform.lsa.lead', ['customer' => '999', 'lead' => '43', 'method' => 'addComment']), [
            'body' => 'Asked for a six-window quote.',
        ])
        ->assertRedirect();

    expect(LsaLeadComment::query()->where('google_lead_id', '43')->value('body'))
        ->toBe('Asked for a six-window quote.');

    $this->withoutMiddleware(Access::class)
        ->actingAs($admin)
        ->get(route('platform.lsa.lead', ['customer' => '999', 'lead' => '43']))
        ->assertOk()
        ->assertSee('Need a quote for six windows')
        ->assertSee('Asked for a six-window quote.')
        ->assertSee('Reply to the customer');
});

test('a recording address outside google is not fetched', function () {
    fakeLsa(recordingUrl: 'https://evil.test/secret.mp3');

    $this->actingAs(lsaAdmin())
        ->get(route('platform.lsa.recording', ['customer' => '999', 'lead' => '42', 'conversation' => '7']))
        ->assertStatus(502);

    Http::assertNotSent(fn ($request) => str_contains($request->url(), 'evil.test'));
});

test('expired google sign-in on the lsa screen shows one reconnect prompt', function () {
    config()->set('services.google_lsa.direct_access', true);
    config()->set('services.google_lsa.customer_ids', '1043033980,7623192097');
    Http::preventStrayRequests();
    Http::fake([
        'https://oauth2.test/token' => Http::response(['error' => 'invalid_grant'], 400),
    ]);

    $this->withoutMiddleware(Access::class)
        ->actingAs(lsaAdmin())
        ->get(route('platform.lsa'))
        ->assertOk()
        ->assertSee('Google sign-in expired. Connect the Ads account again.')
        ->assertSee('Connect the Google account that has Ads access')
        ->assertSee('Reconnect Google Ads')
        ->assertDontSee('Could not load LSA account 104-303-3980')
        ->assertDontSee('Could not load LSA account 762-319-2097')
        ->assertDontSee('lsa-refresh');

    Http::assertSent(fn ($request) => $request->url() === 'https://oauth2.test/token');
    Http::assertNotSent(fn ($request) => str_contains($request->url(), 'googleAds:search'));
});

test('the lsa screen explains a missing connection without calling google', function () {
    config()->set('services.google_ads.developer_token', '');
    config()->set('services.google_lsa.refresh_token', '');
    Http::fake();

    $this->withoutMiddleware(Access::class)
        ->actingAs(lsaAdmin())
        ->get(route('platform.lsa'))
        ->assertOk()
        ->assertSee('Google Ads developer token is not set.')
        ->assertDontSee('lsa-secret');

    Http::assertNothingSent();
});

function lsaAdmin(): User
{
    $user = User::factory()->create();
    $user->forceFill([
        'permissions' => [
            'platform.index' => true,
            'platform.leads' => true,
        ],
    ])->save();

    return $user;
}

function fakeLsa(?array $list = null, string $recordingUrl = 'https://googleads.test/recordings/7'): void
{
    Http::preventStrayRequests();
    Http::fake(function ($request) use ($list, $recordingUrl) {
        $url = $request->url();

        if (str_contains($url, 'oauth2.test/token')) {
            return Http::response(['access_token' => 'access-token', 'expires_in' => 3600]);
        }

        if (str_contains($url, 'googleAds:search')) {
            $query = (string) ($request->data()['query'] ?? '');
            if (str_contains($query, 'local_services_lead_conversation')) {
                return Http::response(['results' => [[
                    'localServicesLeadConversation' => [
                        'id' => '7',
                        'conversationChannel' => str_contains($query, 'localServicesLeads/43') ? 'MESSAGE' : 'PHONE_CALL',
                        'participantType' => 'CONSUMER',
                        'eventDateTime' => '2026-12-01 09:16:00',
                        'phoneCallDetails' => [
                            'callDurationMillis' => '95000',
                            'callRecordingUrl' => $recordingUrl,
                        ],
                        'messageDetails' => [
                            'text' => str_contains($query, 'localServicesLeads/43') ? 'Need a quote for six windows' : '',
                        ],
                    ],
                ]]]);
            }

            if (str_contains($query, 'local_services_lead.id = 43')) {
                return Http::response(['results' => [[
                    'localServicesLead' => lsaMessageLead(),
                ]]]);
            }

            if (str_contains($query, 'local_services_lead.id = 42')) {
                return Http::response(['results' => [[
                    'localServicesLead' => lsaPhoneLead(),
                ]]]);
            }

            return Http::response($list ?? ['results' => []]);
        }

        if (str_contains($url, ':provideLeadFeedback')) {
            return Http::response(['creditIssuanceDecision' => 'SUCCESS_NOT_REACHED_THRESHOLD']);
        }

        if (str_contains($url, 'appendLeadConversation')) {
            return Http::response(['responses' => [[
                'localServicesLeadConversation' => 'customers/999/localServicesLeadConversations/8',
            ]]]);
        }

        if (str_contains($url, 'googleads.test/recordings/7')) {
            return Http::response('fake-audio', 200, ['Content-Type' => 'audio/mpeg']);
        }

        return Http::response('unexpected', 500);
    });
}

function lsaPhoneLead(): array
{
    return [
        'resourceName' => 'customers/999/localServicesLeads/42',
        'id' => '42',
        'leadType' => 'PHONE_CALL',
        'leadStatus' => 'ACTIVE',
        'creationDateTime' => '2026-12-01 09:15:00',
        'leadCharged' => true,
        'leadFeedbackSubmitted' => false,
        'contactDetails' => [
            'phoneNumber' => '+16505550100',
            'consumerName' => 'Maria Lopez',
            'phoneNumberExtension' => '013',
        ],
        'creditDetails' => ['creditState' => 'PENDING'],
        'note' => ['description' => 'Called about vinyl'],
    ];
}

function lsaMessageLead(): array
{
    return [
        'resourceName' => 'customers/999/localServicesLeads/43',
        'id' => '43',
        'leadType' => 'MESSAGE',
        'leadStatus' => 'NEW',
        'creationDateTime' => '2026-12-02 11:00:00',
        'leadCharged' => true,
        'leadFeedbackSubmitted' => false,
        'contactDetails' => [
            'phoneNumber' => '+16505550199',
            'consumerName' => 'Sam Rivera',
        ],
        'creditDetails' => ['creditState' => ''],
        'note' => ['description' => ''],
    ];
}
