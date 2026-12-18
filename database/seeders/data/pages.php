<?php

/*
 * Default page content, taken from the CADD CITY HTML template.
 * Loaded by PageSectionSeeder. After seeding, edit everything from Admin > Page Content.
 */

$U = 'https://images.unsplash.com/';

return [

    'home' => [
        'hero' => [
            'badge' => 'Technical Training Academy • Kumbakonam',
            'title' => 'Learn Here. Lead Everywhere.',
            'subtitle' => 'Specialized technical training academy in Kumbakonam delivering structured, industry-oriented CAD, Civil, IT, and Project Management software education with practical real-time workflows.',
            'image' => 'https://i.pinimg.com/736x/e3/16/43/e31643e34bf2c452ba673eec134f1ba2.jpg',
            'btn1_text' => 'Explore Courses',
            'btn1_link' => '/courses',
            'btn2_text' => 'About Academy',
            'btn2_link' => '/about-us',
        ],
        'about' => [
            'title' => 'About CADD CITY',
            'text' => 'CADD CITY is a specialized technical training academy focused on delivering industry-oriented design software education in Kumbakonam. We provide structured training in CAD-based applications with practical implementation, real-time workflows, and project-based learning methodologies under experienced trainers.',
            'image' => 'https://sparktraining.in/wp-content/uploads/2014/04/857422_151197548375606_564146900_o.jpg',
            'btn1_text' => 'Read Full Profile',
            'btn1_link' => '/about-us',
            'btn2_text' => 'Get In Touch',
            'btn2_link' => '/contact-us',
        ],
        'streams' => [
            'label' => 'Skill Upgradation',
            'title' => 'Our Training Streams',
            'link_text' => 'View Courses',
        ],
        'stats' => [
            'items' => [
                ['value' => '26+', 'label' => 'Specialized Courses'],
                ['value' => '100%', 'label' => 'Hands-on Practical'],
                ['value' => '5', 'label' => 'Core Disciplines'],
                ['value' => 'KUM', 'label' => 'Kumbakonam Campus'],
            ],
        ],
        'steps' => [
            'label' => 'How We Train',
            'title' => 'Structured 4-Step Learning Path',
            'items' => [
                ['number' => '01', 'title' => 'Fundamentals', 'text' => 'Mastering software interface, geometric coordinate systems, tools, and standard engineering drafting rules.'],
                ['number' => '02', 'title' => 'Practical Labs', 'text' => 'Daily 100% hands-on exercises working on actual production drawings, blueprints, and assembly layouts.'],
                ['number' => '03', 'title' => 'Live Projects', 'text' => 'Independent real-time capstone design project modeling to solve industrial engineering constraints.'],
                ['number' => '04', 'title' => 'Certification', 'text' => 'Comprehensive evaluation, portfolio creation, and globally verified course completion certification.'],
            ],
        ],
        'tools' => [
            'label' => 'Industry Software Stack',
            'title' => 'Tools & Technologies You Will Master',
            'items' => [
                ['icon' => 'fa-solid fa-compass-drafting', 'name' => 'AutoCAD'],
                ['icon' => 'fa-solid fa-cube', 'name' => 'SOLIDWORKS'],
                ['icon' => 'fa-solid fa-city', 'name' => 'Revit BIM'],
                ['icon' => 'fa-solid fa-building-columns', 'name' => 'STAAD Pro'],
                ['icon' => 'fa-solid fa-vr-cardboard', 'name' => '3Ds Max & V-Ray'],
                ['icon' => 'fa-solid fa-chart-gantt', 'name' => 'Primavera PPM'],
                ['icon' => 'fa-solid fa-print', 'name' => '3D Printing'],
                ['icon' => 'fa-solid fa-microchip', 'name' => 'NX CAM & FEA'],
            ],
        ],
        'who_join' => [
            'title' => 'Who Can Join CADD CITY?',
            'icon' => 'fa-solid fa-user-graduate',
            'items' => [
                ['title' => 'Engineering & Diploma Students (Mech, Civil, EEE, CSE, IT)', 'text' => 'Build strong practical software skills required for core campus placements.'],
                ['title' => 'Working Professionals & Draftsmen', 'text' => 'Upgrade to modern BIM, 5D Navisworks, GD&T, and Advanced Project Management.'],
                ['title' => 'Job Seekers & Fresh Graduates', 'text' => 'Develop an industry-standard design portfolio to get hired rapidly in engineering firms.'],
            ],
        ],
        'advantages' => [
            'title' => 'Student Learning Advantages',
            'icon' => 'fa-solid fa-award',
            'items' => [
                ['icon' => 'fa-solid fa-clock-rotate-left', 'title' => 'Flexible Timings', 'text' => 'Morning, Evening & Weekend batches for college students & employees.'],
                ['icon' => 'fa-solid fa-users-gear', 'title' => '1-on-1 Guidance', 'text' => 'Individual workstation practicals with direct trainer attention.'],
                ['icon' => 'fa-solid fa-file-shield', 'title' => 'Recognized Certificate', 'text' => 'Verified credential to showcase on your professional resume & LinkedIn.'],
                ['icon' => 'fa-solid fa-briefcase', 'title' => 'Interview Prep', 'text' => 'Technical viva questions, drawing test workouts, and portfolio assembly.'],
            ],
        ],
    ],

    'about' => [
        'hero' => [
            'badge' => 'Academy Profile',
            'title' => 'About CADD CITY',
            'line1' => 'Learn Here. Lead Everywhere',
            'line2' => 'Online / Offline',
            'image' => $U.'photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80',
        ],
        'intro' => [
            'image' => 'https://static.wixstatic.com/media/222583_e7c2b1d86d6c4810aa9f3377300bb865~mv2.png/v1/fill/w_980,h_762,al_c,q_90,usm_0.66_1.00_0.01,enc_avif,quality_auto/222583_e7c2b1d86d6c4810aa9f3377300bb865~mv2.png',
            'image_caption' => 'Live Drafting & Modeling Sessions',
            'float_title' => 'Industry-Grade',
            'float_subtitle' => 'Structured Training',
            'pill' => 'PIONEERING TECHNICAL TRAINING',
            'heading' => "Empowering Future\nEngineers & Designers",
            'text' => '<strong class="text-dark">CADD CITY</strong> is a specialized technical training academy in Kumbakonam dedicated to bridging the gap between academic education and industry drafting demands. We deliver practical CAD workflows, software precision, and project execution methodologies.',
            'features' => [
                ['icon' => 'fa-solid fa-sliders', 'title' => 'Practical Workflow', 'text' => 'Project-based learning on real industrial blueprint drawings.'],
                ['icon' => 'fa-solid fa-user-tie', 'title' => 'Expert Trainers', 'text' => 'Systematic software guidance from experienced professionals.'],
            ],
            'quote' => '"Learn Here Lead Everywhere" — Nurturing technical proficiency, drafting accuracy, and software efficiency.',
        ],
        'vision_mission' => [
            'image1' => $U.'photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80',
            'image2' => 'https://static.independent.co.uk/s3fs-public/thumbnails/image/2013/09/03/23/academies-gt.jpg',
            'vision_title' => 'Our Vision',
            'vision_text' => 'To establish CADD CITY as a leading technical training hub that develops highly skilled design professionals with strong analytical capability, precision, and software expertise, meeting global industry demands.',
            'mission_title' => 'Our Mission',
            'mission_intro' => 'To deliver high-quality technical training through:',
            'mission_points' => "Advanced CAD software modules & structured learning systems\nPractical exposure with real-time design workflows\nSkill-oriented training focused on accuracy & productivity\nContinuous upgradation with latest technical standards\nProfessional guidance from experienced trainers",
        ],
        'modes' => [
            'badge' => 'Flexible Training Delivery',
            'title' => 'Learn Your Way: Classroom & Online',
            'subtitle' => 'Choose the learning mode that fits your academic and professional schedule',
            'items' => [
                [
                    'icon' => 'fa-solid fa-desktop', 'badge' => 'In-Campus', 'badge_color' => 'success',
                    'title' => 'Offline Classroom Training',
                    'text' => 'Hands-on learning directly at our Kumbakonam campus with individual high-end CAD/IT workstations and face-to-face mentorship.',
                    'points' => "Dedicated high-performance PC per student\nDirect 1-on-1 doubt clearance with lab instructors\nPrint-ready blueprint drawing practice sessions",
                    'footer_icon' => 'fa-solid fa-location-dot text-warning', 'footer_text' => 'Sai Towers, Kumbakonam Campus',
                ],
                [
                    'icon' => 'fa-solid fa-globe', 'badge' => 'Live Instructor-Led', 'badge_color' => 'primary',
                    'title' => 'Online Interactive Sessions',
                    'text' => 'Attend live interactive classes from anywhere with real-time screen sharing, remote desktop software support, and session recordings.',
                    'points' => "Live mentor guidance with screen-share assistance\nRemote software setup & tool troubleshooting\nDigital course materials, datasets & e-certification",
                    'footer_icon' => 'fa-solid fa-wifi text-success', 'footer_text' => 'Flexible Slots for Working Professionals & Outstation Students',
                ],
            ],
        ],
        'why' => [
            'label' => 'Quality Assurance',
            'title' => 'Why Choose CADD CITY',
            'cards' => [
                ['image' => 'https://undergrad.cornell.edu/sites/default/files/styles/article_banner_short_832x347_/public/2024-02/Student%20in%20Rockefeller%20Hall%20class.jpg?h=d07d10a6&itok=Er4HZm1U', 'title' => '100% Practical Labs', 'text' => 'Every theoretical concept is backed by daily hands-on workstation practice using real-world engineering blueprints and production sheets.'],
                ['image' => $U.'photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80', 'title' => 'Experienced Mentors', 'text' => 'Learn directly under technical trainers with proven domain experience in structural CAD, BIM implementation, and software workflows.'],
                ['image' => $U.'photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=600&q=80', 'title' => 'Recognized Certificate', 'text' => 'Earn verifiable course completion credentials and build an industry-standard portfolio to qualify for top design and engineering jobs.'],
            ],
            'features' => [
                ['icon' => 'fa-solid fa-desktop', 'title' => 'Modern CAD Lab', 'text' => 'High-end dedicated workstations equipped with the latest design software suites.'],
                ['icon' => 'fa-solid fa-clock-rotate-left', 'title' => 'Flexible Batches', 'text' => 'Morning, evening, and weekend batches customized for college students and working professionals.'],
                ['icon' => 'fa-solid fa-file-circle-check', 'title' => 'Project Portfolio', 'text' => 'Creation of live drawing sets, 3D renderings, and project case studies for interview presentation.'],
                ['icon' => 'fa-solid fa-user-check', 'title' => 'Career Guidance', 'text' => 'Mock interview preparation, technical drafting test practice, and placement assistance.'],
            ],
        ],
    ],

    'courses' => [
        'hero' => [
            'badge' => 'Specialized Domains',
            'title' => 'Course Streams',
            'subtitle' => 'Select a category to view specialized software programs & syllabus',
            'image' => $U.'photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1920&q=80',
        ],
    ],

    'category' => [
        'hero' => [
            'image' => $U.'photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1920&q=80',
            'back_text' => 'Back to All Categories',
            'default_subtitle' => 'Click any course to view full syllabus & modules',
            'module_label' => 'Module',
            'details_text' => 'Click for Details',
            'topics_label' => 'Key Modules:',
            'button_text' => 'Full Syllabus & Details',
            'empty_text' => 'New courses in this stream will be announced soon. Please contact us for details.',
        ],
    ],

    'course' => [
        'hero' => [
            'image' => $U.'photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1920&q=80',
            'back_text' => 'Back to Courses',
        ],
        'labels' => [
            'overview_title' => 'Course Overview',
            'syllabus_title' => 'Detailed Curriculum & Syllabus Breakdown',
            'outcomes_title' => 'Career & Practical Outcomes',
            'sidebar_title' => 'Course Details',
            'whatsapp_button' => 'Enroll / Inquire on WhatsApp',
            'enquiry_button' => 'Submit Online Enquiry',
            'whatsapp_message' => 'Hello CADD CITY, I want more details & fee structure for the *{course}* ({duration}) course.',
        ],
        'defaults' => [
            'training_mode' => '100% Practical (Workstation)',
            'certification' => 'ISO Verified Certificate',
            'batch_slots' => 'Morning / Evening / Weekend',
            'location' => 'Kumbakonam Campus',
        ],
    ],

    'contact' => [
        'hero' => [
            'badge' => 'Get In Touch',
            'title' => 'Contact CADD CITY',
            'subtitle' => 'Reach out to our technical counselors for course guidance & admissions',
        ],
        'cards' => [
            'campus_title' => 'Our Campus',
            'phone_title' => 'Direct Phone Support',
            'whatsapp_title' => 'WhatsApp Helpline',
            'whatsapp_hours' => 'Mon - Sat: 8:30 AM – 7:30 PM',
            'whatsapp_button' => 'Chat on WhatsApp',
            'whatsapp_message' => 'Hello CADD CITY, I want to know more details about admissions.',
        ],
        'form' => [
            'badge' => 'Quick Message',
            'title' => 'Send Us a Message',
            'subtitle' => 'Submit your details below and our counselor will assist you directly.',
            'button_text' => 'Submit Message',
        ],
        'info' => [
            'items' => [
                ['icon' => 'fa-solid fa-calendar-check', 'title' => 'Admission Guidance', 'text' => 'Visit our center for a free course demo, syllabus review, and personalized counseling.'],
                ['icon' => 'fa-solid fa-clock-rotate-left', 'title' => 'Flexible Batch Slots', 'text' => 'Morning (8:30 AM - 1:00 PM), Evening (4:30 PM - 7:30 PM), and special Weekend batches available.'],
                ['icon' => 'fa-solid fa-laptop-code', 'title' => 'Individual Workstations', 'text' => 'Dedicated high-performance CAD computer systems for 100% practical software workouts.'],
            ],
        ],
        'assist' => [
            'title' => 'Need Immediate Assistance?',
            'text' => 'Speak directly with our technical coordinator today.',
            'button_text' => 'Call',
        ],
    ],

    'enquiry' => [
        'hero' => [
            'badge' => 'Admission Desk',
            'title' => 'Course Enquiry & Registration',
            'subtitle' => 'Get in touch with our technical counselors for syllabus, batches & fee details',
            'image' => $U.'photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80',
        ],
        'form' => [
            'badge' => 'Direct Registration',
            'title' => 'Student Enquiry Form',
            'subtitle' => 'Fill in your requirements below to receive a direct counseling call & syllabus PDF.',
            'button_text' => 'Submit Enquiry',
            'note' => 'Your details are safe with us. Our counselor will respond promptly.',
            'qualifications' => "BE / B.Tech (Mechanical / Auto)\nBE / B.Tech (Civil / Arch)\nBE / B.Tech (CSE / IT / ECE / EEE)\nDiploma in Engineering\nArts & Science / MCA\nWorking Professional\nSchool Student / Other",
            'batches' => "Morning Batch (8:30 AM - 1:00 PM)\nEvening Batch (4:30 PM - 7:30 PM)\nWeekend Special Batch (Sat & Sun)\nFast-Track Training",
        ],
        'info' => [
            'items' => [
                ['icon' => 'fa-solid fa-comments-dollar', 'title' => 'Free Counseling & Demo', 'subtitle' => 'Direct syllabus discussion', 'text' => 'Visit our Kumbakonam campus directly for free demo classes, 1-on-1 career guidance, and live lab workstation reviews before enrolling.'],
                ['icon' => 'fa-solid fa-certificate', 'title' => 'Recognized Certification', 'subtitle' => 'ISO verified credentials', 'text' => 'Receive industry-recognized course completion certificates with verifiable credentials and capstone project portfolios for corporate interviews.'],
            ],
        ],
        'popup' => [
            'title' => 'Thank you, {name}!',
            'steps_title' => 'What happens next',
            'steps' => "Our counselor will call you on {phone} within 24 hours\nYou will receive the syllabus, batch timings & fee details\nVisit our Kumbakonam campus for a free demo class",
            'primary_button' => 'Done',
            'secondary_button' => 'Explore Courses',
            'secondary_link' => '/courses',
            'help_text' => 'Need urgent help? Call',
        ],
        'helpline' => [
            'title' => 'Direct Helpline',
            'subtitle' => 'Mon - Sat: 8:30 AM to 7:30 PM',
            'text' => 'Prefer speaking directly with our admissions coordinator?',
        ],
    ],
];
