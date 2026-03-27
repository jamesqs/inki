<?php

namespace App\Observers;

use App\Models\User;
use App\Models\UserNewsletterPreference;
use App\Services\NewsletterAutomationService;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    /**
     * Handle the User "created" event.
     * Automatically create default newsletter preferences for new users.
     */
    public function created(User $user): void
    {
        try {
            UserNewsletterPreference::create([
                'user_id' => $user->id,
                'weekly_digest' => true,
                'featured_properties' => true,
                'new_listings' => true,
                'price_alerts' => false,
                'marketing_emails' => false,
            ]);

            Log::info('Created newsletter preferences for new user', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            // Trigger registration automation
            app(NewsletterAutomationService::class)->trigger('user_registered', $user);

        } catch (\Exception $e) {
            Log::error('Failed to create newsletter preferences', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle the User "updated" event.
     * Check for email verification.
     */
    public function updated(User $user): void
    {
        // Check if email was just verified
        if ($user->wasChanged('email_verified_at') && $user->email_verified_at) {
            app(NewsletterAutomationService::class)->trigger('user_email_verified', $user);
        }
    }

    /**
     * Handle the User "deleted" event.
     * Clean up newsletter preferences when user is deleted.
     */
    public function deleted(User $user): void
    {
        $user->newsletterPreference()?->delete();
    }
}
