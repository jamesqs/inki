<?php

namespace App\Services;

use App\Mail\NewsletterEmail;
use App\Models\Newsletter;
use App\Models\NewsletterAutomation;
use App\Models\NewsletterAutomationLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsletterAutomationService
{
    /**
     * Trigger automation for an event
     */
    public function trigger(
        string $event,
        User $user,
        ?int $entityId = null,
        ?string $entityType = null
    ): void {
        $automations = NewsletterAutomation::active()
            ->forTrigger($event)
            ->orderBy('priority')
            ->get();

        foreach ($automations as $automation) {
            $this->scheduleAutomation($automation, $user, $entityId, $entityType);
        }
    }

    /**
     * Schedule an automation for a user
     */
    protected function scheduleAutomation(
        NewsletterAutomation $automation,
        User $user,
        ?int $entityId = null,
        ?string $entityType = null
    ): void {
        // Check if already scheduled/sent for this user and entity
        $exists = NewsletterAutomationLog::where('automation_id', $automation->id)
            ->where('user_id', $user->id)
            ->when($entityId, function ($q) use ($entityId, $entityType) {
                $q->where('trigger_entity_id', $entityId)
                    ->where('trigger_entity_type', $entityType);
            })
            ->whereIn('status', ['pending', 'sent'])
            ->exists();

        if ($exists) {
            Log::debug('Automation already scheduled or sent', [
                'automation_id' => $automation->id,
                'user_id' => $user->id,
            ]);
            return;
        }

        // Check conditions if any
        if (!$this->checkConditions($automation, $user)) {
            return;
        }

        // Calculate scheduled time
        $scheduledFor = now()->addSeconds($automation->getDelayInSeconds());

        NewsletterAutomationLog::create([
            'automation_id' => $automation->id,
            'user_id' => $user->id,
            'trigger_event' => $automation->trigger_event,
            'trigger_entity_id' => $entityId,
            'trigger_entity_type' => $entityType,
            'triggered_at' => now(),
            'scheduled_for' => $scheduledFor,
            'status' => 'pending',
        ]);

        Log::info('Automation scheduled', [
            'automation' => $automation->name,
            'user_id' => $user->id,
            'scheduled_for' => $scheduledFor,
        ]);
    }

    /**
     * Check automation conditions
     */
    protected function checkConditions(NewsletterAutomation $automation, User $user): bool
    {
        $conditions = $automation->conditions ?? [];

        // Check newsletter preferences
        $preference = $user->newsletterPreference;

        if (!$preference) {
            return true; // No preference = allow
        }

        // Check specific subscription types
        if (in_array($automation->trigger_event, ['weekly_digest', 'monthly_digest'])) {
            if (!$preference->weekly_digest) {
                return false;
            }
        }

        if (in_array($automation->trigger_event, ['new_listings_digest', 'similar_listing_added'])) {
            if (!$preference->new_listings) {
                return false;
            }
        }

        if ($automation->trigger_event === 'price_dropped') {
            if (!$preference->price_alerts) {
                return false;
            }
        }

        return true;
    }

    /**
     * Process pending automations
     */
    public function processPending(): array
    {
        $logs = NewsletterAutomationLog::readyToSend()
            ->with(['automation', 'user'])
            ->limit(100)
            ->get();

        $sent = 0;
        $failed = 0;

        foreach ($logs as $log) {
            try {
                $this->sendAutomationEmail($log);
                $sent++;
            } catch (\Exception $e) {
                $log->markAsFailed($e->getMessage());
                $failed++;

                Log::error('Automation email failed', [
                    'log_id' => $log->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return ['sent' => $sent, 'failed' => $failed];
    }

    /**
     * Send automation email
     */
    protected function sendAutomationEmail(NewsletterAutomationLog $log): void
    {
        $automation = $log->automation;
        $user = $log->user;

        if (!$user || !$user->email) {
            throw new \Exception('User not found or has no email');
        }

        // Create a temporary newsletter for sending
        $newsletter = new Newsletter([
            'title' => $automation->name,
            'subject' => $this->replacePlaceholders($automation->email_subject, $user, $log),
            'content' => $this->replacePlaceholders($automation->email_content, $user, $log),
            'type' => 'manual',
        ]);
        $newsletter->id = 0; // Temporary ID

        Mail::to($user->email)->send(new NewsletterEmail($newsletter, $user));

        $log->markAsSent();
    }

    /**
     * Replace placeholders in content
     */
    protected function replacePlaceholders(string $content, User $user, NewsletterAutomationLog $log): string
    {
        $replacements = [
            '{{user_name}}' => $user->name ?? '',
            '{{user_first_name}}' => $user->first_name ?? $user->name ?? '',
            '{{user_email}}' => $user->email ?? '',
            '{{current_date}}' => now()->format('Y. m. d.'),
            '{{current_year}}' => now()->year,
        ];

        // Add entity-specific placeholders if applicable
        if ($log->trigger_entity_type === 'App\\Modules\\Estates\\Models\\Estate' && $log->trigger_entity_id) {
            $estate = \App\Modules\Estates\Models\Estate::find($log->trigger_entity_id);
            if ($estate) {
                $replacements['{{listing_title}}'] = $estate->name ?? '';
                $replacements['{{listing_price}}'] = number_format($estate->price ?? 0, 0, ',', ' ') . ' Ft';
                $replacements['{{listing_url}}'] = config('app.frontend_url') . '/ingatlan/' . $estate->slug;
            }
        }

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    /**
     * Get automation statistics
     */
    public function getStatistics(NewsletterAutomation $automation): array
    {
        $logs = $automation->logs();

        return [
            'total_triggered' => $logs->count(),
            'total_pending' => $logs->where('status', 'pending')->count(),
            'total_sent' => $automation->total_sent,
            'total_failed' => $logs->where('status', 'failed')->count(),
            'total_cancelled' => $logs->where('status', 'cancelled')->count(),
            'open_rate' => $automation->total_sent > 0
                ? round(($automation->total_opened / $automation->total_sent) * 100, 1)
                : 0,
            'click_rate' => $automation->total_sent > 0
                ? round(($automation->total_clicked / $automation->total_sent) * 100, 1)
                : 0,
        ];
    }
}
