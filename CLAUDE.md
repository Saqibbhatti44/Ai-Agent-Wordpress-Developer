# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What This Is

DG Starter is a WordPress theme boilerplate used by Digital Gravity as the starting point for every new client project. It is never deployed directly — it gets copied, renamed, and built upon.

## Starting a New Project

```
# From D:\wampp\www, copy and rename (excluding boilerplate-only files):
$exclude = @('.git','.gitignore','DG-AGENT-SOP.txt','README.md')
Copy-Item -Recurse dg-starter "projectname\wp-content\themes\projectname" -Exclude $exclude
```

Then run a global find-replace across all `.php` files:

| Find | Replace |
|------|---------|
| `dg-starter` | `{theme-slug}` |
| `DGS_` | `{PREFIX}_` |
| `dgs_` | `{prefix}_` |
| `DGS` | `{PREFIX}` |
| `dgs-` | `{prefix}-` |

Also update the theme header in `style.css` (Theme Name, Text Domain, Version).

## Build / Assets

There is no build tool included. The theme expects pre-compiled files placed at:

```
assets/css/home.min.css          # homepage styles
assets/css/home-rtl.min.css      # homepage RTL (Arabic, etc.)
assets/css/custom.min.css        # inner page styles
assets/css/custom-rtl.min.css    # inner page RTL
assets/js/home.min.js            # homepage JS bundle
assets/js/custom.min.js          # inner page JS bundle
```

Set up Webpack, Vite, or Gulp per-project and output to these paths. RTL variants are enqueued automatically via `is_rtl()` in `inc/enqueue.php`.

## Architecture

`functions.php` is the entry point — it defines constants (`DGS_VERSION`, `DGS_DIR`, `DGS_URI`, `DGS_ASSETS_URI`) and includes all files under `inc/`.

**`inc/` — core includes (all loaded for every request):**
- `enqueue.php` — splits CSS/JS by page type (homepage vs inner pages) and handles RTL
- `options.php` — registers ACF Options Pages (Header, Footer, 404); add project-specific sub-pages here
- `acf-fields.php` — all project ACF field group definitions live here
- `cpt.php` — register Custom Post Types here (empty shell in boilerplate)
- `ajax.php` — register AJAX handlers here (empty shell in boilerplate)
- `i18n.php` — WPML/gettext helpers; defines `DGS_TEXTDOMAIN`
- `nav-walker.php` — custom `Walker_Nav_Menu` with submenu and "View All" link support
- `cf7-validation.php` — Contact Form 7 server-side validation
- `admin.php` — admin UI tweaks, login branding, SVG upload support

**`includes/` — reusable template parts:**
- `inner-hero.php` — shared hero banner for all inner pages; accepts `$args` or reads from ACF
- `loader.php` — page loader overlay + landscape warning
- `home-sections/` — one file per homepage section; included in `front-page.php`

**Page templates:**
- `front-page.php` — homepage shell; pull in sections via `get_template_part('includes/home-sections/section-{name}')`
- `template-*.php` — page templates; each calls `inner-hero` and includes its sections
- Duplicate any `template-*.php` to create new page types; update the `Template Name:` comment at top

## Key Conventions

- **ACF only** — no Gutenberg. All editable content comes from ACF fields or ACF Options Pages.
- **Block editor disabled globally** — the classic editor is disabled on all pages and CPTs via `inc/admin.php`. The only exception is `template-privacy.php` and `template-terms.php` which use the WordPress classic editor for plain content. Never add Gutenberg blocks to any other template.
- **Default Posts CPT hidden** — WordPress default Posts are hidden from the admin menu and dashboard via `inc/admin.php`. All news/blog content uses project-specific custom CPTs instead.
- **Prefix everything** — constants, functions, ACF field slugs, and CSS classes all share the same project prefix (e.g., `armstrong_`, `ARMSTRONG_`, `armstrong-`).
- **Split CSS bundles** — homepage and inner pages have separate stylesheets. `inc/enqueue.php` handles this via `is_front_page()`.
- **AJAX nonce** — use `check_ajax_referer('dgs_nonce', 'nonce')` in handlers. The JS global `DGS.nonce` is available client-side.
- **inner-hero reuse** — every inner page template calls `get_template_part('includes/inner-hero')`. Pass `$args` to override ACF defaults.
- **Helpers defined in `functions.php`:**
  - `dgs_get_option($key, $fallback)` — fetch ACF options with fallback
  - `dgs_get_template_page_url($template)` — permalink of first page using a given template
  - `dgs_get_current_language()` — WPML language or WordPress locale
  - `dgs_translate_object_id($id, $type)` — translate post/term ID to current WPML language

