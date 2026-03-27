<?php

namespace App\Mail;

use App\Mail\Traits\UsesEmailTemplate;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetEmail extends Mailable
{
    use Queueable, SerializesModels, UsesEmailTemplate;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User $user,
        public string $resetToken
    ) {
        $this->loadTemplate('password_reset');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->getSubjectFromTemplate('Jelszó visszaállítási kérelem'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return $this->getContentFromTemplate('emails.password-reset');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Get template data for rendering
     */
    protected function getTemplateData(): array
    {
        $resetUrl = config('app.frontend_url') . '/reset-password?token=' . $this->resetToken . '&email=' . urlencode($this->user->email);

        return [
            'user' => (object)[
                'name' => $this->user->name,
                'email' => $this->user->email,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
            ],
            'reset_token' => $this->resetToken,
            'reset_url' => $resetUrl,
        ];
    }
}
