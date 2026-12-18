# CADD CITY – Laravel website + admin panel

## First-time setup (XAMPP)

1. `.env` → MySQL (already switched):
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=caddcity
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Create the empty database `caddcity` in phpMyAdmin.
2. Run:
   ```
   composer install
   php artisan migrate --seed
   php artisan storage:link
   ```
3. Open `http://localhost/caddcity/public` (or `php artisan serve`).

## Admin panel

- URL: `/admin`
- Login: `admin@caddcity.com` / `Admin@123` → change it in **My Profile** right away.

| Menu | What it controls |
|---|---|
| Page Content | Every text, image, list and button on Home, About, Courses, Category, Course detail, Contact, Enquiry. Each section has a "Show on website" switch. Repeaters (stats, steps, tools, etc.) can be added, removed and re-ordered. |
| Course Categories | The 6 streams: Courses page cards, navbar dropdown, Home slider, banner, SEO. |
| Courses | All 25 courses: title, duration, image, overview, syllabus modules, key topics, outcomes, sidebar info, fee, SEO. Duplicate button for quick copies. |
| Enquiries | Every Contact / Enquiry form submission is saved here. Status, notes, call/WhatsApp buttons, filters, CSV export. |
| SEO | Meta title/description/keywords, OG share image, canonical, robots and JSON-LD for static pages. Category and course SEO is inside each item. |
| Settings | Logo, favicon, phones, address, map, WhatsApp number, form behaviour, footer, social links. |

## URLs

- `/`, `/about-us`, `/courses`, `/courses/{category}`, `/courses/{category}/{course}`, `/contact-us`, `/enquiry`
- `/sitemap.xml` (automatic, submit in Google Search Console)
- Old links (`index.html`, `about.html`, `category-courses.html?cat=aec`, `course-details.html?course=staad-pro`, …) redirect 301 to the new pages.

## Notes

- Seeders only add missing rows, so `php artisan db:seed` again will not overwrite your admin edits.
- Uploaded images go to `storage/app/public/...` (needs `php artisan storage:link`, also on the live server).
- To email new enquiries, fill Settings → WhatsApp & Enquiries → "Email new enquiries to" and set MAIL_* in `.env`.
- If an edit does not show, use the broom (Clear cache) button in the admin top bar.
- Content lives in the database; the field list for each page is in `config/cms.php`.
