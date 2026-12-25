<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class EmployeeSmsConfirmationMail extends Mailable
{
    public function __construct(public readonly string $confirmationUrl, public readonly bool $withdraw) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Confirm your Deluxe Windows employee SMS preference');
    }

    public function content(): Content
    {
        return new Content(text: 'emails.employee-sms-confirmation');
    }
}
