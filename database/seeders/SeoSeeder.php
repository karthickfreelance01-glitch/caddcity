<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use Illuminate\Database\Seeder;

class SeoSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'home' => [
                'page_name' => 'Home',
                'meta_title' => 'CADD CITY | Technical Training Academy - Kumbakonam',
                'meta_description' => 'CADD CITY is a technical training academy in Kumbakonam offering AutoCAD, SOLIDWORKS, Revit, STAAD Pro, 3Ds Max, BIM, Primavera, Generative AI and 3D Printing courses with 100% practical training.',
                'meta_keywords' => 'CADD CITY, CAD training Kumbakonam, AutoCAD course Kumbakonam, SOLIDWORKS training, Revit course, STAAD Pro, Primavera, BIM course, 3D printing course',
            ],
            'about' => [
                'page_name' => 'About Us',
                'meta_title' => 'About Us | CADD CITY Kumbakonam',
                'meta_description' => 'Learn about CADD CITY, a specialized CAD and technical software training academy in Kumbakonam with expert trainers, modern labs and online / offline classes.',
                'meta_keywords' => 'about CADD CITY, CAD academy Kumbakonam, technical training institute',
            ],
            'courses' => [
                'page_name' => 'Courses',
                'meta_title' => 'Courses | CADD CITY Kumbakonam',
                'meta_description' => 'Explore Mechanical CAD, Electrical CAD, Civil & Architecture, Generative AI, Project Management and Hybrid & 3D Printing course streams at CADD CITY Kumbakonam.',
                'meta_keywords' => 'CAD courses, mechanical CAD, civil CAD, electrical CAD, generative AI course, project management course',
            ],
            'contact' => [
                'page_name' => 'Contact Us',
                'meta_title' => 'Contact Us | CADD CITY Kumbakonam',
                'meta_description' => 'Contact CADD CITY at Sai Towers, Kamaraj Road, Kumbakonam. Call +91 96550 05188 or WhatsApp us for course details and admissions.',
                'meta_keywords' => 'CADD CITY contact, CADD CITY Kumbakonam address, CAD institute phone number',
            ],
            'enquiry' => [
                'page_name' => 'Enquiry',
                'meta_title' => 'Course Enquiry & Registration | CADD CITY',
                'meta_description' => 'Submit a course enquiry to CADD CITY Kumbakonam for syllabus, batch timings and fee details.',
                'meta_keywords' => 'CADD CITY admission, course enquiry, CAD course fees',
            ],
        ];

        foreach ($pages as $key => $data) {
            SeoPage::firstOrCreate(['page_key' => $key], $data + ['robots' => 'index, follow']);
        }
    }
}