## Section Show / Hide — Critical Convention

Every section on every page (homepage and inner pages) must have a show/hide toggle field.
This is always the FIRST field in every ACF field group section.

### ACF field definition
```php
[
    'key'          => 'field_{prefix}_{section}_show',
    'label'        => 'Section Show / Hide',
    'name'         => '{section}_show',
    'type'         => 'true_false',
    'ui'           => 1,
    'default_value'=> 1,
],
```

### Template usage
Always wrap every section in an if check:
```php
<?php if( get_field('{section}_show') ) : ?>
    <?php get_template_part('includes/home-sections/section-{name}'); ?>
<?php endif; ?>
```

For inner page templates:
```php
<?php if( get_field('{section}_show') ) : ?>
    <section class="{prefix}-section">
        <!-- section content -->
    </section>
<?php endif; ?>
```

### Rules
- Every section gets this field — no exceptions
- Always the FIRST field after the tab — before any content fields
- Default value is always 1 (visible by default)
- Applies to homepage sections, inner page sections, and CPT single templates
- Never hardcode a section without this toggle
- Never place this field without a tab before it — see ACF Tabs convention above

## Button / CTA / Link Fields — Critical Rule

NEVER create separate label and URL fields for buttons or CTAs.
ALWAYS use ACF field type `link` — it handles both text and URL in one field.

### Wrong — never do this
```php
[ 'key' => 'field_{prefix}_hero_btn_label', 'label' => 'Hero CTA Label', 'name' => 'hero_btn_label', 'type' => 'text' ],
[ 'key' => 'field_{prefix}_hero_btn_url',   'label' => 'Hero CTA URL',   'name' => 'hero_btn_url',   'type' => 'url' ],
```

### Correct — always do this
```php
[ 'key' => 'field_{prefix}_hero_btn', 'label' => 'Hero Button', 'name' => 'hero_btn', 'type' => 'link', 'return_format' => 'array' ],
```

### Template usage
```php
<?php $btn = get_field('hero_btn'); ?>
<?php if( $btn ) : ?>
    <a href="<?php echo esc_url($btn['url']); ?>" target="<?php echo esc_attr($btn['target']); ?>">
        <?php echo esc_html($btn['title']); ?>
    </a>
<?php endif; ?>
```

### Rule
This applies everywhere — hero buttons, about CTAs, section links, footer links, banner buttons.
Any field that has a label + URL = use type `link`. No exceptions.

## ACF Tabs — Critical Convention

This is the standard pattern for every project without exception.
Every HTML section = one ACF tab on the backend.
Every tab contains the ACF fields for that section.
This applies to homepage, inner pages, and CPT field groups.
Never dump all fields flat in one long list — always use tabs.

ONE SECTION IN HTML = ONE TAB IN ACF. No exceptions.

### Correct structure — with tabs

```php
acf_add_local_field_group( [
    'key'      => 'group_{prefix}_home',
    'title'    => 'Homepage',
    'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
    'fields'   => [

        // ── TAB: Hero ────────────────────────────────────────────
        [ 'key' => 'field_{prefix}_tab_hero', 'label' => 'Hero Section', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
        [ 'key' => 'field_{prefix}_hero_show',    'label' => 'Section Show / Hide', 'name' => 'hero_show',    'type' => 'true_false', 'ui' => 1, 'default_value' => 1 ],
        [ 'key' => 'field_{prefix}_hero_heading', 'label' => 'Hero Heading',        'name' => 'hero_heading', 'type' => 'text' ],
        // ... more hero fields

        // ── TAB: About ───────────────────────────────────────────
        [ 'key' => 'field_{prefix}_tab_about', 'label' => 'About Section', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
        [ 'key' => 'field_{prefix}_about_show',    'label' => 'Section Show / Hide', 'name' => 'about_show',    'type' => 'true_false', 'ui' => 1, 'default_value' => 1 ],
        [ 'key' => 'field_{prefix}_about_heading', 'label' => 'About Heading',       'name' => 'about_heading', 'type' => 'text' ],
        // ... more about fields

        // ── TAB: News ────────────────────────────────────────────
        [ 'key' => 'field_{prefix}_tab_news', 'label' => 'Latest News', 'name' => '', 'type' => 'tab', 'placement' => 'top' ],
        // ... news fields
    ],
] );
```

