<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('legacy_key')->nullable()->index();
            // Category listing page (hero)
            $table->string('page_title')->nullable();
            $table->string('page_subtitle')->nullable();
            $table->string('banner_image')->nullable();
            // Card on Courses page
            $table->text('card_description')->nullable();
            $table->string('card_image')->nullable();
            $table->string('card_badge')->nullable();
            $table->string('card_badge_icon')->nullable();
            $table->string('card_button_text')->nullable();
            // Navbar dropdown
            $table->string('menu_label')->nullable();
            $table->string('menu_icon')->nullable();
            $table->boolean('show_in_menu')->default(true);
            // Home page "Training Streams" slider
            $table->string('home_label')->nullable();
            $table->text('home_description')->nullable();
            $table->string('home_image')->nullable();
            $table->boolean('show_on_home')->default(true);
            // SEO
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
        Schema::dropIfExists('course_categories');
    }
};
