<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_category_id')->constrained('course_categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('card_title')->nullable();
            $table->string('slug')->unique();
            $table->string('legacy_slug')->nullable()->index();
            $table->string('duration')->nullable();
            $table->string('image')->nullable();
            $table->string('banner_image')->nullable();
            $table->text('card_description')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->json('key_topics')->nullable();
            $table->json('modules')->nullable();
            $table->json('outcomes')->nullable();
            $table->string('training_mode')->nullable();
            $table->string('certification')->nullable();
            $table->string('batch_slots')->nullable();
            $table->string('location')->nullable();
            $table->string('fee')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('og_image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
