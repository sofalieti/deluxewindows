<?php

namespace App\Mail;

use App\Services\Mailbox\GoogleMailboxOAuthService;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Sends mail over HTTPS to the Gmail API using the mailbox OAuth token.
 * DigitalOcean blocks outbound SMTP (25/465/587); port 443 stays open.
 */
class GmailApiTransport extends AbstractTransport
{
    public function __construct(private readonly GoogleMailboxOAuthService $oauth)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $from = $this->oauth->sendAccountEmail();
        if ($from === '') {
            throw new TransportException('Sending Gmail is not connected.');
        }

        $email->from(new Address($from, (string) config('mail.from.name')));

        $raw = rtrim(strtr(base64_encode($email->toString()), '+/', '-_'), '=');
        $token = $this->oauth->getValidSendAccessToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(20)
            ->post('https://gmail.googleapis.com/gmail/v1/users/me/messages/send', [
                'raw' => $raw,
            ]);

        if (! $response->successful()) {
            throw new TransportException(
                'Gmail API send failed: HTTP '.$response->status().' '.$response->body()
            );
        }
    }

    public function __toString(): string
    {
        return 'gmail-api://connected-mailbox';
    }
}
