<?php

namespace App\Mail;

use App\Mail\Traits\UsesEmailTemplate;
use App\Models\User;
use App\Modules\Messages\Models\Message;
use App\Modules\Estates\Models\Estate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewMessageNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels, UsesEmailTemplate;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Message $message,
        public User $receiver,
        public User $sender,
        public Estate $estate
    ) {
        $this->loadTemplate('new_message_notification');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->getSubjectFromTemplate('Új üzenet érkezett - ' . $this->estate->name),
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

        return $this->getContentFromTemplate('emails.new-message', [
            'receiver' => $this->receiver,
            'sender' => $this->sender,
            'estate' => $this->estate,
            'messageContent' => $this->message->message,
            'firstPhoto' => $firstPhoto,
            'messageUrl' => config('app.frontend_url') . '/messages/' . $this->estate->id,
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
            'receiver' => (object)[
                'name' => $this->receiver->name,
                'email' => $this->receiver->email,
                'first_name' => $this->receiver->first_name,
                'last_name' => $this->receiver->last_name,
            ],
            'sender' => (object)[
                'name' => $this->sender->name,
                'email' => $this->sender->email,
                'first_name' => $this->sender->first_name,
                'last_name' => $this->sender->last_name,
            ],
            'estate' => (object)[
                'name' => $this->estate->name,
                'price' => $this->estate->price,
                'formatted_price' => $formattedPrice,
                'description' => $this->estate->description,
                'first_photo' => $firstPhoto,
            ],
            'message_content' => $this->message->message,
            'message_url' => config('app.frontend_url') . '/messages/' . $this->estate->id,
        ];
    }
}
