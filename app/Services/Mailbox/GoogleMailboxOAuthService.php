<?php

declare(strict_types=1);

namespace App\Services\Mailbox;

use App\Models\MailboxSetting;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleMailboxOAuthService
{
    public const SCOPE_MAIL = 'https://mail.google.com/';

    public const SCOPE_SEND = 'https://www.googleapis.com/auth/gmail.send';

    public const SEND_LOGIN_HINT = 'sofalieti@gmail.com';

    private const AUTHORIZE_URL = 'https://accounts.google.com/o/oauth2/v2/auth';

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const USERINFO_URL = 'https://www.googleapis.com/oauth2/v3/userinfo';

    public function __construct(
        private readonly MailboxSettingsService $settings,
    ) {
    }

    public function isConnected(?MailboxSetting $setting = null): bool
    {
        $setting ??= $this->settings->get();

        return trim((string) $setting->google_refresh_token) !== ''
            && trim((string) ($setting->google_connected_email ?: $setting->username)) !== '';
    }

    public function hasOAuthAppConfigured(?MailboxSetting $setting = null): bool
    {
        $setting ??= $this->settings->get();

        return trim((string) $setting->google_client_id) !== ''
            && trim((string) $setting->google_client_secret) !== '';
    }

    public function redirect(): RedirectResponse
    {
        $setting = $this->settings->get();
        if (! $this->hasOAuthAppConfigured($setting)) {
            throw new \RuntimeException('Save Google Client ID and Client Secret first.');
        }

        return $this->authorizationRedirect($setting, 'mailbox', implode(' ', [self::SCOPE_MAIL, 'email', 'profile', 'openid']));

    }

    /**
     * Separate consent for outbound mail. Does not replace the mailbox reader account.
     */
    public function redirectForSend(): RedirectResponse
    {
        $setting = $this->settings->get();
        if (! $this->hasOAuthAppConfigured($setting)) {
            throw new \RuntimeException('Save Google Client ID and Client Secret first.');
        }

        return $this->authorizationRedirect(
            $setting,
            'send',
            implode(' ', [self::SCOPE_SEND, 'email', 'openid']),
            self::SEND_LOGIN_HINT,
        );
    }

    private function authorizationRedirect(MailboxSetting $setting, string $purpose, string $scope, ?string $loginHint = null): RedirectResponse
    {
        $state = Str::random(40);
        session([
            'mailbox.google_oauth_state' => $state,
            'mailbox.google_oauth_purpose' => $purpose,
        ]);

        $params = [
            'client_id' => (string) $setting->google_client_id,
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => $scope,
            'access_type' => 'offline',
            'prompt' => 'consent select_account',
            'include_granted_scopes' => 'true',
            'state' => $state,
        ];
        if ($loginHint !== null && $loginHint !== '') {
            $params['login_hint'] = $loginHint;
        }

        return redirect()->away(self::AUTHORIZE_URL.'?'.http_build_query($params))
            ->header('Turbo-Visit-Control', 'reload');
    }

    public function handleCallback(?Request $request = null): MailboxSetting
    {
        $request ??= request();
        $setting = $this->settings->get();
        if (! $this->hasOAuthAppConfigured($setting)) {
            throw new \RuntimeException('Google OAuth app is not configured.');
        }

        $expected = (string) session('mailbox.google_oauth_state', '');
        $purpose = (string) session('mailbox.google_oauth_purpose', 'mailbox');
        $state = trim((string) $request->query('state', ''));
        session()->forget('mailbox.google_oauth_state');
        session()->forget('mailbox.google_oauth_purpose');
        session(['mailbox.oauth_completed_purpose' => $purpose === 'send' ? 'send' : 'mailbox']);
        if ($expected === '' || $state === '' || ! hash_equals($expected, $state)) {
            throw new \RuntimeException('Google authorization state mismatch. Try Connect again.');
        }

        $code = trim((string) $request->query('code', ''));
        if ($code === '') {
            throw new \RuntimeException('Google did not return an authorization code.');
        }

        $response = Http::asForm()->post(self::TOKEN_URL, [
            'code' => $code,
            'client_id' => (string) $setting->google_client_id,
            'client_secret' => (string) $setting->google_client_secret,
            'redirect_uri' => $this->redirectUri(),
            'grant_type' => 'authorization_code',
        ]);

        if (! $response->successful()) {
            Log::warning('Google mailbox token exchange failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Google did not accept the authorization code. Check Client ID, Secret, and redirect URI.');
        }

        $access = trim((string) $response->json('access_token'));
        $refresh = trim((string) $response->json('refresh_token'));
        $expiresIn = (int) ($response->json('expires_in') ?? 3600);
        if ($access === '') {
            throw new \RuntimeException('Google did not return an access token.');
        }

        $email = $this->fetchAccountEmail($access);
        if ($email === '') {
            throw new \RuntimeException('Google did not return an email address.');
        }

        if ($purpose === 'send') {
            return $this->storeSendTokens($setting, $email, $access, $refresh, $expiresIn);
        }

        $data = [
            'auth_mode' => 'oauth',
            'username' => $email,
            'google_connected_email' => $email,
            'google_access_token' => $access,
            'google_token_expires_at' => now()->addSeconds(max(60, $expiresIn - 60)),
            'last_error' => null,
        ];

        if ($refresh !== '') {
            $data['google_refresh_token'] = $refresh;
        } elseif (trim((string) $setting->google_refresh_token) === '') {
            throw new \RuntimeException('No refresh token received. Disconnect the app in Google Account → Security → Third-party access, then Connect again.');
        }

        return $this->settings->update($data);
    }

    public function isSendConnected(?MailboxSetting $setting = null): bool
    {
        $setting ??= $this->settings->get();

        return trim((string) $setting->google_send_refresh_token) !== ''
            && trim((string) $setting->google_send_connected_email) !== '';
    }

    public function sendAccountEmail(?MailboxSetting $setting = null): string
    {
        $setting ??= $this->settings->get();

        return trim((string) $setting->google_send_connected_email);
    }

    public function getValidSendAccessToken(?MailboxSetting $setting = null): string
    {
        $setting ??= $this->settings->get();

        if (! $this->isSendConnected($setting)) {
            throw new \RuntimeException('Sending Gmail is not connected. Use Connect sofalieti@gmail.com on Mailbox settings.');
        }

        $expiresAt = $setting->google_send_token_expires_at;
        $access = trim((string) $setting->google_send_access_token);
        if ($access !== '' && $expiresAt instanceof Carbon && $expiresAt->isFuture()) {
            return $access;
        }

        return $this->refreshSendAccessToken($setting);
    }

    public function disconnectSend(): MailboxSetting
    {
        return $this->settings->update([
            'google_send_refresh_token' => null,
            'google_send_access_token' => null,
            'google_send_token_expires_at' => null,
            'google_send_connected_email' => null,
        ]);
    }

    private function storeSendTokens(MailboxSetting $setting, string $email, string $access, string $refresh, int $expiresIn): MailboxSetting
    {
        $data = [
            'google_send_connected_email' => $email,
            'google_send_access_token' => $access,
            'google_send_token_expires_at' => now()->addSeconds(max(60, $expiresIn - 60)),
            'last_error' => null,
        ];

        if ($refresh !== '') {
            $data['google_send_refresh_token'] = $refresh;
        } elseif (trim((string) $setting->google_send_refresh_token) === '') {
            throw new \RuntimeException('No refresh token received. In the Google account sofalieti@gmail.com, remove this app under Security → Third-party access, then connect again.');
        }

        return $this->settings->update($data);
    }

    private function refreshSendAccessToken(MailboxSetting $setting): string
    {
        $refresh = trim((string) $setting->google_send_refresh_token);
        if ($refresh === '') {
            throw new \RuntimeException('Missing sending refresh token. Connect sofalieti@gmail.com again.');
        }

        $response = Http::asForm()->post(self::TOKEN_URL, [
            'client_id' => (string) $setting->google_client_id,
            'client_secret' => (string) $setting->google_client_secret,
            'refresh_token' => $refresh,
            'grant_type' => 'refresh_token',
        ]);

        if (! $response->successful()) {
            Log::warning('Google send token refresh failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Failed to refresh the sending Gmail token. Connect sofalieti@gmail.com again.');
        }

        $access = trim((string) $response->json('access_token'));
        $expiresIn = (int) ($response->json('expires_in') ?? 3600);
        if ($access === '') {
            throw new \RuntimeException('Google token refresh returned an empty access token.');
        }

        $this->settings->update([
            'google_send_access_token' => $access,
            'google_send_token_expires_at' => now()->addSeconds(max(60, $expiresIn - 60)),
            'last_error' => null,
        ]);

        return $access;
    }

    public function disconnect(): MailboxSetting
    {
        return $this->settings->update([
            'auth_mode' => 'oauth',
            'google_refresh_token' => null,
            'google_access_token' => null,
            'google_token_expires_at' => null,
            'google_connected_email' => null,
        ]);
    }

    /**
     * Fresh access token for IMAP/SMTP XOAUTH2.
     */
    public function getValidAccessToken(?MailboxSetting $setting = null): string
    {
        $setting ??= $this->settings->get();

        if (! $this->isConnected($setting)) {
            throw new \RuntimeException('Google mailbox is not connected. Use Connect with Google in settings.');
        }

        $expiresAt = $setting->google_token_expires_at;
        $access = trim((string) $setting->google_access_token);
        if ($access !== '' && $expiresAt instanceof Carbon && $expiresAt->isFuture()) {
            return $access;
        }

        return $this->refreshAccessToken($setting);
    }

    public function accountEmail(?MailboxSetting $setting = null): string
    {
        $setting ??= $this->settings->get();

        return trim((string) ($setting->google_connected_email ?: $setting->username));
    }

    private function refreshAccessToken(MailboxSetting $setting): string
    {
        $refresh = trim((string) $setting->google_refresh_token);
        if ($refresh === '') {
            throw new \RuntimeException('Missing Google refresh token. Connect with Google again.');
        }

        $response = Http::asForm()->post(self::TOKEN_URL, [
            'client_id' => (string) $setting->google_client_id,
            'client_secret' => (string) $setting->google_client_secret,
            'refresh_token' => $refresh,
            'grant_type' => 'refresh_token',
        ]);

        if (! $response->successful()) {
            Log::warning('Google mailbox token refresh failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Failed to refresh Google access token. Re-connect the mailbox.');
        }

        $access = trim((string) $response->json('access_token'));
        $expiresIn = (int) ($response->json('expires_in') ?? 3600);
        if ($access === '') {
            throw new \RuntimeException('Google token refresh returned an empty access token.');
        }

        $this->settings->update([
            'google_access_token' => $access,
            'google_token_expires_at' => now()->addSeconds(max(60, $expiresIn - 60)),
            'last_error' => null,
        ]);

        return $access;
    }

    private function fetchAccountEmail(string $accessToken): string
    {
        $response = Http::withToken($accessToken)->get(self::USERINFO_URL);
        if (! $response->successful()) {
            Log::warning('Google mailbox userinfo failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return '';
        }

        return strtolower(trim((string) ($response->json('email') ?? '')));
    }

    public function configureServices(?MailboxSetting $setting = null): void
    {
        $setting ??= $this->settings->get();

        config([
            'services.google.client_id' => (string) $setting->google_client_id,
            'services.google.client_secret' => (string) $setting->google_client_secret,
            'services.google.redirect' => $this->redirectUri(),
        ]);
    }

    public function redirectUri(): string
    {
        // The Google OAuth client was created while APP_URL was the apex host.
        // www.deluxewindows.com is not in Authorized redirect URIs and Google
        // rejects it with redirect_uri_mismatch. Apex 301s to www and keeps
        // the query string, so the callback still lands in this app.
        return 'https://deluxewindows.com/admin/mailbox/google/callback';
    }
}
