# Jeremy Nikolic — Personal Website Rebrand

## 1. Appetite
Small team, 1-2 weeks of exploration. Multiple valid directions acceptable. Goal is to find the ONE design that feels right — not convergence yet.

## 2. Problem
Current site (jeremynikolic.fr/.com) needs a rebrand. The site should:
- Be a home base for his personal brand as a Laravel Team Lead + aspiring builder
- Attract peers (engineers), potential collaborators, maybe future employers or co-founders
- Host articles that feel like "thinking out loud" not "content marketing"

## 3. What We Know About Jeremy
- **Role**: Team Lead at Laravel, considering EM promotion, long-term SaaS/product builder mindset
- **Personality**: Sharp, no fluff, direct. But also warm, curious, playful. Not corporate.
- **Community**: Laravel ecosystem, engineering YouTube/Twitter (Jason Beggs, Mateus Guimaraes, Aaron Francis, Justin Jackson)
- **Style references**: Engineers who write and build in public. Not influencer. Not consultant. Builder.
- **Color palette**: Currently likes hexagon motif + a specific hex palette (to respect)
- **Goal**: Fun, lightweight UI. Not salesy. Not corporate. Matches his voice.

## 4. References to Study Before Designing
- **Jason Beggs** (jasoncharnes.com) — his site is THE reference for "engineer personal brand site done right". Clean, personality-forward, articles feel like notes not blog posts.
- **Mateus Guimaraes** — similar energy, developer with strong personal brand
- **Aaron Francis** (aaronfrancis.com) — extremely clean, minimal, great typography, newsletter-first
- **Justin Jackson** (justinjackson.ca) — indie hacker, writes well, "ideas over polish" vibe

## 5. Design Constraints
- **Must keep**: Hexagon motif, existing color palette (Jeremy to confirm exact hexes)
- **Must NOT feel**: Corporate, salesy, "hire me" energy, generic dev blog
- **Should feel**: Personal, warm, slightly playful, engineering credibility, "smart friend who builds things"
- **Articles section**: NOT a blog. Ideas/discussions/notes — not posts. Journalistic intent.

## 6. Content Sections
1. **Hero/Bio** — Brief. Who he is. What he does. One-liner that lands.
2. **Experience** — Professional. Team Lead at Laravel. But human, not LinkedIn.
3. **Personal/Now** — What he's currently working on, thinking about, building.
4. **Articles** — Long-form thinking. Not dated blog posts. Could be titled "Ideas", "Notes", "Writing".
5. **Contact/Connect** — Minimal. Twitter, GitHub, email. No contact form.

## 7. Versions to Explore
Each agent designs ONE distinct direction:

- **V1 — Jason Beggs Minimal**: Clean white, strong typography, personality in copy not design, hexagon as subtle accent
- **V2 — Dark + Neon**: Dark bg, vibrant accent (cyan/purple), hexagon grid pattern, dev aesthetic
- **V3 — Magazine/Layout-forward**: Editorial feel, good use of whitespace, articles as content pieces
- **V4 — Brutalist/Geometric**: Bold typography, raw geometric shapes, hexagon as structural element, intentional "rough"
- **V5 — Warm/Playful**: Softer palette, rounded corners, micro-animations, "friendly engineer" energy

## 8. Output Per Agent
Each agent produces:
- `README.md` — their design rationale
- `SPEC.md` — full design spec (colors, typography, layout, components, interactions)
- Screenshots/images of the rendered pages (Playwright screenshots)
- Code in their branch: `versions/v1/`, `versions/v2/`, etc.
- `/public` with full static or Laravel-rendered site

## 9. Feedback Loop
After all 5 versions exist:
- Spawn UX reviewer agent
- Give it all 5 versions' specs + screenshots
- Have it produce written feedback per version (what works, what doesn't, improvement suggestions)
- Route feedback back to each original agent
- Each agent iterates on their version based on feedback
- Final round: Jeremy reviews screenshots and picks direction

## 10. Cron Coordination
- Cron fires every 10 minutes
- Checks each version branch for new commits
- If new work detected → screenshots the latest state → saves to `versions/vN/preview.png`
- If all 5 versions complete → triggers UX review phase
- Status summary → pushes to Notion page

## 11. Tech Stack (Default)
- Laravel 12, Tailwind CSS 4, Alpine.js v3
- Server-rendered (no SPA complexity needed for a static-ish personal site)
- Simple over clever

## 12. Out of Scope (for now)
- Actual article content (dummy data only)
- CMS integration
- Deployment
- Analytics
- SEO optimization
