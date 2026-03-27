<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estate_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estate_id')->constrained('estates')->cascadeOnDelete();
            $table->foreignId('highlight_type_id')->constrained('highlight_types')->cascadeOnDelete();
            $table->timestamp('featured_from')->nullable();
            $table->timestamp('featured_until')->nullable();
            $table->integer('featured_order')->default(0);
            $table->foreignId('featured_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('featured_at')->nullable();
            $table->timestamps();

            $table->unique(['estate_id', 'highlight_type_id']);
            $table->index('highlight_type_id');
            $table->index('featured_by');
            $table->index('featured_order');
            $table->index(['featured_from', 'featured_until']);
        });

        Schema::create('estate_removal_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estate_id')->constrained('estates')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('original_price', 15, 2);
            $table->enum('listing_type', ['sale', 'rent']);
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->enum('removal_reason', ['sold', 'rented', 'no_longer_available', 'changed_mind', 'other']);
            $table->decimal('final_price', 15, 2)->nullable();
            $table->text('notes')->nullable();
            $table->decimal('price_difference', 15, 2)->nullable();
            $table->decimal('price_change_percentage', 5, 2)->nullable();
            $table->integer('days_listed')->nullable();
            $table->timestamp('removed_at');
            $table->timestamps();

            $table->index('estate_id');
            $table->index('location_id');
            $table->index('user_id');
            $table->index('removal_reason');
            $table->index('removed_at');
            $table->index(['category_id', 'location_id']);
        });

        Schema::create('estate_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estate_id')->constrained('estates')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('revision_type', ['created', 'updated', 'status_changed', 'admin_action'])->default('updated');
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->json('changes')->nullable();
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->index('estate_id');
            $table->index('user_id');
            $table->index('created_at');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estate_id')->constrained('estates')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('receiver_id');
            $table->index(['estate_id', 'created_at']);
            $table->index(['sender_id', 'receiver_id']);
            $table->index('read_at');
        });

        Schema::create('user_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('estate_id')->constrained('estates')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'estate_id']);
            $table->index('user_id');
            $table->index('estate_id');
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type');
            $table->foreignId('estate_id')->nullable()->constrained('estates')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metadata')->nullable();
            $table->string('session_id', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index('created_at');
            $table->index(['event_type', 'created_at']);
            $table->index(['estate_id', 'event_type']);
            $table->index(['user_id', 'event_type']);
            $table->index('event_type');
            $table->index('estate_id');
            $table->index('user_id');
            $table->index('session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('user_favorites');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('estate_revisions');
        Schema::dropIfExists('estate_removal_statistics');
        Schema::dropIfExists('estate_highlights');
    }
};
