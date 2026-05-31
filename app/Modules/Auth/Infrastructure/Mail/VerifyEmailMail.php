<?php

namespace App\Modules\Auth\Infrastructure\Mail;

use App\Kernel\Mail\BaseMailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class VerifyEmailMail extends BaseMailable
{
    public function __construct(
        protected string $userName,
        protected string $verificationUrl,
    ) {
        parent::__construct();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Potwierdź swój adres email',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auth.verify-email',
            with: [
                'userName' => $this->userName,
                'verificationUrl' => $this->verificationUrl,
            ],
        );
    }
}
