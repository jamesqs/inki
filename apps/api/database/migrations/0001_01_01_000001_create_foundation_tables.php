<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city');
            $table->string('county');
            $table->string('zip');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->string('website')->nullable();
            $table->string('vat_number');
            $table->string('registration_number')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique('phone');
            $table->unique('email');
            $table->unique('vat_number');
        });

        Schema::create('counties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('country_code');
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->json('group_order')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique('slug');
        });

        Schema::create('subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
            $table->index('category_id');
        });

        Schema::create('attributes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
            $table->string('type')->default('text');
            $table->string('unit', 50)->nullable();
            $table->json('options')->nullable();
            $table->json('conditional_fields_true')->nullable();
            $table->json('conditional_fields_false')->nullable();
            $table->json('conditional_fields_map')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_searchable')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('attribute_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attribute_id')->constrained('attributes')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->boolean('required')->default(false);
            $table->integer('order')->default(0);
            $table->string('group')->nullable();
            $table->timestamps();

            $table->unique(['attribute_id', 'category_id']);
            $table->index(['category_id', 'order']);
        });

        Schema::create('attribute_subcategory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attribute_id')->constrained('attributes')->cascadeOnDelete();
            $table->foreignId('subcategory_id')->constrained('subcategories')->cascadeOnDelete();
            $table->boolean('required')->default(false);
            $table->integer('order')->default(0);
            $table->string('group')->nullable();
            $table->string('listing_type', 10)->nullable();
            $table->timestamps();

            $table->unique(['attribute_id', 'subcategory_id']);
            $table->index(['subcategory_id', 'order']);
        });

        Schema::create('feature_flags', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('label');
            $table->text('description')->nullable();
            $table->boolean('enabled')->default(false);
            $table->string('group')->default('general');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique('key');
        });

        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('name');
            $table->string('subject');
            $table->text('content');
            $table->json('variables')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('key');
        });

        Schema::create('highlight_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique('slug');
        });

        Schema::create('static_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->date('effective_date')->nullable();
            $table->timestamps();

            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('static_pages');
        Schema::dropIfExists('highlight_types');
        Schema::dropIfExists('email_templates');
        Schema::dropIfExists('feature_flags');
        Schema::dropIfExists('attribute_subcategory');
        Schema::dropIfExists('attribute_category');
        Schema::dropIfExists('attributes');
        Schema::dropIfExists('subcategories');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('counties');
        Schema::dropIfExists('companies');
    }
};
