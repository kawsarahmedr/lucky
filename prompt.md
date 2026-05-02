# Build the "Lucky" WordPress block theme

## Goal
Scaffold a complete, production-ready WordPress block theme named **Lucky** in a new `lucky/` folder in the current directory. Architecture and conventions should closely follow the **Twenty Twenty-Five** default theme, but with its own visual identity — clean, modern, lightweight, blog-focused.

## Step 1 — Research first
Before writing any code, go to the themes directory and latest Twenty Twenty-Five theme from ../twentytwentyfive. Read its `theme.json`, the `templates/`, `parts/`, `patterns/`, and `styles/` directories. Use that as the structural blueprint. If a decision is unclear, re-check TT5 rather than guessing.

## Step 2 — Plan, then build
Write a short plan (file tree + design tokens you'll use) and then implement. Don't stop halfway.

## Required files
- `style.css` — full theme header: Theme Name "Lucky", Version 1.0.0, Author, License GPL-2.0-or-later, Tags, Requires at least 6.6, Tested up to 6.7, Requires PHP 7.4
- `theme.json` (schema v3) — full design system:
    - Color palette (light + a dark style variation)
    - Fluid typography using `clamp()`
    - 2 font families max (prefer system stack or self-hosted via the WordPress Font Library / `fontFace`)
    - Spacing scale, layout content/wide widths, block-level overrides
- `functions.php` — minimal: enqueue style.css, register pattern categories, register block styles, add theme supports (post-thumbnails, title-tag, html5, editor-styles, responsive-embeds, wp-block-styles, align-wide, custom-line-height, custom-spacing). No legacy widgets/menus.
- `readme.txt` — standard WP readme
- `screenshot.png` — leave a 1-line note in README about replacing with a 1200x900 PNG (don't generate the image)

## Templates (`/templates/*.html`)
`index`, `home`, `front-page`, `single`, `page`, `archive`, `search`, `404`, `page-no-title`, `page-with-sidebar`, `single-with-sidebar`

## Template parts (`/parts/*.html`)
`header`, `header-centered`, `footer`, `footer-minimal`, `sidebar`, `post-meta`, `comments`, `post-navigation`

## Patterns (`/patterns/*.php`)
At minimum: `hero-banner`, `featured-posts`, `latest-posts-grid`, `cta-section`, `author-bio`, `related-posts`, `newsletter-signup`, `header-default`, `header-centered`, `footer-default`, `footer-minimal`, `404-content`, `testimonials`, `about-section`, `archive-header`. Each pattern must have proper headers: Title, Slug (`lucky/...`), Categories, Block Types, Description.

## Style variations (`/styles/*.json`)
`dark.json`, `editorial.json` (serif-forward), `minimal.json` (high contrast).

## Design direction
- Modern editorial blog feel — generous whitespace, strong typographic hierarchy
- Mobile-first, fluid type and spacing throughout
- Accessible: WCAG AA contrast, visible focus states, semantic landmarks, skip-to-content link
- No CSS frameworks, no jQuery, no bundled JS unless strictly needed (vanilla + deferred if so)
- No `@import` in CSS, no external font CDNs at runtime

## Blog features that must work out of the box
Featured image, post excerpts, author byline + avatar, post meta (date, reading time pattern, category, tags), categories/tags archives, pagination, comments + reply form, search, 404, related posts pattern, newsletter pattern, sidebar widgets via block-based widgets.

## Quality checks before you finish
1. `theme.json` validates against v3 schema (no unknown keys).
2. Every referenced template part and pattern actually exists.
3. Every pattern's block markup is real and parseable — no `<!-- placeholder -->`.
4. Theme activates cleanly on a fresh WP 6.6+ install with no PHP notices.
5. All templates render without fatal "template part not found" errors.
6. Print a final tree of the created structure plus a 5-line activation guide.

Begin with the research step now.