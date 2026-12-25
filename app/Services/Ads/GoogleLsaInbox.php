<?php

declare(strict_types=1);

namespace App\Services\Ads;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Local Services leads through the Google Ads API: calls, messages,
 * charge feedback, and replies.
 *
 * @see https://developers.google.com/google-ads/api/docs/local-services-ads
 */
final class GoogleLsaInbox
{
    private const TOKEN_CACHE_KEY = 'google-lsa-inbox:access-token';

    /** @var array<string, string> */
    public const DISPUTE_REASONS = [
        'SPAM' => 'Spam',
        'DUPLICATE' => 'Duplicate lead',
        'GEO_MISMATCH' => 'Outside our service area',
        'JOB_TYPE_MISMATCH' => 'Wrong type of job',
        'NOT_READY_TO_BOOK' => 'Not ready to book',
        'SOLICITATION' => 'Solicitation',
        'OTHER_DISSATISFIED_REASON' => 'Other',
    ];

    /** @var array<string, string> */
    public const VALID_REASONS = [
        'SERVICE_RELATED' => 'Valid lead',
        'BOOKED_CUSTOMER' => 'Booked',
        'LIKELY_BOOKED_CUSTOMER' => 'Likely to book',
        'HIGH_VALUE_SERVICE' => 'High-value job',
    ];

    public function __construct(
        private readonly GoogleLsaClient $reporting,
    ) {}

    public function unavailableReason(): ?string
    {
        if (! $this->usesDirectAccess() && $this->developerToken() === '') {
            return 'Google Ads developer token is not set.';
        }

        if ($this->usesDirectAccess()) {
            $version = (string) config('services.google_ads.api_version', 'v25');
            if (! preg_match('/^v(\d+)$/', $version, $parts) || (int) $parts[1] < 25) {
                return 'Direct Local Services access requires Google Ads API v25 or later.';
            }

            if ($this->directCustomerIds() === []) {
                return 'Set GOOGLE_LSA_CUSTOMER_IDS to the comma-separated 10-digit Local Services advertiser IDs.';
            }
        }

        if ($this->credentials() === null) {
            return 'Local Services is not connected. Approve the Google account that can open this Ads account.';
        }

        if (! $this->usesDirectAccess() && $this->reporting->managerCustomerId() === '' && $this->configuredCustomerId() === '') {
            return 'Set GOOGLE_LSA_MANAGER_CUSTOMER_ID to the 10-digit Google Ads manager id.';
        }

        return null;
    }

    public function usesDirectAccess(): bool
    {
        return (bool) config('services.google_lsa.direct_access', false);
    }

    public function clearAccessTokenCache(): void
    {
        Cache::forget(self::TOKEN_CACHE_KEY);
    }

    /** @return list<string> */
    public function verifyDirectAccess(): array
    {
        $this->assertReady();
        $customers = $this->directCustomerIds();
        foreach ($customers as $customerId) {
            try {
                $this->search($customerId, 'SELECT local_services_lead.id FROM local_services_lead LIMIT 1');
            } catch (ConnectionException|RuntimeException $exception) {
                throw new RuntimeException('Customer '.$customerId.': '.$exception->getMessage(), previous: $exception);
            }
        }

        return $customers;
    }