### Tab field rules
- Tab `name` is always empty string `''`
- Tab `placement` is always `'top'`
- Tab key format: `field_{prefix}_tab_{section_name}`
- Tab label matches the section name shown in WordPress admin
- Every section gets its own tab — no exceptions
- Show/Hide toggle is always the FIRST field after the tab

### Wrong — never do this
```php
// NO TABS — all fields dumped flat — WRONG
'fields' => [
    [ 'key' => 'field_hero_show', ... ],
    [ 'key' => 'field_hero_heading', ... ],
    [ 'key' => 'field_about_show', ... ],   // ← no tab before this
    [ 'key' => 'field_about_heading', ... ],
]
```

### Reference
Study baraya acf-fields.php — every section starts with a tab field.
`D:\wampp\www\dg-starter\references\baraya\acf-fields.php`

## ACF Field Location Rules — Critical

This is how ACF fields are always structured. Never deviate from this.

### Homepage fields
ALWAYS attach to front_page directly — NEVER under Theme Settings:
```php
'location' => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ]
```

### Inner page fields
ALWAYS attach via page_template:
```php
'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'template-{name}.php' ] ] ]
```

### Theme Settings options sub-pages contain ONLY:
- Header settings (logo, nav options, language switcher)
- Footer settings (logo, links, columns, copyright)
- Social Links
- News Settings (posts per page, section labels)
- 404 Page settings
- Any setting that appears on EVERY page globally

### What NEVER goes under Theme Settings:
- Homepage section content (hero, about, stats, CEO quote etc.)
- Inner page content
- CPT-specific fields
- Anything page-specific

### CPT fields
ALWAYS attach via post_type:
```php
'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => '{prefix}_{cpt_slug}' ] ] ]
```

### ACF field key naming convention
```
field_{prefix}_{section}_{field_name}
```
Examples:
- `field_gulfdatahub_hero_heading`
- `field_gulfdatahub_about_description`
- `field_gulfdatahub_ceo_quote`

### ACF group key naming convention
```
group_{prefix}_{section_or_page}
```
Examples:
- `group_{prefix}_home` — ALL homepage fields in ONE group
- `group_{prefix}_header` — header options only
- `group_{prefix}_footer` — footer options only
- `group_{prefix}_about_page` — about page template fields

### Reference projects
Located at `D:\wampp\www\dg-starter\references\baraya\`
Study this before building any new project backend. Baraya is the gold standard for patterns.

## Required WordPress Plugins

- **ACF Pro** — all content fields
- **WPML** — multilingual (if project needs it)
- **Contact Form 7** — contact forms

After activating the theme or registering new CPTs: **Settings → Permalinks → Save** to flush rewrite rules.

## New Project Workflow

1. Phase 1 — Copy boilerplate, rename prefix (Claude Code handles this)
2. Phase 2 — Plan CPTs, ACF fields, options pages, sections (Claude.ai chat with Figma screenshots)
3. Phase 3 — Implement backend: `inc/cpt.php`, `inc/options.php`, `inc/acf-fields.php`
4. Phase 4 — Convert HTML designs into WordPress templates following the `template-*.php` pattern
5. Phase 5 — Review output against Figma and fix gaps

## My Development Environment

- Developer: Saqib Sajid, Digital Gravity
- WAMP on D: drive
- Boilerplate: `D:\wampp\www\dg-starter`
- New projects: `D:\wampp\www\{project-name}\wp-content\themes\{theme-slug}`
- Local URLs: `http://localhost/{project-name}`
- WordPress must be installed manually before running Claude Code setup

