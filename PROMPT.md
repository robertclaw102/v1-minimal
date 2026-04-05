# Task: Build Version 3 — Magazine / Layout-forward

## Context
Jeremy Nikolic — Team Lead at Laravel, builder, France/Switzerland border. Rebrand exploration.

## Design Direction: Magazine / Editorial
Editorial feel — great use of whitespace, large imagery areas, asymmetric layouts, multi-column grids. Feels like a well-designed magazine article. The hexagon appears as a structural layout element — maybe section dividers or as a watermark. Warm, sophisticated, content-first. Think: high-end print magazine digitized. NOT a blog. NOT a portfolio. A reading experience.

## Pages to Build
- `welcome.blade.php` — Large hero with editorial layout: name large on left, photo area or geometric shape on right, short bio below
- `experience.blade.php` — Editorial spread: big numbers/stats, pull quotes, asymmetric columns
- `now.blade.php` — "Now" as a magazine-style feature section
- `articles.blade.php` — Articles displayed as full editorial spreads — one featured, others as cards below. NOT a list of posts.
- `contact.blade.php` — Minimal, sophisticated contact section

## Tech Stack
- Laravel 12 (composer create-project laravel/laravel . --prefer-dist)
- Tailwind CSS 4 via CDN
- Alpine.js via CDN

## Hexagon Motif
- Section dividers using hexagon shapes
- Large hexagon watermark or background element (low opacity)
- Geometric layout accents

## Color Palette
Warm, sophisticated: cream/off-white bg, dark charcoal text, warm accent (terracotta or deep orange #e07a5f or similar)

## Steps
1. composer create-project laravel/laravel . --prefer-dist
2. layout.blade.php: cream background, Tailwind CDN, warm editorial feel
3. Custom section layouts with asymmetric Tailwind grids (col-span, row-span)
4. All 5 pages with editorial layouts
5. routes/web.php

## Dummy Content
- Bio with editorial tone
- Experience as feature spread
- 3 articles: one featured (full width), two as secondary cards
- Contact: simple social links

## Screenshots
1. Start server: cd public && php -S localhost:8103 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
2. Playwright screenshots to /tmp/v3-*.png
3. cp /tmp/v3-*.png to /home/forge/Projects/2026-05-11_jeremy-website-rebrand/versions/v3/screenshots/

## Commit & Push
git add -A && git commit -m "feat(v3): Magazine editorial — warm, layout-forward, asymmetric" && git push origin v3

## Done
Write "DONE" to /tmp/agent-v3.status
Notify: curl -s -X POST http://localhost:8080/api/events -H "Content-Type: application/json" -d '{"event":"version_complete","version":"v3","branch":"v3-magazine"}'