    /**
     * @return array{leads: list<array<string, mixed>>, warnings: list<string>}
     */
    public function leadList(int $days, ?string $type): array
    {
        $this->assertReady();
        $this->accessToken();
        $days = in_array($days, [7, 30, 90], true) ? $days : 30;
        $type = in_array($type, ['PHONE_CALL', 'MESSAGE'], true) ? $type : null;
        $since = now()
            ->timezone((string) config('app.timezone', 'America/Los_Angeles'))
            ->subDays($days - 1)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $leads = [];
        $warnings = [];
        foreach ($this->accounts() as $customerId => $businessName) {
            $customerId = (string) $customerId;
            $query = <<<GAQL
                SELECT
                  customer.descriptive_name,
                  customer.time_zone,
                  local_services_lead.id,
                  local_services_lead.resource_name,
                  local_services_lead.lead_type,
                  local_services_lead.lead_status,
                  local_services_lead.creation_date_time,
                  local_services_lead.lead_charged,
                  local_services_lead.lead_feedback_submitted,
                  local_services_lead.contact_details,
                  local_services_lead.credit_details.credit_state,
                  local_services_lead.note.description
                FROM local_services_lead
                WHERE local_services_lead.creation_date_time >= '{$since}'
                  AND local_services_lead.lead_status != 'WIPED_OUT'
            GAQL;
            if ($type !== null) {
                $query .= " AND local_services_lead.lead_type = '{$type}'";
            }
            $query .= ' ORDER BY local_services_lead.creation_date_time DESC LIMIT 100';
            try {
                $rows = $this->search($customerId, $query);
            } catch (ConnectionException|RuntimeException $exception) {
                if (! $this->usesDirectAccess() || $this->isSharedAuthFailure($exception)) {
                    throw $exception;
                }
                $warnings[] = 'Could not load LSA account '.$this->formatCustomerId($customerId).': '.$exception->getMessage();

                continue;
            }

            foreach ($rows as $row) {
                $lead = $row['localServicesLead'] ?? $row['local_services_lead'] ?? null;
                if (! is_array($lead)) {
                    continue;
                }
                $presented = $this->presentLead($customerId, $businessName, $lead, $row['customer'] ?? []);
                if ($presented['id'] === '') {
                    continue;
                }
                $leads[] = $presented;
            }
        }

        usort($leads, fn (array $a, array $b): int => $b['sort_timestamp'] <=> $a['sort_timestamp']);

        return ['leads' => array_slice($leads, 0, 100), 'warnings' => $warnings];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function lead(string $customerId, string $leadId): ?array
    {
        $this->assertReady($customerId);
        $customerId = $this->digits($customerId);
        $leadId = $this->digits($leadId);
        $query = <<<GAQL
            SELECT
              customer.descriptive_name,
              customer.time_zone,
              local_services_lead.id,
              local_services_lead.resource_name,
              local_services_lead.lead_type,
              local_services_lead.lead_status,
              local_services_lead.creation_date_time,
              local_services_lead.lead_charged,
              local_services_lead.lead_feedback_submitted,
              local_services_lead.contact_details,
              local_services_lead.credit_details.credit_state,
              local_services_lead.note.description
            FROM local_services_lead
            WHERE local_services_lead.id = {$leadId}
            LIMIT 1
        GAQL;

        foreach ($this->search($customerId, $query) as $row) {
            $lead = $row['localServicesLead'] ?? $row['local_services_lead'] ?? null;
            if (is_array($lead)) {
                return $this->presentLead($customerId, '', $lead, $row['customer'] ?? []);
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function conversations(string $customerId, string $leadId): array
    {
        $this->assertReady($customerId);
        $customerId = $this->digits($customerId);
        $leadId = $this->digits($leadId);
        $resource = 'customers/'.$customerId.'/localServicesLeads/'.$leadId;
        $query = <<<GAQL
            SELECT
              local_services_lead_conversation.id,
              local_services_lead_conversation.conversation_channel,
              local_services_lead_conversation.participant_type,
              local_services_lead_conversation.event_date_time,
              local_services_lead_conversation.message_details.text,
              local_services_lead_conversation.phone_call_details.call_duration_millis,
              local_services_lead_conversation.phone_call_details.call_recording_url
            FROM local_services_lead_conversation
            WHERE local_services_lead_conversation.lead = '{$resource}'
            ORDER BY local_services_lead_conversation.event_date_time ASC
            LIMIT 50
        GAQL;

        $items = [];
        foreach ($this->search($customerId, $query) as $row) {
            $conversation = $row['localServicesLeadConversation'] ?? $row['local_services_lead_conversation'] ?? null;
            if (is_array($conversation)) {
                $items[] = $this->presentConversation($conversation);
            }
        }

        return $items;
    }

    public function recordingUrl(string $customerId, string $leadId, string $conversationId): ?string
    {
        foreach ($this->conversations($customerId, $leadId) as $conversation) {
            if ((string) $conversation['id'] !== $conversationId) {
                continue;
            }

            $url = trim((string) ($conversation['recording_url'] ?? ''));

            return $url !== '' ? $url : null;
        }

        return null;
    }

    public function downloadRecording(string $url): Response
    {
        $this->assertReady();
        if (! $this->allowedRecordingHost($url)) {
            throw new RuntimeException('That recording address is not a Google call file.');
        }

        $response = Http::withToken($this->accessToken())
            ->withHeaders($this->adsHeaders())
            ->withOptions(['allow_redirects' => false])
            ->connectTimeout(10)
            ->timeout(60)
            ->get($url);

        if (in_array($response->status(), [301, 302, 303, 307, 308], true)) {
            $next = (string) $response->header('Location');
            if (! $this->allowedRecordingHost($next)) {
                throw new RuntimeException('Google redirected the recording to an unexpected address.');
            }

            $response = Http::withToken($this->accessToken())
                ->withHeaders($this->adsHeaders())
                ->withOptions(['allow_redirects' => false])
                ->connectTimeout(10)
                ->timeout(60)
                ->get($next);
        }

        return $response;
    }

    public function markValid(string $customerId, string $leadId, string $reason): void
    {
        if (! array_key_exists($reason, self::VALID_REASONS)) {
            throw new RuntimeException('Pick a valid-lead reason.');
        }

        $this->feedback($customerId, $leadId, [
            'surveyAnswer' => 'SATISFIED',
            'surveySatisfied' => [
                'surveySatisfiedReason' => $reason,
            ],
        ]);
    }

    public function dispute(string $customerId, string $leadId, string $reason, string $comment): string
    {
        if (! array_key_exists($reason, self::DISPUTE_REASONS)) {
            throw new RuntimeException('Pick a dispute reason.');
        }

        $details = ['surveyDissatisfiedReason' => $reason];
        $comment = trim($comment);
        if ($reason === 'OTHER_DISSATISFIED_REASON' && $comment === '') {
            throw new RuntimeException('Other needs a short comment for Google.');
        }
        if ($comment !== '') {
            $details['otherReasonComment'] = $comment;
        }

        $response = $this->feedback($customerId, $leadId, [
            'surveyAnswer' => 'DISSATISFIED',
            'surveyDissatisfied' => $details,
        ]);

        return trim((string) ($response->json('creditIssuanceDecision') ?? ''));
    }

    public function reply(string $customerId, string $leadId, string $text): void
    {
        $this->assertReady($customerId);
        $customerId = $this->digits($customerId);
        $leadId = $this->digits($leadId);
        $text = trim($text);
        if ($text === '') {
            throw new RuntimeException('Write a reply before sending.');
        }

        $response = $this->post(
            $this->apiBase().'/customers/'.$customerId.'/localServices:appendLeadConversation',
            [
                'conversations' => [[
                    'localServicesLead' => 'customers/'.$customerId.'/localServicesLeads/'.$leadId,
                    'text' => $text,
                ]],
            ]
        );

        $responses = $response->json('responses');
        if (is_array($responses)) {
            foreach ($responses as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $message = $row['partialFailureError']['message'] ?? null;
                if (is_string($message) && $message !== '') {
                    throw new RuntimeException($message);
                }
            }
        }
    }

    public static function creditDecisionText(string $decision): string
    {
        return match ($decision) {
            'SUCCESS_NOT_REACHED_THRESHOLD', 'SUCCESS_REACHED_THRESHOLD' => 'Google issued a credit.',
            'FAIL_OVER_THRESHOLD' => 'Google did not issue a credit: the credit cap is already used.',
            'FAIL_NOT_ELIGIBLE' => 'Google did not issue a credit: this lead is not eligible.',
            '' => 'Dispute sent to Google.',
            default => 'Google answered: '.str_replace('_', ' ', strtolower($decision)).'.',
        };
    }

    /**
     * @param  array<string, mixed>  $body
     */
    private function feedback(string $customerId, string $leadId, array $body): Response
    {
        $this->assertReady($customerId);
        $customerId = $this->digits($customerId);
        $leadId = $this->digits($leadId);

        return $this->post(
            $this->apiBase().'/customers/'.$customerId.'/localServicesLeads/'.$leadId.':provideLeadFeedback',
            $body
        );
    }

    /**
     * @return array<string, string> customer id => business name
     */
    private function accounts(): array
    {
        if ($this->usesDirectAccess()) {
            return array_fill_keys($this->directCustomerIds(), '');
        }

        $configured = $this->configuredCustomerId();
        if ($configured !== '') {
            return [$configured => ''];
        }

        $accounts = [];
        foreach ($this->reporting->accountReports(90) as $account) {
            if (! is_array($account)) {
                continue;
            }
            $id = $this->digits((string) ($account['accountId'] ?? ''));
            if ($id === '') {
                continue;
            }
            $accounts[$id] = trim((string) ($account['businessName'] ?? ''));
        }

        if ($accounts === []) {
            throw new RuntimeException('This manager has no Local Services account in the last 90 days.');
        }

        return $accounts;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function search(string $customerId, string $query): array
    {
        $rows = [];
        $pageToken = null;
        $pages = 0;

        do {
            $body = ['query' => $query];
            if (is_string($pageToken) && $pageToken !== '') {
                $body['pageToken'] = $pageToken;
            }

            $response = $this->post($this->apiBase().'/customers/'.$this->digits($customerId).'/googleAds:search', $body);
            $batch = $response->json('results');
            if (is_array($batch)) {
                foreach ($batch as $row) {
                    if (is_array($row)) {
                        $rows[] = $row;
                    }
                }
            }

            $next = $response->json('nextPageToken');
            $pageToken = is_string($next) && $next !== '' ? $next : null;
            $pages++;
        } while ($pageToken !== null && $pages < 3);

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $body
     */
    private function post(string $url, array $body): Response
    {
        $response = Http::withToken($this->accessToken())
            ->withHeaders($this->adsHeaders())
            ->acceptJson()
            ->asJson()
            ->connectTimeout(10)
            ->timeout(30)
            ->post($url, $body);

        if (! $response->successful()) {
            throw new RuntimeException('Google Ads failed HTTP '.$response->status().': '.$this->errorMessage($response));
        }

        return $response;
    }

    /**
     * @param  array<string, mixed>  $lead
     * @param  array<string, mixed>  $customer
     * @return array<string, mixed>
     */
    private function presentLead(string $customerId, string $businessName, array $lead, array $customer): array
    {
        $contact = is_array($lead['contactDetails'] ?? null) ? $lead['contactDetails'] : [];
        $credit = is_array($lead['creditDetails'] ?? null) ? $lead['creditDetails'] : [];
        $note = is_array($lead['note'] ?? null) ? $lead['note'] : [];
        $businessName = trim((string) ($customer['descriptiveName'] ?? '')) ?: $businessName;
        $createdAt = (string) ($lead['creationDateTime'] ?? '');
        $timeZone = $customer['timeZone'] ?? config('app.timezone', 'America/Los_Angeles');
        $accountId = $this->formatCustomerId($customerId);

        return [
            'customer_id' => $customerId,
            'account_label' => $businessName === '' ? $accountId : $businessName.' · '.$accountId,
            'id' => (string) ($lead['id'] ?? ''),
            'type' => (string) ($lead['leadType'] ?? ''),
            'status' => (string) ($lead['leadStatus'] ?? ''),
            'created_at' => $createdAt,
            'sort_timestamp' => $createdAt === '' ? 0 : (strtotime($createdAt.' '.$timeZone) ?: 0),
            'charged' => (bool) ($lead['leadCharged'] ?? false),
            'feedback_submitted' => (bool) ($lead['leadFeedbackSubmitted'] ?? false),
            'name' => trim((string) ($contact['consumerName'] ?? '')),
            'phone' => trim((string) ($contact['phoneNumber'] ?? '')),
            'extension' => trim((string) ($contact['phoneNumberExtension'] ?? '')),
            'credit_state' => (string) ($credit['creditState'] ?? ''),
            'note' => trim((string) ($note['description'] ?? '')),
        ];
    }

    /**
     * @param  array<string, mixed>  $conversation
     * @return array<string, mixed>
     */
    private function presentConversation(array $conversation): array
    {
        $phone = is_array($conversation['phoneCallDetails'] ?? null) ? $conversation['phoneCallDetails'] : [];
        $message = is_array($conversation['messageDetails'] ?? null) ? $conversation['messageDetails'] : [];
        $millis = (int) ($phone['callDurationMillis'] ?? 0);
        $seconds = $millis > 0 ? (int) round($millis / 1000) : 0;
        $url = trim((string) ($phone['callRecordingUrl'] ?? ''));

        return [
            'id' => (string) ($conversation['id'] ?? ''),
            'channel' => (string) ($conversation['conversationChannel'] ?? ''),
            'participant' => (string) ($conversation['participantType'] ?? ''),
            'at' => (string) ($conversation['eventDateTime'] ?? ''),
            'text' => trim((string) ($message['text'] ?? '')),
            'duration' => $seconds > 0 ? sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60) : '',
            'has_recording' => $url !== '',
            'recording_url' => $url,
        ];
    }

    private function accessToken(): string
    {
        $credentials = $this->credentials();
        if ($credentials === null) {
            throw new RuntimeException('Local Services is not connected.');
        }

        $cached = Cache::get($credentials['cache']);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $response = Http::asForm()
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout(30)
            ->post((string) config('services.google_lsa.oauth_token_url', config('services.google_ads.oauth_token_url')), [
                'client_id' => $credentials['client_id'],
                'client_secret' => $credentials['client_secret'],
                'refresh_token' => $credentials['refresh_token'],
                'grant_type' => 'refresh_token',
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Google sign-in expired. Connect the Ads account again.');
        }

        $token = trim((string) $response->json('access_token'));
        if ($token === '') {
            throw new RuntimeException('Google returned no access token.');
        }

        $expiresIn = max(60, (int) ($response->json('expires_in') ?? 3600));
        Cache::put($credentials['cache'], $token, now()->addSeconds($expiresIn - 60));

        return $token;
    }

    /**
     * @return array{client_id: string, client_secret: string, refresh_token: string, cache: string}|null
     */
    private function credentials(): ?array
    {
        $lsaId = trim((string) config('services.google_lsa.client_id'));
        $lsaSecret = trim((string) config('services.google_lsa.client_secret'));
        $lsaRefresh = trim((string) config('services.google_lsa.refresh_token'));
        if ($lsaId !== '' && $lsaSecret !== '' && $lsaRefresh !== '') {
            return [
                'client_id' => $lsaId,
                'client_secret' => $lsaSecret,
                'refresh_token' => $lsaRefresh,
                'cache' => self::TOKEN_CACHE_KEY,
            ];
        }

        $adsId = trim((string) config('services.google_ads.client_id'));
        $adsSecret = trim((string) config('services.google_ads.client_secret'));
        $adsRefresh = trim((string) config('services.google_ads.refresh_token'));
        if (! $this->usesDirectAccess() && $adsId !== '' && $adsSecret !== '' && $adsRefresh !== '') {
            return [
                'client_id' => $adsId,
                'client_secret' => $adsSecret,
                'refresh_token' => $adsRefresh,
                'cache' => 'google-ads:access-token',
            ];
        }

        return null;
    }

    /**
     * @return array<string, string>
     */
    private function adsHeaders(): array
    {
        if ($this->usesDirectAccess()) {
            return [];
        }

        $headers = ['developer-token' => $this->developerToken()];
        $login = $this->reporting->managerCustomerId();
        if ($login !== '') {
            $headers['login-customer-id'] = $login;
        }

        return $headers;
    }

    private function apiBase(): string
    {
        $base = rtrim((string) config('services.google_ads.api_base_url'), '/');
        $version = trim((string) config('services.google_ads.api_version', 'v25'));

        return $base.'/'.$version;
    }

    private function developerToken(): string
    {
        return trim((string) config('services.google_ads.developer_token'));
    }

    private function configuredCustomerId(): string
    {
        return $this->digits((string) config('services.google_lsa.customer_id'));
    }

    /** @return list<string> */
    private function directCustomerIds(): array
    {
        $raw = trim((string) config('services.google_lsa.customer_ids', ''));
        if ($raw === '') {
            $raw = (string) config('services.google_lsa.customer_id', '');
        }

        $ids = [];
        foreach (explode(',', $raw) as $value) {
            $id = str_replace('-', '', trim($value));
            if (! preg_match('/^\d{10}$/D', $id)) {
                return [];
            }
            $ids[] = $id;
        }

        return array_values(array_unique($ids));
    }

    private function formatCustomerId(string $id): string
    {
        return strlen($id) === 10 ? substr($id, 0, 3).'-'.substr($id, 3, 3).'-'.substr($id, 6) : $id;
    }

    private function isSharedAuthFailure(\Throwable $exception): bool
    {
        $message = $exception->getMessage();

        return str_contains($message, 'sign-in expired')
            || str_contains($message, 'not connected')
            || str_contains($message, 'returned no access token');
    }

    private function assertReady(?string $customerId = null): void
    {
        $reason = $this->unavailableReason();
        if ($reason !== null) {
            throw new RuntimeException($reason);
        }

        if ($this->usesDirectAccess() && $customerId !== null && ! in_array($this->digits($customerId), $this->directCustomerIds(), true)) {
            throw new RuntimeException('This customer is not configured for the Local Services inbox.');
        }
    }

    private function allowedRecordingHost(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return false;
        }

        $apiHost = strtolower((string) parse_url((string) config('services.google_ads.api_base_url'), PHP_URL_HOST));
        if ($apiHost !== '' && $host === $apiHost) {
            return true;
        }

        return $host === 'googleads.googleapis.com'
            || str_ends_with($host, '.googleapis.com')
            || str_ends_with($host, '.googleusercontent.com');
    }

    private function errorMessage(Response $response): string
    {
        $message = $response->json('error.message')
            ?? $response->json('error_description')
            ?? $response->json('error');

        if (is_string($message) && $message !== '') {
            return $message;
        }

        return 'Google returned '.$response->status();
    }

    private function digits(string $value): string
    {
        $digits = (string) preg_replace('/\D/', '', $value);
        if ($digits === '' || strlen($digits) > 20) {
            throw new RuntimeException('Google returned an unexpected account or lead id.');
        }

        return $digits;
    }
}