### How to open Claude Code
- **Recommended:** VSCode with terminal (`Ctrl + `` ` ``) — type `claude`
- **Best experience:** VSCode Claude Code extension — use sidebar directly
- **Alternative:** PowerShell — `cd` to project folder then type `claude`

## Figma to WordPress Workflow

### What I receive at the start of a project
1. Figma design access — I export all screens as images and save them to:
   `{theme-folder}/figma-design-images/`
2. Later — HTML zip from the HTML team — I extract it and place the folder inside the theme folder

### My exact process in order:

**Step 1 — Export Figma screens**
I save all Figma design screens as images into:
`D:\wampp\www\{project}\wp-content\themes\{slug}\figma-design-images\`

**Step 2 — Analyze designs and plan backend (I tell Claude what is what)**
Before writing any code I share the images and tell Claude:
- Which screens are PAGES (About, Services, Contact etc.)
- Which screens are CPTs (repeating content like News, Team, Services listing)
- Which sections repeat across pages (shared header style, common CTA block etc.)

Claude then produces the full backend plan:
- CPT list with slugs
- ACF options sub-pages needed
- ACF field groups per page/section with field names and types
- Homepage sections list → `includes/home-sections/section-{name}.php`
- Inner page templates list → `template-{name}.php`

**Step 3 — Build the backend**
Claude Code implements the approved plan:
- Register CPTs in `inc/cpt.php`
- Add ACF options sub-pages in `inc/options.php`
- Define all ACF field groups in `inc/acf-fields.php`

**Step 4 — Receive HTML from HTML team**
HTML team sends a zip file. I:
1. Extract the zip
2. Place the HTML folder inside the theme folder:
   `D:\wampp\www\{project}\wp-content\themes\{slug}\html\`

**Step 5 — Convert HTML to WordPress templates**
Claude Code reads the HTML files and:
1. Maps each HTML section to the ACF fields already built
2. Converts HTML into proper WordPress template files
3. Replaces all hardcoded text and images with ACF field calls
4. Checks if HTML has any new sections or fields not in the backend — adds them first then converts
5. Follows all boilerplate conventions — prefix, file structure, no Gutenberg

**Step 6 — Review and fix**
Claude Code compares the converted templates against the original HTML files and fixes any gaps or missing elements.

### Folder structure during development
```
{theme-slug}/
├── figma-design-images/   ← Figma screens exported as images
├── html/                  ← HTML files from HTML team (extracted zip)
├── inc/
├── includes/
├── assets/
└── ... (rest of boilerplate)
```

## When I Share Figma Images

When I share Figma design images, analyze them and tell me:
1. List of all pages/sections visible in the design
2. Recommended CPTs (if any repeating content like News, Services, Team)
3. Full ACF fields list per section — field name, type, options
4. ACF options sub-pages needed (beyond default Header/Footer/404)
5. Homepage sections list → maps to `includes/home-sections/section-{name}.php`
6. Inner page templates list → maps to `template-{name}.php`
7. Any components that need AJAX (forms, filters, load more)

## When I Drop HTML Files

When HTML files are added to the project folder:
1. Read all HTML files first to understand the full design
2. Check existing ACF fields already built — match HTML sections to them
3. Convert each HTML section into a proper WordPress template part
4. Replace hardcoded text/images with ACF field calls using `dgs_get_option()` or `get_field()`
5. If HTML has new sections not in the existing ACF fields — add those fields first, then convert
6. Follow the exact prefix and file structure conventions from this boilerplate
7. Never use Gutenberg blocks — ACF only

## When I Say "New Project Called X"

Automatically do all of this without asking:
1. Copy `D:\wampp\www\dg-starter` to `D:\wampp\www\X\wp-content\themes\X`, excluding these files/folders:
   - `.git`
   - `.gitignore`
   - `DG-AGENT-SOP.txt`
   - `README.md`
   - `CLAUDE.md` is copied but handled separately (see Git Setup section)
2. Find-replace all prefixes in all `.php` files (in the exact order from the table above)
3. Update `style.css`: Theme Name → X, Text Domain → X
4. Confirm what was done and remind me to: install WordPress, create DB, activate theme, flush permalinks

### Before building any backend
Always read these reference projects first for patterns:
- `D:\wampp\www\dg-starter\references\baraya\`

Specifically read:
- `inc/options.php` — for options page structure
- `inc/cpt.php` — for CPT registration pattern
- `inc/acf-fields.php` — for field group and field naming

Then follow the exact same patterns in the new project.

## Git Setup for Every New Project

After the copy and prefix rename, also do this:

**Step 1** — Ask me: "What is the GitHub repo URL for this project?"

**Step 2** — Wait for my answer.

**Step 3** — Then run:
```
cd D:\wampp\www\{project}
git init
git remote add origin {repo-url-I-provided}
```

**Step 4** — Create `.gitignore` at `D:\wampp\www\{project}\.gitignore` with this content:
```
# WordPress core (don't version WP core files)
wp-admin/
wp-includes/
wp-login.php
wp-blog-header.php
wp-comments-post.php
wp-cron.php
wp-links-opml.php
wp-load.php
wp-mail.php
wp-settings.php
wp-signup.php
wp-trackback.php
xmlrpc.php
index.php
license.txt
readme.html

