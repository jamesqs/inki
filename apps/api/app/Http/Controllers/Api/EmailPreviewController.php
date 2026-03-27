<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeEmail;
use App\Mail\PasswordResetEmail;
use App\Mail\EstateUploadedEmail;
use App\Mail\EstateApprovedEmail;
use App\Mail\EstateRejectedEmail;
use App\Mail\AdminEstateSubmittedEmail;
use App\Mail\NewMessageNotification;
use App\Models\User;
use App\Modules\Estates\Models\Estate;
use App\Modules\Messages\Models\Message;
use Illuminate\Support\Str;

class EmailPreviewController extends Controller
{
    /**
     * Preview Welcome Email
     */
    public function welcome()
    {
        // Create a fake user for preview
        $user = new User([
            'id' => 1,
            'name' => 'Teszt Felhasználó',
            'email' => 'teszt@example.com',
        ]);

        $mailable = new WelcomeEmail($user);

        return $mailable->render();
    }

    /**
     * Preview Password Reset Email
     */
    public function passwordReset()
    {
        // Create a fake user for preview
        $user = new User([
            'id' => 1,
            'name' => 'Teszt Felhasználó',
            'email' => 'teszt@example.com',
        ]);

        $resetToken = Str::random(64);

        $mailable = new PasswordResetEmail($user, $resetToken);

        return $mailable->render();
    }

    /**
     * Preview Estate Uploaded Email
     */
    public function estateUploaded()
    {
        // Create a fake user for preview
        $user = new User([
            'id' => 1,
            'name' => 'Teszt Felhasználó',
            'email' => 'teszt@example.com',
        ]);

        // Create a fake estate for preview
        $estate = new Estate([
            'id' => 1,
            'name' => 'Gyönyörű családi ház Budapest XII. kerületében',
            'description' => 'Csendes, zöldövezeti környezetben található...',
            'price' => 89000000,
            'currency' => 'HUF',
            'status' => 'pending',
            'photos' => [
                'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&q=80',
                'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=800&q=80'
            ],
        ]);

        $mailable = new EstateUploadedEmail($estate, $user);

        return $mailable->render();
    }

    /**
     * Preview Estate Approved Email
     */
    public function estateApproved()
    {
        // Create a fake user for preview
        $user = new User([
            'id' => 1,
            'name' => 'Teszt Felhasználó',
            'email' => 'teszt@example.com',
        ]);

        // Create a fake estate for preview
        $estate = new Estate([
            'id' => 1,
            'name' => 'Gyönyörű családi ház Budapest XII. kerületében',
            'slug' => 'gyonyoru-csaladi-haz-budapest-xii-keruleteben',
            'description' => 'Csendes, zöldövezeti környezetben található...',
            'price' => 89000000,
            'currency' => 'HUF',
            'status' => 'approved',
            'photos' => [
                'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&q=80',
                'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=800&q=80'
            ],
        ]);

        $mailable = new EstateApprovedEmail($estate, $user);

        return $mailable->render();
    }

    /**
     * Preview Estate Rejected Email
     */
    public function estateRejected()
    {
        // Create a fake user for preview
        $user = new User([
            'id' => 1,
            'name' => 'Teszt Felhasználó',
            'email' => 'teszt@example.com',
        ]);

        // Create a fake estate for preview
        $estate = new Estate([
            'id' => 1,
            'name' => 'Gyönyörű családi ház Budapest XII. kerületében',
            'description' => 'Csendes, zöldövezeti környezetben található...',
            'price' => 89000000,
            'currency' => 'HUF',
            'status' => 'rejected',
            'photos' => [
                'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&q=80',
                'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=800&q=80'
            ],
        ]);

        $rejectionReason = 'A feltöltött képek minősége nem megfelelő. Kérjük, tölts fel legalább 5 db jó minőségű, éles fotót az ingatlanról. A leírás hiányos, kérjük, add meg az ingatlan pontos alapterületét és a szobák számát.';

        $mailable = new EstateRejectedEmail($estate, $user, $rejectionReason);

        return $mailable->render();
    }

    /**
     * Preview Admin Estate Submitted Email
     */
    public function adminEstateSubmitted()
    {
        // Create a fake user for preview
        $user = new User([
            'id' => 42,
            'name' => 'Teszt Felhasználó',
            'email' => 'teszt@example.com',
            'phone' => '+36 30 123 4567',
        ]);

        // Create a fake estate for preview
        $estate = new Estate([
            'id' => 123,
            'name' => 'Gyönyörű családi ház Budapest XII. kerületében',
            'slug' => 'gyonyoru-csaladi-haz-budapest-xii-keruleteben',
            'description' => 'Csendes, zöldövezeti környezetben található, felújított családi ház, nagy kerttel. Kitűnő közlekedési lehetőségek, iskolák, óvodák közelében. Azonnal költözhető.',
            'price' => 89000000,
            'currency' => 'HUF',
            'listing_type' => 'sale',
            'status' => 'pending_review',
            'photos' => [
                'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&q=80',
                'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=800&q=80'
            ],
            'created_at' => now()->subHours(2),
            'submitted_at' => now(),
        ]);

        $mailable = new AdminEstateSubmittedEmail($estate, $user);

        return $mailable->render();
    }

    /**
     * Preview New Message Notification Email
     */
    public function newMessage()
    {
        // Create fake users for preview
        $sender = new User([
            'id' => 1,
            'name' => 'Kovács János',
            'email' => 'kovacs.janos@example.com',
        ]);

        $receiver = new User([
            'id' => 2,
            'name' => 'Nagy Péter',
            'email' => 'nagy.peter@example.com',
        ]);

        // Create a fake estate for preview
        $estate = new Estate([
            'id' => 123,
            'name' => 'Gyönyörű családi ház Budapest XII. kerületében',
            'slug' => 'gyonyoru-csaladi-haz-budapest-xii-keruleteben',
            'description' => 'Csendes, zöldövezeti környezetben található...',
            'price' => 89000000,
            'currency' => 'HUF',
            'photos' => [
                ['url' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&q=80'],
                ['url' => 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=800&q=80']
            ],
        ]);

        // Create a fake message for preview
        $message = new Message([
            'id' => 1,
            'estate_id' => $estate->id,
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => "Üdvözlöm!\n\nÉrdeklődnék az ingatlannal kapcsolatban. Mikor lenne lehetőség megtekinteni?\n\nVárható költözési időpont?\n\nKöszönettel,\nKovács János",
            'created_at' => now(),
        ]);

        $mailable = new NewMessageNotification($message, $receiver, $sender, $estate);

        return $mailable->render();
    }
}
