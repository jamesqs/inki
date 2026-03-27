<?php

namespace App\Services;

use App\Jobs\DispatchNewsletterJob;
use App\Mail\NewsletterEmail;
use App\Models\Newsletter;
use App\Models\NewsletterAnalytic;
use App\Models\User;
use App\Models\UserNewsletterPreference;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NewsletterService
{
    /**
     * Get recipients based on newsletter type and filters
     */
    public function getRecipients(Newsletter $newsletter): Collection
    {
        $query = User::query()
            ->whereNotNull('email')
            ->whereNotNull('email_verified_at');

        // Apply newsletter type specific filters
        switch ($newsletter->type) {
            case 'weekly':
                $query->whereHas('newsletterPreference', function ($q) {
                    $q->where('weekly_digest', true);
                });
                break;

            case 'monthly':
                $query->whereHas('newsletterPreference', function ($q) {
                    $q->where('weekly_digest', true); // Monthly használhatja a weekly preferenciát
                });
                break;

            case 'featured':
                $query->whereHas('newsletterPreference', function ($q) {
                    $q->where('featured_properties', true);
                });
                break;

            case 'new_listings':
                $query->whereHas('newsletterPreference', function ($q) {
                    $q->where('new_listings', true);
                });
                break;

            case 'price_alert':
                $query->whereHas('newsletterPreference', function ($q) {
                    $q->where('price_alerts', true);
                });
                break;

            case 'manual':
                // Manual newsletters can be sent to all users with preferences
                // or apply custom filters
                break;
        }

        // Apply additional filters from newsletter
        if ($newsletter->recipient_filters) {
            $this->applyCustomFilters($query, $newsletter->recipient_filters);
        }

        return $query->get();
    }

    /**
     * Apply custom filters to the query
     */
    protected function applyCustomFilters($query, array $filters): void
    {
        if (isset($filters['roles'])) {
            $query->whereIn('role', $filters['roles']);
        }

        if (isset($filters['has_company']) && $filters['has_company']) {
            $query->whereNotNull('company_id');
        }

        if (isset($filters['registered_after'])) {
            $query->where('created_at', '>=', $filters['registered_after']);
        }

        if (isset($filters['registered_before'])) {
            $query->where('created_at', '<=', $filters['registered_before']);
        }
    }

    /**
     * Send newsletter to all recipients (async via queue)
     */
    public function sendNewsletter(Newsletter $newsletter, bool $async = true): array
    {
        if (!$newsletter->canBeSent()) {
            throw new \Exception('Newsletter cannot be sent in current status: ' . $newsletter->status);
        }

        $recipients = $this->getRecipients($newsletter);
        $recipientsCount = $recipients->count();

        if ($async) {
            // Dispatch to queue for background processing
            DispatchNewsletterJob::dispatch($newsletter)->onQueue('newsletters');

            Log::info('Newsletter dispatched to queue', [
                'newsletter_id' => $newsletter->id,
                'estimated_recipients' => $recipientsCount,
            ]);

            return [
                'queued' => true,
                'message' => 'Newsletter küldése elindítva a háttérben.',
                'estimated_recipients' => $recipientsCount,
            ];
        }

        // Synchronous sending (fallback)
        return $this->sendNewsletterSync($newsletter);
    }

    /**
     * Send newsletter synchronously (for small lists or testing)
     */
    public function sendNewsletterSync(Newsletter $newsletter): array
    {
        if (!$newsletter->canBeSent()) {
            throw new \Exception('Newsletter cannot be sent in current status: ' . $newsletter->status);
        }

        $newsletter->markAsSending();

        $recipients = $this->getRecipients($newsletter);
        $newsletter->update(['recipients_count' => $recipients->count()]);

        $sentCount = 0;
        $failedCount = 0;
        $errors = [];

        foreach ($recipients as $user) {
            try {
                $this->sendToUser($newsletter, $user);
                $sentCount++;

                // Track sent event
                NewsletterAnalytic::trackSent($newsletter, $user);
            } catch (\Exception $e) {
                $failedCount++;
                $errors[] = [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ];
                Log::error('Failed to send newsletter', [
                    'newsletter_id' => $newsletter->id,
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Update newsletter statistics
        $newsletter->update([
            'sent_count' => $sentCount,
            'failed_count' => $failedCount,
        ]);

        if ($sentCount > 0) {
            $newsletter->markAsSent();
        } else {
            $newsletter->markAsFailed();
        }

        return [
            'sent' => $sentCount,
            'failed' => $failedCount,
            'total' => $recipients->count(),
            'errors' => $errors,
        ];
    }

    /**
     * Send newsletter to a single user
     */
    public function sendToUser(Newsletter $newsletter, User $user): void
    {
        Mail::to($user->email)->send(new NewsletterEmail($newsletter, $user));
    }

    /**
     * Send test newsletter
     */
    public function sendTest(Newsletter $newsletter, string $email): void
    {
        $testUser = User::where('email', $email)->first();

        if (!$testUser) {
            // Create a temporary user object for testing
            $testUser = new User([
                'name' => 'Test User',
                'email' => $email,
                'first_name' => 'Test',
                'last_name' => 'User',
            ]);
            $testUser->id = 0;
        }

        Mail::to($email)->send(new NewsletterEmail($newsletter, $testUser));
    }

    /**
     * Get newsletter statistics
     */
    public function getStatistics(Newsletter $newsletter): array
    {
        $analytics = $newsletter->analytics()
            ->select('event_type', DB::raw('count(*) as count'))
            ->groupBy('event_type')
            ->get()
            ->pluck('count', 'event_type');

        return [
            'recipients_count' => $newsletter->recipients_count,
            'sent_count' => $newsletter->sent_count,
            'failed_count' => $newsletter->failed_count,
            'opened_count' => $newsletter->opened_count,
            'clicked_count' => $newsletter->clicked_count,
            'open_rate' => $newsletter->open_rate,
            'click_rate' => $newsletter->click_rate,
            'click_through_rate' => $newsletter->click_through_rate,
            'analytics' => $analytics,
        ];
    }

    /**
     * Create or update user newsletter preferences
     */
    public function updateUserPreferences(User $user, array $preferences): UserNewsletterPreference
    {
        return $user->newsletterPreference()->updateOrCreate(
            ['user_id' => $user->id],
            $preferences
        );
    }

    /**
     * Get or create default preferences for user
     */
    public function getOrCreatePreferences(User $user): UserNewsletterPreference
    {
        return $user->newsletterPreference()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'weekly_digest' => true,
                'featured_properties' => true,
                'new_listings' => true,
                'price_alerts' => false,
                'marketing_emails' => false,
            ]
        );
    }

    /**
     * Unsubscribe user from specific newsletter type
     */
    public function unsubscribe(User $user, string $type): UserNewsletterPreference
    {
        $preference = $this->getOrCreatePreferences($user);

        switch ($type) {
            case 'weekly':
                $preference->weekly_digest = false;
                break;
            case 'featured':
                $preference->featured_properties = false;
                break;
            case 'new_listings':
                $preference->new_listings = false;
                break;
            case 'price_alerts':
                $preference->price_alerts = false;
                break;
            case 'marketing':
                $preference->marketing_emails = false;
                break;
            case 'all':
                $preference->weekly_digest = false;
                $preference->featured_properties = false;
                $preference->new_listings = false;
                $preference->price_alerts = false;
                $preference->marketing_emails = false;
                break;
        }

        $preference->save();
        return $preference;
    }
}
