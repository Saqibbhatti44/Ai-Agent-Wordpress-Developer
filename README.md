# DG Starter — WordPress Theme Boilerplate

Digital Gravity starter theme. Every new WordPress project begins here.

---

## Quickstart: New Project Checklist

### 1. Duplicate & Rename
- [ ] Copy this folder to `D:\wampp\www\{project-name}\wp-content\themes\{theme-slug}`
- [ ] Rename the theme folder to the project slug (e.g. `fibrex`, `armstrongdev`)

### 2. Find & Replace the Prefix
Run a global find-replace across all `.php` files:

| Find | Replace with |
|------|-------------|
| `dg-starter` | `{theme-slug}` (for text domain & CSS) |
| `DGS_` | `{PREFIX}_` (for PHP constants) |
| `dgs_` | `{prefix}_` (for PHP functions) |
| `DGS` | `{PREFIX}` (for JS global object) |
| `dgs-` | `{prefix}-` (for ACF slugs & CSS classes) |

> Example prefix for "Armstrong": `armstrong_` / `ARMSTRONG_` / `armstrong-`

### 3. Update style.css
Edit the theme header in `style.css`:
```css
Theme Name: Your Project Name
Version:    1.0.0
Text Domain: your-theme-slug
```

### 4. Drop In Assets
- [ ] Add brand fonts to `assets/fonts/`
- [ ] Add logo SVGs to `assets/svg/` (logo.svg, header-logo.svg)
- [ ] Add favicon to theme root
- [ ] Set up CSS variables for brand colors in your CSS source

### 5. CSS / JS Build Setup
The theme expects compiled files at:
```
assets/css/home.min.css        ← homepage styles
assets/css/home-rtl.min.css    ← homepage RTL (Arabic)
assets/css/custom.min.css      ← inner page styles
assets/css/custom-rtl.min.css  ← inner page RTL
assets/js/home.min.js          ← homepage JS bundle
assets/js/custom.min.js        ← inner page JS bundle
```
Set up your own build tool (Webpack / Vite / Gulp) and point outputs here.

### 6. WordPress Setup
- [ ] Install WordPress into `{project-name}/` (or copy from existing WP install)
- [ ] Install required plugins: **ACF Pro**, **WPML** (if multilingual), **Contact Form 7**
- [ ] Activate the theme in WP Admin → Appearance → Themes
- [ ] Go to **Settings → Permalinks** and click Save (flushes rewrite rules)

### 7. Register Custom Post Types
Open `inc/cpt.php` and add the project's CPTs.
After adding: Settings → Permalinks → Save again.

### 8. Add ACF Options Pages
Open `inc/options.php` to add project-specific option sub-pages (e.g. Home Hero, Divisions).

### 9. Build Home Sections
For each homepage section in the design:
1. Create `includes/home-sections/section-{name}.php`
2. Add `get_template_part( 'includes/home-sections/section-{name}' )` in `front-page.php`
3. Define the ACF fields for that section in `inc/acf-fields.php`

### 10. Add Page Templates
For each new page type in the design:
1. Duplicate one of the `template-*.php` files
2. Update the `Template Name:` comment at the top
3. Update the `<main>` class
4. Add the inner-hero call and section includes

---

## Folder Structure

```
dg-starter/
├── style.css                   ← Theme declaration
├── functions.php               ← Core setup, helpers, includes loader
├── header.php                  ← <html>, <head>, site header, loader
├── footer.php                  ← Site footer, wp_footer()
├── front-page.php              ← Homepage
├── index.php                   ← Blog/fallback
├── single.php                  ← Single post
├── archive.php                 ← Archive listing
├── 404.php                     ← 404 error page
├── template-about.php          ← About page template
├── template-contact.php        ← Contact page template
├── template-news.php           ← News listing template
├── template-services.php       ← Services page template
├── template-terms.php          ← Terms & Conditions template
├── template-privacy.php        ← Privacy Policy template
│
├── inc/
│   ├── i18n.php                ← WPML + gettext helpers (DGS_TEXTDOMAIN)
│   ├── enqueue.php             ← Split CSS/JS strategy (home vs inner, RTL)
│   ├── nav-walker.php          ← Custom Walker_Nav_Menu with submenu + View All
│   ├── admin.php               ← Admin UI, login branding, SVG safe upload
│   ├── acf-fields.php          ← ACF field groups (add project fields here)
│   ├── cf7-validation.php      ← CF7 server-side validation (name/phone/email)
│   ├── options.php             ← ACF Options pages (Header, Footer, 404 + project pages)
│   ├── cpt.php                 ← Custom Post Types (empty shell, fill per project)
│   └── ajax.php                ← AJAX handlers (empty shell, fill per project)
│
├── includes/
│   ├── loader.php              ← Page loader + landscape warning
│   ├── inner-hero.php          ← Reusable inner page hero (ACF fields or $args)
│   └── home-sections/          ← One file per homepage section (create as needed)
│
├── assets/
│   ├── css/                    ← Compiled CSS (home.min, custom.min + RTL variants)
│   ├── js/                     ← Compiled JS (home.min, custom.min)
│   ├── fonts/                  ← Project fonts (woff2 preferred)
│   ├── images/                 ← Static images (logos, UI assets)
│   └── svg/
│       └── global/             ← Shared SVG icons
│
└── languages/                  ← .mo/.po translation files (WPML / gettext)
```

---

## Key Conventions

- **Prefix everything**: constants, functions, ACF slugs, CSS classes all share the same project prefix.
- **ACF only**: no Gutenberg. All content managed via ACF fields and options pages.
- **Split CSS**: homepage and inner pages have separate CSS bundles for performance.
- **RTL ready**: every CSS bundle has an `-rtl` variant loaded automatically via `is_rtl()`.
- **inner-hero**: every inner page uses `get_template_part('includes/inner-hero')` for its hero banner.
- **Home sections**: each homepage section is its own file in `includes/home-sections/`.
- **AJAX nonce**: always use `check_ajax_referer('dgs_nonce', 'nonce')` in handlers. JS has `DGS.nonce`.



How to start every new project:

Copy dg-starter → rename folder to project slug
Find-replace dgs_ / DGS_ / dg-starter with your project prefix
Drop in assets (logo, fonts)
Fill inc/cpt.php and inc/options.php
Build sections in includes/home-sections/ one by one
The README.md has the full step-by-step checklist for reference.