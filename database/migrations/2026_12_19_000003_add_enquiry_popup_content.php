<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Adds the editable "Thank-you Popup" content (Admin > Page Content > Enquiry Page) to an already-seeded database.
 */
return new class extends Migration
{
    public function up(): void
    {
        // The popup heading already says "Thank you, {name}!", so drop the repeated "Thank you!" from the default message
        DB::table('settings')->where('key', 'enquiry_success_message')
            ->where('value', 'Thank you! Your enquiry has been received. Our counselor will contact you shortly.')
            ->update(['value' => 'Your enquiry has been received successfully. Our counselor will contact you shortly.']);
        Cache::forget('site_settings');

        $exists = DB::table('page_sections')->where('page', 'enquiry')->where('section', 'popup')->exists();
        if ($exists) {
            return;
        }

        $pages = require database_path('seeders/data/pages.php');

        DB::table('page_sections')->insert([
            'page' => 'enquiry',
            'section' => 'popup',
            'data' => json_encode($pages['enquiry']['popup']),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Cache::forget('page_sections_enquiry');
    }

    public function down(): void
    {
        DB::table('page_sections')->where('page', 'enquiry')->where('section', 'popup')->delete();
        Cache::forget('page_sections_enquiry');
    }
};
