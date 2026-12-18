<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'CADD CITY',
            'tagline' => 'Learn Here Lead Everywhere',
            'logo' => 'images/logo.jpeg',
            'favicon' => 'images/logo.jpeg',
            'show_topbar' => '1',
            'enquiry_button_text' => 'For Enquiry',

            'address_short' => 'Sai Towers, Madhuram Nagar, Kamaraj Road, Kumbakonam - 612001',
            'address_full' => 'Sai Towers, Madhuram Nagar, Near National Furniture, Kamaraj Road, Kumbakonam - 612001',
            'phone_mobile' => '+91 96550 05188',
            'phone_landline' => '0435 4057527',
            'email' => '',
            'working_hours' => 'Mon - Sat: 8:30 AM – 7:30 PM',
            'campus_name' => 'Kumbakonam Center',
            'map_embed_url' => 'https://maps.google.com/maps?q=CADD+CITY,+SAI+TOWERS,+Kamaraj+Rd,+MADHURAM+NAGAR,+Anna+Nagar,+Kumbakonam,+Tamil+Nadu+612001&t=&z=15&ie=UTF8&iwloc=&output=embed',

            'whatsapp_number' => '919655005188',
            'whatsapp_float_message' => 'Hello CADD CITY, I want to know details about your courses.',
            'enquiry_to_whatsapp' => '1',
            'enquiry_success_message' => 'Thank you! Your enquiry has been received. Our counselor will contact you shortly.',
            'enquiry_notify_email' => '',

            'footer_about' => 'CADD CITY is a specialized technical training academy focused on delivering industry-oriented CAD, Civil, IT, and Project Management software education in Kumbakonam.',
            'copyright' => '© {year} CADD CITY Technical Training Academy. All Rights Reserved.',
            'footer_location' => 'Kumbakonam, Tamil Nadu',
            'facebook_url' => '',
            'instagram_url' => '',
            'linkedin_url' => '',
            'youtube_url' => '',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget(Setting::CACHE_KEY);
    }
}
