<?php

namespace App\Mail;

use App\Models\Newsletter;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Newsletter $newsletter,
        public User $user
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->newsletter->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Process content with user-specific tracking links
        $content = $this->processContent($this->newsletter->content);

        return new Content(
            htmlString: $content,
        );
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
     * Process newsletter content
     * - Add tracking pixel for opens
     * - Wrap links for click tracking
     * - Replace user-specific variables
     */
    protected function processContent(string $content): string
    {
        // Replace user variables
        $content = $this->replaceUserVariables($content);

        // Add tracking pixel for open tracking
        $trackingPixel = $this->getTrackingPixel();
        $content = str_replace('</body>', $trackingPixel . '</body>', $content);

        // Wrap links for click tracking
        $content = $this->wrapLinksWithTracking($content);

        return $content;
    }

    /**
     * Replace user-specific variables in content
     */
    protected function replaceUserVariables(string $content): string
    {
        $variables = [
            '{{user.name}}' => $this->user->name ?? '',
            '{{user.first_name}}' => $this->user->first_name ?? '',
            '{{user.last_name}}' => $this->user->last_name ?? '',
            '{{user.email}}' => $this->user->email ?? '',
        ];

        return str_replace(array_keys($variables), array_values($variables), $content);
    }

    /**
     * Get tracking pixel HTML
     */
    protected function getTrackingPixel(): string
    {
        $trackingUrl = route('newsletter.track.open', [
            'newsletter' => $this->newsletter->id,
            'user' => $this->user->id,
            'token' => $this->generateTrackingToken(),
        ]);

        return sprintf(
            '<img src="%s" width="1" height="1" alt="" style="display:none" />',
            $trackingUrl
        );
    }

    /**
     * Wrap links with tracking
     */
    protected function wrapLinksWithTracking(string $content): string
    {
        // Simple link replacement - in production you might want a more sophisticated approach
        return preg_replace_callback(
            '/<a\s+href="([^"]+)"([^>]*)>/i',
            function ($matches) {
                $originalUrl = $matches[1];
                $attributes = $matches[2];

                // Skip tracking URLs and anchors
                if (str_starts_with($originalUrl, '#') || str_contains($originalUrl, 'newsletter.track')) {
                    return $matches[0];
                }

                $trackingUrl = route('newsletter.track.click', [
                    'newsletter' => $this->newsletter->id,
                    'user' => $this->user->id,
                    'token' => $this->generateTrackingToken(),
                    'url' => urlencode($originalUrl),
                ]);

                return sprintf('<a href="%s"%s>', $trackingUrl, $attributes);
            },
            $content
        );
    }

    /**
     * Generate tracking token for security
     */
    protected function generateTrackingToken(): string
    {
        return hash('sha256', $this->newsletter->id . $this->user->id . config('app.key'));
    }
}

