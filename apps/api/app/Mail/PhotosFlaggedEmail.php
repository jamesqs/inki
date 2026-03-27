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

class PhotosFlaggedEmail extends Mailable
{
    use Queueable, SerializesModels, UsesEmailTemplate;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Estate $estate,
        public User $user,
        public array $flaggedPhotos
    ) {
        $this->loadTemplate('photos_flagged');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->getSubjectFromTemplate('Képek jelölve az ingatlanodon - ' . $this->estate->name),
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

        // Get flagged photo details with URLs
        $flaggedPhotoDetails = [];
        foreach ($this->flaggedPhotos as $flaggedPhoto) {
            $index = $flaggedPhoto['index'];
            $photoUrl = null;

            if (isset($photos[$index])) {
                $photoData = $photos[$index];
                if (is_array($photoData) && isset($photoData['url'])) {
                    $photoUrl = $photoData['url'];
                } else if (is_string($photoData)) {
                    $photoUrl = $photoData;
                }
            }

            $flaggedPhotoDetails[] = [
                'index' => $index + 1, // Display as 1-indexed
                'url' => $photoUrl,
                'reason' => $flaggedPhoto['reason'],
            ];
        }

        return $this->getContentFromTemplate('emails.photos-flagged', [
            'user' => $this->user,
            'flaggedPhotoDetails' => $flaggedPhotoDetails,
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

        // Get flagged photo details with URLs
        $flaggedPhotoDetails = [];
        foreach ($this->flaggedPhotos as $flaggedPhoto) {
            $index = $flaggedPhoto['index'];
            $photoUrl = null;

            if (isset($photos[$index])) {
                $photoData = $photos[$index];
                if (is_array($photoData) && isset($photoData['url'])) {
                    $photoUrl = $photoData['url'];
                } else if (is_string($photoData)) {
                    $photoUrl = $photoData;
                }
            }

            $flaggedPhotoDetails[] = [
                'index' => $index + 1,
                'url' => $photoUrl,
                'reason' => $flaggedPhoto['reason'],
            ];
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
                'name' => $this->estate->name,
                'price' => $this->estate->price,
                'formatted_price' => $formattedPrice,
                'description' => $this->estate->description,
                'first_photo' => $firstPhoto,
            ],
            'flagged_photos' => $flaggedPhotoDetails,
        ];
    }
}
