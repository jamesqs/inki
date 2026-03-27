<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feed_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // post, estate_created, estate_approved, estate_rejected, boost_started, boost_ended, member_joined
            $table->text('body')->nullable(); // user-written content for posts
            $table->foreignId('estate_id')->nullable()->constrained()->nullOnDelete();
            $table->json('metadata')->nullable(); // extra context
            $table->timestamps();

            $table->index(['company_id', 'created_at']);
        });

        Schema::create('feed_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feed_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_comments');
        Schema::dropIfExists('feed_items');
    }
};
