<?php

namespace App\Mail;

use App\Mail\Traits\UsesEmailTemplate;
use App\Models\User;
use App\Modules\Estates\Models\Estate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminEstateSubmittedEmail extends Mailable
{
    use Queueable, SerializesModels, UsesEmailTemplate;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Estate $estate,
        public User $user
    ) {
        $this->loadTemplate('admin_estate_submitted');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->getSubjectFromTemplate('Új ingatlan felülvizsgálatra vár - ' . $this->estate->name),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Ensure photos is always an array
        $photos = $this->estate->photos;
        if (is_string($photos)) {
            $photos = json_decode($photos, true) ?? [];
        }
        if (!is_array($photos)) {
            $photos = [];
        }

        // Extract first photo URL
        $firstPhoto = null;
        if (!empty($photos)) {
            $firstPhotoData = $photos[0];
            // If it's an array with 'url' key, use that
            if (is_array($firstPhotoData) && isset($firstPhotoData['url'])) {
                $firstPhoto = $firstPhotoData['url'];
            }
            // Otherwise if it's a string, use it directly
            else if (is_string($firstPhotoData)) {
                $firstPhoto = $firstPhotoData;
            }
        }

        return $this->getContentFromTemplate('emails.admin-estate-submitted', [
            'user' => $this->user,
            'firstPhoto' => $firstPhoto,
        ]);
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
        // Ensure photos is always an array
        $photos = $this->estate->photos;
        if (is_string($photos)) {
            $photos = json_decode($photos, true) ?? [];
        }
        if (!is_array($photos)) {
            $photos = [];
        }

        // Extract first photo URL
        $firstPhoto = null;
        if (!empty($photos)) {
            $firstPhotoData = $photos[0];
            if (is_array($firstPhotoData) && isset($firstPhotoData['url'])) {
                $firstPhoto = $firstPhotoData['url'];
            } else if (is_string($firstPhotoData)) {
                $firstPhoto = $firstPhotoData;
            }
        }

        // Format price
        $formattedPrice = number_format($this->estate->price, 0, ',', ' ') . ' HUF';

        return [
            'user' => (object)[
                'name' => $this->user->name,
                'email' => $this->user->email,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
            ],
            'estate' => (object)[
                'id' => $this->estate->id,
                'name' => $this->estate->name,
                'price' => $this->estate->price,
                'formatted_price' => $formattedPrice,
                'description' => $this->estate->description,
                'first_photo' => $firstPhoto,
            ],
            'admin_estate_url' => config('app.admin_url') . '/ingatlan/' . $this->estate->id,
        ];
    }
}
