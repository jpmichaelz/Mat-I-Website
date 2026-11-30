# Project Context — MAT-I National High School (`Mat-I` Custom WordPress Theme)

## 1. Project Overview

- **Project Name:** MAT-I National High School Official Website & Portal (`Mat-I` Theme v1.0.0)
- **Institution:** MAT-I National High School — Department of Education (DepEd), Division of Misamis Oriental, Region X, Claveria, Misamis Oriental, Philippines (Est. 1980)
- **Classification:** **CMS-Powered Institutional School Website** — a custom-engineered WordPress theme with a **custom admin settings dashboard** and **front-end inline CMS editing layer** (not a CMS built from scratch, and more than a static site).
- **Target Audience:** Students (Grades 7–12 / JHS & SHS), parents/guardians, prospective enrollees, faculty/staff, DepEd stakeholders, and school administrators.

---

## 2. Tech Stack

- **CMS / Platform:** WordPress (custom standalone theme, zero page-builder plugins required)
- **Backend:** PHP (WordPress Settings API, Custom Rewrite Rules, `admin-ajax.php` AJAX endpoints, WP Post & Options APIs, WP Media Library)
- **Frontend:** Semantic HTML5, Modular Vanilla CSS (custom design tokens, responsive layout, glassmorphism/academic styling), Vanilla JavaScript (`assets/js/main.js`, zero framework dependencies)
- **Typography:** Google Fonts (`Inter`, `Poppins`, `Playfair Display`)
- **Database:** WordPress MySQL (`wp_posts`, `wp_postmeta`, `wp_options`, `wp_terms`, `wp_users`)

---

## 3. Core Capabilities

### A. Custom CMS & Content Management Layer
Built on top of WordPress core with role-based permissions (`edit_posts`, `delete_post`, `edit_theme_options`, `manage_options`):

1. **Front-End Inline News CRUD (Create, Read, Update, Delete):**
   - Authorized users can create, edit, and permanently delete official school bulletins directly from the front-end via modal forms (`mat_i_save_news`, `mat_i_delete_news`) without reloading or entering WP Admin.
   - Stored as native WordPress `post` records with categories and custom image meta (`_news_image_url`) plus category fallback images.
2. **Front-End "Fast-Edit" Live Section Editor:**
   - Admins (`edit_theme_options`) get on-page edit buttons (`data-section="..."`) across key sections, opening a unified slide-over/modal (`template-parts/cms-fast-edit-modal.php`) backed by WP Media Uploader and AJAX (`mat_i_save_section`).
3. **WP Admin "Theme Settings" Dashboard:**
   - Dedicated 5-tab settings panel (`includes/admin-settings.php`) using the WordPress Settings API with strict sanitization callbacks:
     - **Global & Contact** (`mat_i_global_settings`) — school name, DepEd division labels, phone, email, office hours, address, map embed, social URLs, footer copy.
     - **Hero Banner** (`mat_i_hero_settings`) — headline, badge, description, banner image, CTAs, institutional stats.
     - **DepEd Core Values** (`mat_i_core_values`) — Maka-Diyos, Makatao, Makakalikasan, Makabansa cards & quick links.
     - **Principal's Spotlight** (`mat_i_principal_settings`) — principal profile, quote, photo, and action links.
     - **Admissions Pathway** (`mat_i_admissions_settings`) — enrollment overview, 4-step guide, BEEF form trigger.
