<?php

/*
|--------------------------------------------------------------------------
| CADD CITY - Content schema
|--------------------------------------------------------------------------
| Admin > Page Content builds its forms from this file. Each page has
| sections, each section has fields. Field types:
|   text, textarea, html (raw HTML allowed), image, icon (Font Awesome class),
|   url, lines (textarea, one item per line), select (with 'options'),
|   repeater (list of rows, each row uses 'fields').
| Values are stored in the page_sections table (JSON per section) and read in
| Blade with cms('page', 'section.field').
*/

$iconHelp = 'Font Awesome 6 class, e.g. fa-solid fa-cube (see fontawesome.com/icons)';

return [

    'pages' => [

        /* ------------------------------------------------------------ HOME */
        'home' => [
            'label' => 'Home Page',
            'icon' => 'fa-solid fa-house',
            'url' => 'home',
            'sections' => [
                'hero' => ['label' => 'Hero Banner', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge text'],
                    'title' => ['type' => 'text', 'label' => 'Heading'],
                    'subtitle' => ['type' => 'textarea', 'label' => 'Sub heading'],
                    'image' => ['type' => 'image', 'label' => 'Background image'],
                    'btn1_text' => ['type' => 'text', 'label' => 'Button 1 text', 'col' => 6],
                    'btn1_link' => ['type' => 'url', 'label' => 'Button 1 link', 'col' => 6],
                    'btn2_text' => ['type' => 'text', 'label' => 'Button 2 text', 'col' => 6],
                    'btn2_link' => ['type' => 'url', 'label' => 'Button 2 link', 'col' => 6],
                ]],
                'about' => ['label' => 'About Section', 'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Heading'],
                    'text' => ['type' => 'textarea', 'label' => 'Paragraph', 'rows' => 5],
                    'image' => ['type' => 'image', 'label' => 'Image'],
                    'btn1_text' => ['type' => 'text', 'label' => 'Button 1 text', 'col' => 6],
                    'btn1_link' => ['type' => 'url', 'label' => 'Button 1 link', 'col' => 6],
                    'btn2_text' => ['type' => 'text', 'label' => 'Button 2 text', 'col' => 6],
                    'btn2_link' => ['type' => 'url', 'label' => 'Button 2 link', 'col' => 6],
                ]],
                'streams' => ['label' => 'Training Streams (cards come from Course Categories marked "Show on Home")', 'fields' => [
                    'label' => ['type' => 'text', 'label' => 'Small label', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'link_text' => ['type' => 'text', 'label' => 'Card link text', 'col' => 6],
                ]],
                'stats' => ['label' => 'Counter Strip', 'fields' => [
                    'items' => ['type' => 'repeater', 'label' => 'Counters', 'fields' => [
                        'value' => ['type' => 'text', 'label' => 'Value (e.g. 26+)', 'col' => 4],
                        'label' => ['type' => 'text', 'label' => 'Label', 'col' => 8],
                    ]],
                ]],
                'steps' => ['label' => 'Learning Path Steps', 'fields' => [
                    'label' => ['type' => 'text', 'label' => 'Small label', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'items' => ['type' => 'repeater', 'label' => 'Steps', 'fields' => [
                        'number' => ['type' => 'text', 'label' => 'Number', 'col' => 2],
                        'title' => ['type' => 'text', 'label' => 'Title', 'col' => 4],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'col' => 6, 'rows' => 2],
                    ]],
                ]],
                'tools' => ['label' => 'Tools & Technologies', 'fields' => [
                    'label' => ['type' => 'text', 'label' => 'Small label', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'items' => ['type' => 'repeater', 'label' => 'Tools', 'fields' => [
                        'icon' => ['type' => 'icon', 'label' => 'Icon', 'col' => 6, 'help' => $iconHelp],
                        'name' => ['type' => 'text', 'label' => 'Name', 'col' => 6],
                    ]],
                ]],
                'who_join' => ['label' => 'Who Can Join', 'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 8],
                    'icon' => ['type' => 'icon', 'label' => 'Heading icon', 'col' => 4],
                    'items' => ['type' => 'repeater', 'label' => 'Points', 'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Title', 'col' => 5],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'col' => 7, 'rows' => 2],
                    ]],
                ]],
                'advantages' => ['label' => 'Student Advantages', 'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 8],
                    'icon' => ['type' => 'icon', 'label' => 'Heading icon', 'col' => 4],
                    'items' => ['type' => 'repeater', 'label' => 'Advantages', 'fields' => [
                        'icon' => ['type' => 'icon', 'label' => 'Icon', 'col' => 4],
                        'title' => ['type' => 'text', 'label' => 'Title', 'col' => 8],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
                    ]],
                ]],
            ],
        ],

        /* ----------------------------------------------------------- ABOUT */
        'about' => [
            'label' => 'About Us',
            'icon' => 'fa-solid fa-circle-info',
            'url' => 'about',
            'sections' => [
                'hero' => ['label' => 'Header Banner', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge text', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'line1' => ['type' => 'text', 'label' => 'Line 1', 'col' => 6],
                    'line2' => ['type' => 'text', 'label' => 'Line 2', 'col' => 6],
                    'image' => ['type' => 'image', 'label' => 'Background image'],
                ]],
                'intro' => ['label' => 'Introduction', 'fields' => [
                    'image' => ['type' => 'image', 'label' => 'Main image'],
                    'image_caption' => ['type' => 'text', 'label' => 'Image caption'],
                    'float_title' => ['type' => 'text', 'label' => 'Floating badge title', 'col' => 6],
                    'float_subtitle' => ['type' => 'text', 'label' => 'Floating badge subtitle', 'col' => 6],
                    'pill' => ['type' => 'text', 'label' => 'Pill label'],
                    'heading' => ['type' => 'textarea', 'label' => 'Heading (new line = line break)', 'rows' => 2],
                    'text' => ['type' => 'html', 'label' => 'Paragraph (HTML allowed, e.g. <strong>)', 'rows' => 4],
                    'features' => ['type' => 'repeater', 'label' => 'Feature boxes', 'fields' => [
                        'icon' => ['type' => 'icon', 'label' => 'Icon', 'col' => 4],
                        'title' => ['type' => 'text', 'label' => 'Title', 'col' => 8],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
                    ]],
                    'quote' => ['type' => 'textarea', 'label' => 'Quote', 'rows' => 2],
                ]],
                'vision_mission' => ['label' => 'Vision & Mission', 'fields' => [
                    'image1' => ['type' => 'image', 'label' => 'Large image', 'col' => 6],
                    'image2' => ['type' => 'image', 'label' => 'Small overlay image', 'col' => 6],
                    'vision_title' => ['type' => 'text', 'label' => 'Vision title'],
                    'vision_text' => ['type' => 'textarea', 'label' => 'Vision text', 'rows' => 3],
                    'mission_title' => ['type' => 'text', 'label' => 'Mission title'],
                    'mission_intro' => ['type' => 'text', 'label' => 'Mission intro line'],
                    'mission_points' => ['type' => 'lines', 'label' => 'Mission points (one per line)', 'rows' => 5],
                ]],
                'modes' => ['label' => 'Learning Modes (Classroom & Online)', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge', 'col' => 4],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 8],
                    'subtitle' => ['type' => 'text', 'label' => 'Sub heading'],
                    'items' => ['type' => 'repeater', 'label' => 'Mode cards', 'fields' => [
                        'icon' => ['type' => 'icon', 'label' => 'Icon', 'col' => 4],
                        'badge' => ['type' => 'text', 'label' => 'Badge', 'col' => 4],
                        'badge_color' => ['type' => 'select', 'label' => 'Badge colour', 'col' => 4, 'options' => ['success' => 'Green', 'primary' => 'Blue', 'warning' => 'Yellow', 'danger' => 'Red']],
                        'title' => ['type' => 'text', 'label' => 'Title'],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
                        'points' => ['type' => 'lines', 'label' => 'Bullet points (one per line)', 'rows' => 3],
                        'footer_icon' => ['type' => 'icon', 'label' => 'Footer icon', 'col' => 4],
                        'footer_text' => ['type' => 'text', 'label' => 'Footer note', 'col' => 8],
                    ]],
                ]],
                'why' => ['label' => 'Why Choose Us', 'fields' => [
                    'label' => ['type' => 'text', 'label' => 'Small label', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'cards' => ['type' => 'repeater', 'label' => 'Image cards', 'fields' => [
                        'image' => ['type' => 'image', 'label' => 'Image'],
                        'title' => ['type' => 'text', 'label' => 'Title'],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
                    ]],
                    'features' => ['type' => 'repeater', 'label' => 'Icon boxes', 'fields' => [
                        'icon' => ['type' => 'icon', 'label' => 'Icon', 'col' => 4],
                        'title' => ['type' => 'text', 'label' => 'Title', 'col' => 8],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
                    ]],
                ]],
            ],
        ],

        /* --------------------------------------------------------- COURSES */
        'courses' => [
            'label' => 'Courses Page',
            'icon' => 'fa-solid fa-layer-group',
            'url' => 'courses.index',
            'sections' => [
                'hero' => ['label' => 'Header Banner (category cards come from Course Categories)', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge text', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'subtitle' => ['type' => 'text', 'label' => 'Sub heading'],
                    'image' => ['type' => 'image', 'label' => 'Background image'],
                ]],
            ],
        ],

        /* -------------------------------------------------- CATEGORY PAGE */
        'category' => [
            'label' => 'Category Page (shared)',
            'icon' => 'fa-solid fa-folder-open',
            'url' => null,
            'sections' => [
                'hero' => ['label' => 'Header & Card Labels (used by every category page)', 'fields' => [
                    'image' => ['type' => 'image', 'label' => 'Default background image (a category can override it)'],
                    'back_text' => ['type' => 'text', 'label' => 'Back button text', 'col' => 6],
                    'default_subtitle' => ['type' => 'text', 'label' => 'Default sub heading', 'col' => 6],
                    'module_label' => ['type' => 'text', 'label' => 'Card badge prefix (e.g. Module)', 'col' => 4],
                    'details_text' => ['type' => 'text', 'label' => 'Card corner link text', 'col' => 4],
                    'topics_label' => ['type' => 'text', 'label' => 'Topics label', 'col' => 4],
                    'button_text' => ['type' => 'text', 'label' => 'Card button text'],
                    'empty_text' => ['type' => 'text', 'label' => 'Text when a category has no courses'],
                ]],
            ],
        ],

        /* ---------------------------------------------------- COURSE PAGE */
        'course' => [
            'label' => 'Course Detail Page (shared)',
            'icon' => 'fa-solid fa-book-open',
            'url' => null,
            'sections' => [
                'hero' => ['label' => 'Header', 'fields' => [
                    'image' => ['type' => 'image', 'label' => 'Default background image (a course can override it)'],
                    'back_text' => ['type' => 'text', 'label' => 'Back button text'],
                ]],
                'labels' => ['label' => 'Section Headings & Buttons', 'fields' => [
                    'overview_title' => ['type' => 'text', 'label' => 'Overview heading', 'col' => 6],
                    'syllabus_title' => ['type' => 'text', 'label' => 'Syllabus heading', 'col' => 6],
                    'outcomes_title' => ['type' => 'text', 'label' => 'Outcomes heading', 'col' => 6],
                    'sidebar_title' => ['type' => 'text', 'label' => 'Sidebar fallback title', 'col' => 6],
                    'whatsapp_button' => ['type' => 'text', 'label' => 'WhatsApp button text', 'col' => 6],
                    'enquiry_button' => ['type' => 'text', 'label' => 'Enquiry button text', 'col' => 6],
                    'whatsapp_message' => ['type' => 'textarea', 'label' => 'WhatsApp message ({course} and {duration} are replaced)', 'rows' => 2],
                ]],
                'defaults' => ['label' => 'Sidebar Defaults (used when a course leaves the field empty)', 'fields' => [
                    'training_mode' => ['type' => 'text', 'label' => 'Training mode', 'col' => 6],
                    'certification' => ['type' => 'text', 'label' => 'Certification', 'col' => 6],
                    'batch_slots' => ['type' => 'text', 'label' => 'Batch slots', 'col' => 6],
                    'location' => ['type' => 'text', 'label' => 'Location', 'col' => 6],
                ]],
            ],
        ],

        /* --------------------------------------------------------- CONTACT */
        'contact' => [
            'label' => 'Contact Us',
            'icon' => 'fa-solid fa-headset',
            'url' => 'contact',
            'sections' => [
                'hero' => ['label' => 'Header Banner', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge text', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'subtitle' => ['type' => 'text', 'label' => 'Sub heading'],
                ]],
                'cards' => ['label' => 'Contact Cards (address and phones come from Settings)', 'fields' => [
                    'campus_title' => ['type' => 'text', 'label' => 'Address card title', 'col' => 4],
                    'phone_title' => ['type' => 'text', 'label' => 'Phone card title', 'col' => 4],
                    'whatsapp_title' => ['type' => 'text', 'label' => 'WhatsApp card title', 'col' => 4],
                    'whatsapp_hours' => ['type' => 'text', 'label' => 'WhatsApp hours text', 'col' => 6],
                    'whatsapp_button' => ['type' => 'text', 'label' => 'WhatsApp button text', 'col' => 6],
                    'whatsapp_message' => ['type' => 'text', 'label' => 'WhatsApp prefilled message'],
                ]],
                'form' => ['label' => 'Message Form', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge', 'col' => 4],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 8],
                    'subtitle' => ['type' => 'text', 'label' => 'Sub heading'],
                    'button_text' => ['type' => 'text', 'label' => 'Submit button text'],
                ]],
                'info' => ['label' => 'Info Boxes', 'fields' => [
                    'items' => ['type' => 'repeater', 'label' => 'Boxes', 'fields' => [
                        'icon' => ['type' => 'icon', 'label' => 'Icon', 'col' => 4],
                        'title' => ['type' => 'text', 'label' => 'Title', 'col' => 8],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
                    ]],
                ]],
                'assist' => ['label' => 'Call-to-Action Box', 'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Title', 'col' => 6],
                    'button_text' => ['type' => 'text', 'label' => 'Button text (phone from Settings)', 'col' => 6],
                    'text' => ['type' => 'text', 'label' => 'Text'],
                ]],
            ],
        ],

        /* --------------------------------------------------------- ENQUIRY */
        'enquiry' => [
            'label' => 'Enquiry Page',
            'icon' => 'fa-solid fa-graduation-cap',
            'url' => 'enquiry',
            'sections' => [
                'hero' => ['label' => 'Header Banner', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge text', 'col' => 6],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 6],
                    'subtitle' => ['type' => 'text', 'label' => 'Sub heading'],
                    'image' => ['type' => 'image', 'label' => 'Background image'],
                ]],
                'form' => ['label' => 'Enquiry Form (streams & programs come from Courses)', 'fields' => [
                    'badge' => ['type' => 'text', 'label' => 'Badge', 'col' => 4],
                    'title' => ['type' => 'text', 'label' => 'Heading', 'col' => 8],
                    'subtitle' => ['type' => 'text', 'label' => 'Sub heading'],
                    'button_text' => ['type' => 'text', 'label' => 'Submit button text', 'col' => 6],
                    'note' => ['type' => 'text', 'label' => 'Privacy note under button', 'col' => 6],
                    'qualifications' => ['type' => 'lines', 'label' => 'Qualification options (one per line)', 'rows' => 7, 'col' => 6],
                    'batches' => ['type' => 'lines', 'label' => 'Batch timing options (one per line)', 'rows' => 7, 'col' => 6],
                ]],
                'info' => ['label' => 'Side Info Cards', 'fields' => [
                    'items' => ['type' => 'repeater', 'label' => 'Cards', 'fields' => [
                        'icon' => ['type' => 'icon', 'label' => 'Icon', 'col' => 4],
                        'title' => ['type' => 'text', 'label' => 'Title', 'col' => 4],
                        'subtitle' => ['type' => 'text', 'label' => 'Small text', 'col' => 4],
                        'text' => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
                    ]],
                ]],
                'popup' => ['label' => 'Thank-you Popup (shown after Enquiry & Contact forms are submitted)', 'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Heading ({name} = student first name)', 'col' => 6],
                    'steps_title' => ['type' => 'text', 'label' => 'Steps heading', 'col' => 6],
                    'steps' => ['type' => 'lines', 'label' => 'What happens next (one per line, {phone} = student phone)', 'rows' => 3],
                    'primary_button' => ['type' => 'text', 'label' => 'Close button text', 'col' => 4],
                    'secondary_button' => ['type' => 'text', 'label' => 'Second button text', 'col' => 4],
                    'secondary_link' => ['type' => 'url', 'label' => 'Second button link', 'col' => 4],
                    'help_text' => ['type' => 'text', 'label' => 'Help line text (mobile number from Settings is added)'],
                ]],
                'helpline' => ['label' => 'Helpline Card (phones from Settings)', 'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Title', 'col' => 6],
                    'subtitle' => ['type' => 'text', 'label' => 'Small text', 'col' => 6],
                    'text' => ['type' => 'text', 'label' => 'Text'],
                ]],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Site settings (Admin > Settings)
    |--------------------------------------------------------------------------
    */
    'settings' => [
        'general' => ['label' => 'General', 'icon' => 'fa-solid fa-sliders', 'fields' => [
            'site_name' => ['type' => 'text', 'label' => 'Site name', 'col' => 6],
            'tagline' => ['type' => 'text', 'label' => 'Tagline', 'col' => 6],
            'logo' => ['type' => 'image', 'label' => 'Logo', 'col' => 6],
            'favicon' => ['type' => 'image', 'label' => 'Favicon', 'col' => 6],
            'show_topbar' => ['type' => 'select', 'label' => 'Show top contact bar', 'col' => 6, 'options' => ['1' => 'Yes', '0' => 'No']],
            'enquiry_button_text' => ['type' => 'text', 'label' => 'Navbar enquiry button text', 'col' => 6],
        ]],
        'contact' => ['label' => 'Contact Details', 'icon' => 'fa-solid fa-address-book', 'fields' => [
            'address_short' => ['type' => 'text', 'label' => 'Short address (top bar)'],
            'address_full' => ['type' => 'textarea', 'label' => 'Full address (footer & contact page)', 'rows' => 2],
            'phone_mobile' => ['type' => 'text', 'label' => 'Mobile number', 'col' => 4],
            'phone_landline' => ['type' => 'text', 'label' => 'Landline number', 'col' => 4],
            'email' => ['type' => 'text', 'label' => 'Email', 'col' => 4],
            'working_hours' => ['type' => 'text', 'label' => 'Working hours', 'col' => 6],
            'campus_name' => ['type' => 'text', 'label' => 'Footer address heading', 'col' => 6],
            'map_embed_url' => ['type' => 'textarea', 'label' => 'Google Map embed URL (src of the iframe)', 'rows' => 2],
        ]],
        'whatsapp' => ['label' => 'WhatsApp & Enquiries', 'icon' => 'fa-brands fa-whatsapp', 'fields' => [
            'whatsapp_number' => ['type' => 'text', 'label' => 'WhatsApp number with country code (e.g. 919655005188)', 'col' => 6],
            'whatsapp_float_message' => ['type' => 'text', 'label' => 'Floating button message', 'col' => 6],
            'enquiry_success_message' => ['type' => 'text', 'label' => 'Thank-you message', 'col' => 6],
            'enquiry_notify_email' => ['type' => 'text', 'label' => 'Email new enquiries to (optional, needs mail settings in .env)'],
        ]],
        'footer' => ['label' => 'Footer & Social', 'icon' => 'fa-solid fa-shoe-prints', 'fields' => [
            'footer_about' => ['type' => 'textarea', 'label' => 'Footer about text', 'rows' => 3],
            'copyright' => ['type' => 'text', 'label' => 'Copyright text', 'col' => 6],
            'footer_location' => ['type' => 'text', 'label' => 'Bottom-right text', 'col' => 6],
            'facebook_url' => ['type' => 'url', 'label' => 'Facebook URL', 'col' => 6],
            'instagram_url' => ['type' => 'url', 'label' => 'Instagram URL', 'col' => 6],
            'linkedin_url' => ['type' => 'url', 'label' => 'LinkedIn URL', 'col' => 6],
            'youtube_url' => ['type' => 'url', 'label' => 'YouTube URL', 'col' => 6],
        ]],
    ],

    // Static pages that get their own row in Admin > SEO
    'seo_pages' => [
        'home' => 'Home',
        'about' => 'About Us',
        'courses' => 'Courses',
        'contact' => 'Contact Us',
        'enquiry' => 'Enquiry',
    ],
];
