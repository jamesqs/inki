<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subject');
            $table->longText('content');
            $table->enum('type', ['weekly', 'monthly', 'featured', 'new_listings', 'price_alert', 'manual'])->default('manual');
            $table->enum('status', ['draft', 'scheduled', 'sending', 'sent', 'failed'])->default('draft');
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('sent_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->json('recipient_filters')->nullable();
            $table->integer('recipients_count')->default(0);
            $table->integer('sent_count')->default(0);
            $table->integer('failed_count')->default(0);
            $table->integer('opened_count')->default(0);
            $table->integer('clicked_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
            $table->index('type');
        });

        Schema::create('newsletter_automations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('trigger_event');
            $table->integer('delay_value')->default(0);
            $table->enum('delay_unit', ['minutes', 'hours', 'days', 'weeks'])->default('days');
            $table->foreignId('newsletter_template_id')->nullable()->constrained('newsletters')->nullOnDelete();
            $table->string('email_subject');
            $table->text('email_content');
            $table->json('recipient_filters')->nullable();
            $table->json('conditions')->nullable();
            $table->boolean('is_active')->default(false);
            $table->integer('priority')->default(0);
            $table->integer('total_sent')->default(0);
            $table->integer('total_opened')->default(0);
            $table->integer('total_clicked')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('newsletter_automation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('automation_id')->constrained('newsletter_automations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('trigger_event');
            $table->unsignedBigInteger('trigger_entity_id')->nullable();
            $table->string('trigger_entity_type')->nullable();
            $table->timestamp('triggered_at');
            $table->timestamp('scheduled_for');
            $table->timestamp('sent_at')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed', 'cancelled'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['automation_id', 'user_id']);
            $table->index(['status', 'scheduled_for']);
        });

        Schema::create('newsletter_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_id')->constrained('newsletters')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('event_type', ['sent', 'delivered', 'opened', 'clicked', 'bounced', 'unsubscribed']);
            $table->string('link_url')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['newsletter_id', 'user_id']);
            $table->index(['newsletter_id', 'event_type']);
            $table->index('event_type');
        });

        Schema::create('user_newsletter_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->boolean('weekly_digest')->default(true);
            $table->boolean('featured_properties')->default(true);
            $table->boolean('price_alerts')->default(false);
            $table->boolean('new_listings')->default(true);
            $table->boolean('marketing_emails')->default(false);
            $table->boolean('seller_statistics')->default(true);
            $table->boolean('seller_listing_alerts')->default(true);
            $table->boolean('seller_price_suggestions')->default(true);
            $table->boolean('seller_reminders')->default(true);
            $table->json('preferred_categories')->nullable();
            $table->json('preferred_locations')->nullable();
            $table->integer('min_price')->nullable();
            $table->integer('max_price')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_newsletter_preferences');
        Schema::dropIfExists('newsletter_analytics');
        Schema::dropIfExists('newsletter_automation_logs');
        Schema::dropIfExists('newsletter_automations');
        Schema::dropIfExists('newsletters');
    }
};
