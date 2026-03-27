<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('ai_meta')->nullable();
            $table->string('youtube_url')->nullable();
            $table->json('floor_plan_data')->nullable()->comment('Floor plan data');
            $table->decimal('price', 15, 2)->nullable();
            $table->enum('price_type', ['fixed', 'auction'])->default('fixed');
            $table->string('currency', 3)->default('HUF');
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->foreignId('district_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained('subcategories')->nullOnDelete();
            $table->enum('listing_type', ['sale', 'rent'])->default('sale');
            $table->boolean('is_new_building')->default(false);
            $table->enum('status', ['draft', 'pending_review', 'approved', 'rejected', 'archived'])->default('draft');
            $table->enum('admin_review_status', ['pending', 'approved', 'suggestions_sent', 'returned_to_draft'])->nullable();
            $table->text('admin_review_notes')->nullable();
            $table->timestamp('admin_reviewed_at')->nullable();
            $table->foreignId('admin_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_featured')->default(false);
            $table->timestamp('featured_from')->nullable();
            $table->timestamp('featured_until')->nullable();
            $table->integer('featured_order')->default(0);
            $table->enum('removal_reason', ['sold', 'rented', 'no_longer_available', 'changed_mind', 'other'])->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('accepted')->default(false);
            $table->boolean('sold')->default(false);
            $table->boolean('published')->default(false);
            $table->string('address')->nullable();
            $table->string('zip')->nullable();
            $table->json('address_data')->nullable();
            $table->json('custom_attributes')->nullable();
            $table->json('photos')->nullable();
            $table->json('flagged_photos')->nullable();
            $table->integer('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('featured_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('featured_at')->nullable();

            // Composite indexes
            $table->index(['is_featured', 'featured_order']);
            $table->index(['is_featured', 'featured_until']);
            $table->index(['status', 'admin_review_status'], 'idx_estates_status_admin_review');

            // Single-column indexes (avoiding duplicates from foreign keys which are auto-indexed)
            $table->index('status', 'idx_estates_status');
            $table->index('price', 'idx_estates_price');
            $table->index('published_at', 'idx_estates_published_at');
            $table->index('created_at', 'idx_estates_created_at');
            $table->index('name', 'idx_estates_name');
            $table->index('admin_review_status', 'idx_estates_admin_review_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estates');
    }
};