4. **Zero-Config First-Boot Data Seeder:**
   - `includes/sample-data-seeder.php` and `mat_i_maybe_seed_news()` automatically populate default school data and 5 initial bulletins into MySQL on first theme load (and remove WordPress's default "Hello world!" post).
5. **Custom Portal Authentication:**
   - Branded `/login/` and `/portal/` login page (`page-login.php` + `includes/auth.php`) with CSRF nonce verification (`mat_i_login_action`) and safe interception/redirection of default `wp-login.php`.

### B. Dynamic CMS vs. Structured Template Content

| Area | Management Type | Storage / Source |
|------|-----------------|------------------|
| News & Announcements | **Full CRUD** (Front-end AJAX + WP Admin) | `wp_posts` + `wp_postmeta` + Categories |
| Global Contact, Hero, Core Values, Principal, Admissions | **Edit / Update** (Front-end Fast-Edit + WP Admin 5-Tab Settings) | `wp_options` (auto-seeded) |
| Standard Pages & Single Posts | **Full CRUD** (Native WordPress) | `wp_posts` |
| Campus Gallery | **Directory-driven + Filterable UI** | Local gallery assets scanned in `page-gallery.php` with category filters & lightbox |
| Academic Programs, Services (Citizen's Charter), History, Mission & Vision, Organigram, School Seal | **Structured Theme Templates** | Modular PHP page templates & interactive JS modals/timelines |

### C. Public-Facing Website Features
- **Modular Front Page (`front-page.php`):** Hero banner with slider, DepEd Core Values, School Services Hub, Academic Programs (JHS & SHS tracks: STEM, HUMSS, ABM, TVL with interactive Strand Curriculum modal), Principal's Spotlight, and News & Bulletins with live search and category filtering.
- **Dedicated Institutional Pages:**
  - `/admissions/` — 4-step enrollment workflow & BEEF form modal
  - `/services/` — DepEd Citizen's Charter & school service guide
  - `/news/` — Paginated bulletin archive with search, filters, and admin inline CRUD
  - `/gallery/` — Categorized campus photo gallery (`campus`, `academics`, `activities`, `sports`, `events`) with lightbox viewer
  - `/mission-vision/` — DepEd Vision, Mission, Mandate & Core Values
  - `/history/` — Interactive scroll-synced school milestone chronicle (since 1980)
  - `/school-logo/` — Official school seal breakdown & symbolism
  - `/organigram/` — 2026–2027 Faculty & Staff Organizational Chart
  - `/login/` & `/portal/` — Staff/Admin portal login

---

## 4. Architecture & Directory Structure

```text
Mat-I/
├── functions.php                        # Module orchestrator (loads /includes/*)
├── style.css                            # Theme header & CSS design tokens (:root)
├── header.php / footer.php              # Global chrome, nav dropdowns, mobile menu, contact info
├── front-page.php                       # 6-section homepage + modals
├── page-admissions.php                  # Admissions & 4-step enrollment guide
├── page-gallery.php                     # Filterable photo gallery + lightbox
├── page-history.php                     # Interactive milestone timeline
├── page-login.php                       # Branded login portal
├── page-mission-vision.php              # Vision, Mission & DepEd Core Values
├── page-news.php                        # News hub + inline CRUD modal
├── page-organigram.php                  # Organizational chart
├── page-services.php                    # Citizen's Charter & school services
├── school-logo.php                      # Official seal symbolism page
├── single.php / archive.php / page.php / index.php  # Core WordPress fallbacks
├── includes/
│   ├── theme-setup.php                  # Theme supports, nav menus, tab title filters
│   ├── enqueue-scripts.php              # Modular CSS/JS loading, wp_enqueue_media, matIAjax localization
│   ├── url-routing.php                  # Virtual rewrite rules & template_include mapping
│   ├── auth.php                         # Login POST handler + wp-login.php redirect
│   ├── news-ajax.php                    # News seeding + AJAX create/update/delete handlers
│   ├── sample-data-seeder.php           # First-boot wp_options content seeder
│   ├── admin-settings.php               # WP Admin "Theme Settings" 5-tab Settings API UI & sanitizers
│   └── cms-ajax.php                     # Front-end Fast-Edit AJAX save controller
├── template-parts/
│   ├── cms-fast-edit-modal.php          # Unified admin inline section editor modal
│   └── sections/
│       ├── section-hero.php
│       ├── section-core-values.php
│       ├── section-services-hub.php
│       ├── section-programs.php
│       ├── section-principal.php
│       ├── section-news.php
│       └── section-modals.php           # Strand info, BEEF form, and News Admin modals
└── assets/
    ├── css/                             # 18+ modular per-section/per-page stylesheets
    ├── js/main.js                       # UI interactions, sliders, modals, search, timeline, AJAX CMS controllers
    └── images/                          # School logos, gallery assets, visual media
```

---

## 5. Custom URL Routing

Managed in `includes/url-routing.php` via `add_rewrite_rule()` + `mat_i_page` query var + `template_include` filter (works even without manually creating matching WP Pages):

| Route | Template |
|-------|----------|
| `/` | `front-page.php` |
| `/mission-vision/` | `page-mission-vision.php` |
| `/school-logo/` | `school-logo.php` |
| `/history/` | `page-history.php` |
| `/organigram/` | `page-organigram.php` |
| `/admissions/` | `page-admissions.php` |
| `/services/` | `page-services.php` |
| `/gallery/` | `page-gallery.php` |
| `/news/` & `/news/page/{n}/` | `page-news.php` |
| `/login/` & `/portal/` | `page-login.php` |

---

## 6. Security & Data Integrity

- **Direct-Access Guard:** All module files guard against direct execution via `if ( ! defined( 'ABSPATH' ) ) exit;`.
- **CSRF Protection:** WordPress nonces enforced on login (`mat_i_login_action`), news CRUD (`mat_i_news_nonce`), and section fast-edit (`mat_i_cms_nonce`).
- **Role-Based Access Control (RBAC):** Server-side `current_user_can()` checks (`edit_posts`, `delete_post`, `edit_theme_options`, `manage_options`) on every AJAX endpoint and admin view.
- **Input Sanitization:** Dedicated sanitizer functions per settings group (`mat_i_sanitize_*_settings`) using `sanitize_text_field`, `sanitize_textarea_field`, `esc_url_raw`, `absint`, etc.

---

## 7. Portfolio Positioning Summary

- **Recommended Title:** *MAT-I National High School — Custom WordPress CMS & Institutional Web Portal*
- **Role / Category:** Full-Stack WordPress Theme Development · Custom CMS Interface · UI/UX Design
- **One-Liner:** A custom-built, plugin-free WordPress institutional portal for MAT-I National High School featuring a bespoke front-end inline CMS, live AJAX news management, and a 5-tab admin settings dashboard.
