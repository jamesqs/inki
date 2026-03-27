<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->integer('importance')->default(0);
            $table->foreignId('county_id')->constrained('counties')->cascadeOnDelete();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('type')->nullable();
            $table->boolean('has_districts')->default(false);
            $table->boolean('has_sub_districts')->default(false);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['name', 'importance'], 'idx_location_search');
        });

        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->integer('importance')->default(0);
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['location_id', 'slug']);
        });

        Schema::create('zip_codes', function (Blueprint $table) {
            $table->id();
            $table->string('zip_code', 4);
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->timestamps();

            $table->index('zip_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zip_codes');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('locations');
    }
};
