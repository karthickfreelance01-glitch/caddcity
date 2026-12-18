<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Contact & Enquiry forms now only save the enquiry (no WhatsApp redirect).
 * Updates the button text already stored in the database and removes the old setting.
 */
return new class extends Migration
{
    public function up(): void
    {
        $buttons = ['contact' => 'Submit Message', 'enquiry' => 'Submit Enquiry'];

        foreach ($buttons as $page => $text) {
            $row = DB::table('page_sections')->where('page', $page)->where('section', 'form')->first();
            if (! $row) {
                continue;
            }
            $data = json_decode($row->data ?? '[]', true) ?: [];
            if (! isset($data['button_text']) || stripos($data['button_text'], 'whatsapp') !== false) {
                $data['button_text'] = $text;
                DB::table('page_sections')->where('id', $row->id)->update(['data' => json_encode($data), 'updated_at' => now()]);
            }
            Cache::forget('page_sections_'.$page);
        }

        DB::table('settings')->where('key', 'enquiry_to_whatsapp')->delete();
        Cache::forget('site_settings');
    }

    public function down(): void
    {
        //
    }
};
