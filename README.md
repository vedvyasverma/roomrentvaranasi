# Room Rent Varanasi — HTML & PHP Rental Portal

A complete, mobile-responsive rental portal for **Varanasi (Kashi)** built with **HTML5, CSS3, Vanilla JavaScript, and PHP 8+**. Covers BHU Lanka, Assi Ghat, Durgakund, Sigra, Mahmoorganj, Ravindrapuri, Cantt, Sarnath, Pandeypur, and Godowlia/Bhelupur.

## Features
- **Home Page (`index.php`)**: Hero search bar, quick Varanasi locality chips, featured verified properties, area stats, 3-step guide, and FAQ accordion.
- **Browse & Filter (`listings.php`)**: Filter by keyword, Varanasi locality, property type (`Single Room`, `PG / Shared Room`, `1 BHK Flat`, `2 BHK Flat`, `3 BHK Flat`, `Studio Room`), tenant preference, furnishing, budget range, amenity, verified-only toggle, sorting, and pagination.
- **Property Detail (`room.php`)**: Multi-photo gallery with click-to-zoom lightbox, rent/deposit breakdown, amenities grid, house rules, direct Call/WhatsApp buttons, and a CSRF-protected Visit Booking form.
- **Varanasi Neighborhood Guide (`areas.php`)**: Area-by-area rent ranges, key landmarks, ideal tenant fit, and live stay counts.
- **Owner Property Submission (`post-property.php`)**: Multi-photo upload (JPG/PNG/WEBP validated with `getimagesize()`) saved to the Admin approval queue.
- **Contact & Custom Requirement (`contact.php`)**: Varanasi support desk info + lead capture form.
- **Admin Dashboard (`admin/login.php`, `admin/index.php`)**: Session-authenticated panel to add/edit/delete listings, toggle Available/Occupied & Verified status, manage customer inquiries, and approve/publish owner submissions with 1 click.
- **Zero-DB Setup**: Uses thread-safe JSON storage (`data/*.json`) with `flock()` — no MySQL setup required.

## 1. Run Locally (PHP 8.x)
```powershell
php -S 127.0.0.1:8000 router.php
```
Then open: `http://127.0.0.1:8000`

## SEO URL Structure
| URL | Page |
|---|---|
| `/` | Home – "room rent varanasi" |
| `/rooms/` | All rooms + filters (filtered URLs are noindex) |
| `/room/{slug}/` | Room detail, e.g. `/room/furnished-single-room-near-bhu-lanka-gate-varanasi/` |
| `/room-for-rent-in-{area}-varanasi/` | 16 area landing pages (Lanka, Durgakund, Sigra, Pandeypur, …) |
| `/room-for-rent-near-bhu-varanasi/`, `/single-room-for-rent-in-varanasi/`, `/room-for-rent-in-varanasi-for-students/`, `/ac-room-for-rent-in-varanasi/`, `/independent-room-for-rent-in-varanasi/`, `/room-on-rent-in-varanasi-for-couples/`, `/varanasi-me-room-rent/` | Intent landing pages |
| `/varanasi-areas/`, `/post-property/`, `/contact/`, `/about-us/` | Info pages |
| `/sitemap.xml`, `/robots.txt` | Auto-generated |

- Landing page content: `includes/seo/localities-a.php`, `localities-b.php`, `intent-pages.php`
- Page templates: `pages/*.php`; front controller: `index.php`; Apache rewrites: `.htaccess`
- **Set `SITE_URL` in `config.php` to your live domain** so canonical tags and sitemap use it.

### Demo Admin Login
- URL: `/admin/login.php`
- Username: `admin`
- Password: `Varanasi@2026`

> **Important:** Before hosting publicly, update `CONTACT_PHONE_DISPLAY`, `WHATSAPP_NUMBER`, `CONTACT_EMAIL`, and `ADMIN_PASSWORD_HASH` in `config.php`. Generate a new password hash with:
> `php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT);"`

## 2. Deploy Live on Shared PHP Hosting (Hostinger / cPanel / InfinityFree)
1. Upload all project files to `public_html/` (or your domain folder).
2. Ensure `data/` and `uploads/` have write permissions (`755` or `775`).
3. Update `config.php` with your real phone/WhatsApp/email and new `ADMIN_PASSWORD_HASH`.
4. Open your domain — `.htaccess` automatically protects `config.php`, `includes/`, `data/`, and disables PHP execution inside `uploads/`.

## 3. Deploy Live via Docker on Render / Railway
This repo includes `Dockerfile` and `render.yaml`:
- **Render**: Create a new **Blueprint** or **Web Service** connected to `vedvyasverma/roomrentvaranasi` (Runtime: **Docker**). Render builds PHP 8.3 + Apache automatically and exposes your live HTTPS URL.
- **Railway**: Create a New Project -> Deploy from GitHub repo `vedvyasverma/roomrentvaranasi` (auto-detects `Dockerfile`).