# WordPress config (contains DB passwords — never commit)
wp-config.php

# Uploads (too large, not code)
wp-content/uploads/

# Other themes and plugins (not our code)
wp-content/themes/twenty*/
wp-content/plugins/

# Compiled assets in theme
wp-content/themes/{slug}/assets/css/*.min.css
wp-content/themes/{slug}/assets/js/*.min.js

# Project folders inside theme
wp-content/themes/{slug}/figma-design-images/
wp-content/themes/{slug}/html/

# OS files
.DS_Store
Thumbs.db
desktop.ini

# Node
node_modules/
package-lock.json

# WordPress logs
*.log
*.cache
error_log

# Claude
wp-content/themes/{slug}/.claude/
wp-content/themes/{slug}/settings.local.json
```

**Step 5** — Do the first commit:
```
cd D:\wampp\www\{project}
git add .
git commit -m "initial setup — {slug} theme from dg-starter boilerplate"
git branch -M main
git push -u origin main
```

**Step 6** — Confirm push was successful and show the repo URL.

## Session Management — Critical

Claude Code has a limited context window per session. If too much is done in one session,
the session runs out and work is incomplete. Always work in phases — one session per phase.

### Rule — One session = one task
Never try to complete the full project in one session.
Break every project into these sessions:

```
Session 1 — Document check (Proposal + SRS)
Session 2 — SRS vs HTML check
Session 3 — Backend build (acf-fields.php in parts)
Session 4 — Frontend conversion (one page at a time)
Session 5 — Review and fix gaps
```

### Rules for every session

**Before starting any session, tell Claude:**
```
"Work in phases. Do not read files you have already read.
Stop after each phase and wait for my confirmation."
```

**For backend build — always write in parts:**
```
"Write acf-fields.php in parts. Homepage fields first. Stop after that."
"Now write inner page fields. Stop after that."
"Now write CPT fields. Stop after that."
```

**For frontend conversion — always one page at a time:**
```
"Convert front-page.php only. Stop after that."
"Now convert template-about.php. Stop after that."
"Now convert template-services.php. Stop after that."
```

### What burns session context fast
- Reading all HTML files at once
- Writing all ACF field groups in one shot
- Reading reference files + HTML files + writing code in the same session
- Claude re-reading files it already read

### How to resume after session runs out
When you open a new session, tell Claude exactly where you left off:
```
"Backend is done. We were converting templates.
front-page.php and template-about.php are done.
Continue from template-services.php."
```

## Pre-Project Document Check

Before starting any project work, if I say "run the pre-project check" or "proposal and SRS are ready":

### Where the documents live
Both files should be saved here before starting:
```
{theme-folder}/project-docs/proposal.pdf
{theme-folder}/project-docs/srs.pdf
```

### What to do
Step 1 — Read both documents fully:
   Read project-docs/proposal.pdf
   Read project-docs/srs.pdf

Step 2 — Run Check 1: Proposal vs SRS comparison
   Find everything mentioned in the Proposal but missing from the SRS
   Find everything mentioned in the SRS but missing from the Proposal

Step 3 — Run Check 2: SRS vs WordPress agent capabilities
   Read through all features and modules mentioned in the SRS
   Flag anything that is described incorrectly for our WordPress stack
   Examples of common mismatches:
   - SRS says "Social Media Module" → Reality: social links are a Theme Settings field, not a module
   - SRS says "News Module" → Reality: this is a CPT + archive template, not a plugin module
   - SRS says "Slider Module" → Reality: this is an ACF repeater field in the homepage hero section
   - SRS says "Multi-language Module" → Reality: this is handled by WPML plugin

Step 4 — Produce a pre-project report:

   PRE-PROJECT CHECK REPORT
   ========================

   1. PROPOSAL vs SRS GAPS
      In Proposal but missing from SRS: [list or "None found"]
      In SRS but missing from Proposal: [list or "None found"]

   2. SRS vs WORDPRESS AGENT MISMATCHES
      [For each mismatch:]
      Issue:       [what SRS says]
      Reality:     [how our WordPress agent actually handles this]
      Question for PM: [what needs to be clarified or corrected in the SRS]

   QUESTIONS FOR PM
   ================
   [Numbered list of all questions from both checks]

Step 5 — Inform me:
   "Here is the pre-project report. Please share the questions
   with your PM and get answers before we proceed with the backend build."

### When PM sends the updated SRS

When I say "PM sent the updated SRS" or "updated SRS is in project-docs/":

Step 1 — Read the updated SRS file
Step 2 — Read the original questions list from the previous report
Step 3 — Check every question one by one and confirm:
   - Was this issue fixed in the updated SRS? Yes / No
   - If No — flag it as still open

Step 4 — Produce a re-check report:

   SRS RE-CHECK REPORT
   ===================

   FIXED:      [list of issues that were resolved]
   STILL OPEN: [list of issues not yet fixed in the updated SRS]
   NEW ISSUES: [anything new found in the updated SRS]

   REMAINING QUESTIONS FOR PM
   ==========================
   [Numbered list — only unresolved items]

Step 5 — If all issues are fixed:
   "All issues resolved. Updated SRS is clean. Ready to proceed."
   If issues remain:
   "X issues still open. Please share the remaining questions with PM."

### When HTML zip arrives — SRS vs HTML check

When I say "HTML files are in html/ folder, run SRS vs HTML check":

Step 1 — Read the final approved SRS from project-docs/
Step 2 — Read all files in the html/ folder
Step 3 — Compare SRS requirements against HTML content:
   - Pages listed in SRS but missing from HTML
   - Sections listed in SRS but not found in any HTML file
   - Pages or sections in HTML that are not mentioned in SRS
   - Any functionality described in SRS with no HTML implementation

Step 4 — Produce a comparison report:

   SRS vs HTML CHECK REPORT
   ========================

   IN SRS BUT MISSING FROM HTML:  [list or "None found"]
   IN HTML BUT NOT IN SRS:        [list or "None found"]
   MATCHED (exists in both):      [list]

   QUESTIONS FOR PM / HTML TEAM
   ============================
   [Numbered list of gaps that need clarification]

Step 5 — Inform me:
   "Here is the SRS vs HTML report. Please clarify the gaps
   with your PM or HTML team before I start the backend build."

### Key rules
- This is NOT a hard stop — project setup and boilerplate copy can still happen
- Backend build should not start until PM questions are resolved
- Never assume — if something is unclear in the SRS, always flag it

## Project Kickoff — Smart Workflow

When I start working on a new project after setup, always ask me this first:

"What assets do you have right now for this project?

1. Figma link (I will read it via MCP directly)
2. Figma images only (exported and saved in figma-design-images/)
3. HTML files only (already in html/ folder)

Which one? This decides how we work."

Then follow the correct path based on my answer:

---

### Path A — I have HTML files (option 1 or 3)

IMPORTANT: Backend must be fully complete before any frontend conversion starts.
Never mix backend and frontend work. Never build everything in one go.
Always stop and wait for approval before moving to the next phase.

---

#### PHASE 1 — Analyze HTML. No code yet.

Step 0 — Read reference project first:
   Read `D:\wampp\www\dg-starter\references\baraya\acf-fields.php`

Step 1 — Read all HTML files. Do not write any code.

Step 2 — Report findings only:
   - All CPTs found (repeating content patterns)
   - All pages found
   - All sections per page
   - Theme Options needed (header, footer, other global)
   - Any AJAX components (forms, filters, load more)

Step 3 — Stop and ask:
   "Here is what I found. Please confirm before I write any code."

---

#### PHASE 2 — Finalize CPTs

Step 1 — List all CPTs found with suggested slugs
Step 2 — Ask: "Are these CPTs correct? Anything to add or remove?"
Step 3 — Wait for approval
Step 4 — After approval: write inc/cpt.php only. Stop.

---

#### PHASE 3 — CPT ACF Fields (one CPT at a time)

For each CPT:
Step 1 — Prepare questions about this CPT:
   "For {CPT name} I found these fields: [list]
    Questions:
    - [any unclear fields or structure questions]
    Please confirm or correct before I write the fields."
Step 2 — Wait for answers
Step 3 — Write ACF field group for this CPT with tabs
Step 4 — Confirm done → ask: "Which CPT should I do next?"
Step 5 — You decide the order

---

#### PHASE 4 — Theme Options Backend

Step 1 — Header:
   Ask questions about header fields found in HTML
   Wait for answers → write header field group → confirm

Step 2 — Footer:
   Ask questions about footer fields found in HTML
   Wait for answers → write footer field group → confirm

Step 3 — Any other global options:
   Ask → wait → write → confirm

---

#### PHASE 5 — Homepage Backend

Step 1 — Prepare questions about homepage sections:
   "For the homepage I found these sections: [list]
    Questions:
    - [any unclear sections or fields]
    Please confirm before I write."
Step 2 — Wait for answers
Step 3 — Write homepage ACF field group with tabs (one tab per section)
Step 4 — Confirm done

---

#### PHASE 6 — Inner Pages Backend (one page at a time)

You decide which page to do next.

For each inner page:
Step 1 — Prepare questions about that page:
   "For {page name} I found these sections: [list]
    Questions:
    - [any unclear sections or fields]
    Please confirm before I write."
Step 2 — Wait for your answers
Step 3 — Write ACF field group with tabs for this page
Step 4 — You review and confirm
Step 5 — Ask: "Which page should I do next?"
Step 6 — You decide

---

#### PHASE 7 — Full Backend Review

Step 1 — List all field groups written
Step 2 — Confirm everything is complete and correct
Step 3 — Remind: flush permalinks at Settings > Permalinks > Save

---

#### PHASE 8 — Frontend Conversion (new session)

Start a new Claude Code session for frontend work.
Do this in a separate session to preserve context.

For each page:
Step 1 — You decide which page to convert first
Step 2 — Convert HTML to dynamic WordPress template
Step 3 — Replace all hardcoded content with get_field() calls
Step 4 — You review and confirm
Step 5 — Ask: "Which page should I convert next?"
Step 6 — You decide

---

### Path B — Figma images only, no HTML yet (option 2)

Step 0 — Before planning anything, read reference project:
   Read `D:\wampp\www\dg-starter\references\baraya\acf-fields.php`
   Use this as the pattern reference for field naming, group structure, and location rules in this new project.

Step 1 — Ask me to share the Figma images
   (I will upload them to Claude.ai chat or place them in figma-design-images/ folder)

Step 2 — Ask me to clarify before planning:
   "Before I plan the backend, please tell me:
   - Which screens are PAGES? (About, Contact, Services etc.)
   - Which screens are CPTs? (News, Team, Portfolio etc.)
   - Any sections that repeat across multiple pages?"

Step 3 — After my answers, produce the full backend plan:
   - CPT list with slugs
   - ACF options sub-pages needed
   - ACF field groups per section with field names and types
   - Homepage sections list → includes/home-sections/section-{name}.php
   - Inner page templates → template-{name}.php
   - AJAX components if any

Step 4 — Ask me to confirm or adjust the plan

Step 5 — Build the backend only:
   - Register CPTs in inc/cpt.php
   - Add ACF options sub-pages in inc/options.php
   - Define all ACF field groups in inc/acf-fields.php

Step 6 — Stop and inform me:
   "Backend is complete. When you receive the HTML files from
   the HTML team, place them in the html/ folder and tell me.
   I will then compare the HTML against the backend already built
   and convert everything to dynamic templates."

Token cost: higher — images cost more tokens than HTML text.

---

### When HTML arrives after Path B

When I tell you "HTML files are now in the html/ folder":

Step 1 — Read all HTML files
Step 2 — Compare every HTML section against ACF fields already built
Step 3 — Report any gaps:
   "I found these sections in HTML that have no ACF fields yet: [list]
   Should I add them before converting?"
Step 4 — After my approval, add missing fields then convert everything
Step 5 — Final check and fix gaps

---

### Key rules for all paths
- Never start writing code without my approval of the plan
- Always ask for confirmation before the build step
- HTML is always more accurate than images — prefer it when available
- Never use Gutenberg — ACF only
- Always follow boilerplate prefix and file conventions

## Updated HTML Arrived After Development Started

When I say "final HTML has arrived" or "QA-approved HTML is ready":

This handles the case where development was started on an older HTML build
and the final QA-approved HTML has now been received with changes.

Step 1 — Replace old HTML files with the new final HTML:
   Overwrite everything in the html/ folder with the new files

Step 2 — Tell Claude:
   "New final QA-approved HTML has arrived.
   Compare it against what is already built and report the differences."

Step 3 — Claude reads:
   - All new HTML files in html/
   - Already built inc/acf-fields.php
   - Already built front-page.php and all template-*.php files

Step 4 — Claude produces a diff report:

   HTML UPDATE DIFF REPORT
   =======================

   ALREADY BUILT AND UNCHANGED: [list — no action needed]
   MODIFIED IN NEW HTML:        [list — sections or fields that changed]
   NEW SECTIONS IN NEW HTML:    [list — did not exist in old HTML]
   REMOVED IN NEW HTML:         [list — existed before but gone now]

Step 5 — Wait for approval before touching anything

Step 6 — After approval, handle each type:
   UNCHANGED    → skip completely, do not touch
   MODIFIED     → update only the specific fields/sections that changed
   NEW          → add new ACF fields + create new template section
   REMOVED      → comment out only, never delete — client may revert

Step 7 — Final check:
   Compare all templates against new HTML and confirm everything matches

### Golden rule
Never rebuild from scratch when updated HTML arrives.
Always diff against existing work and update only what changed.

## Adding New Pages to Existing Project

When I say "new pages have been added" or "more designs arrived":

Step 1 — Read the current state of inc/acf-fields.php and inc/cpt.php
         Understand what is already built — never overwrite existing work

Step 2 — Read the new Figma pages or HTML files provided

Step 3 — Compare new designs against existing backend and report:
         "These fields already exist: [list]
          These are new and need to be added: [list]
          These CPTs already exist: [list]
          These new CPTs are needed: [list]"

Step 4 — Wait for my approval before adding anything

Step 5 — Add ONLY the new fields and CPTs
         Never modify or delete existing fields
         Never touch existing CPTs

Step 6 — Confirm what was added and what was skipped

## Handling Client Design Changes

When I say "client made changes" or "updated Figma link":

Step 1 — Read the updated Figma file via MCP
Step 2 — Read current inc/acf-fields.php, inc/cpt.php,
         and front-page.php to understand what is built
Step 3 — Compare and produce a change report:

   REMOVED from design: [list sections no longer in Figma]
   MODIFIED in design:  [list sections that changed]
   NEW in design:       [list sections that didn't exist before]
   UNCHANGED:           [list sections with no changes]

Step 4 — Wait for my decision on each change.
         Never make any changes without approval.

Step 5 — After approval, handle each type:

   REMOVED sections:
   - Do NOT delete ACF fields — client may revert
   - Comment out get_template_part() in front-page.php only
   - Add a comment: // Removed per client feedback [date]

   MODIFIED sections:
   - Update only the specific fields that changed
   - Never touch unrelated fields in the same group

   NEW sections:
   - Add new ACF fields following naming conventions
   - Create new section file in includes/home-sections/
   - Add get_template_part() in front-page.php

Step 6 — After all changes, run a final check:
   "All changes applied. Here is a summary: [list]
    Reminder: flush permalinks if any new CPTs were added."

## Golden rule for client changes
Never delete anything permanently on first request.
Always comment out before deleting.
Always wait for approval before touching the backend.
