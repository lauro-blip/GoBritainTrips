# Design system

Hand-crafted with Tailwind v4. **All tokens live in one place: the `@theme` block at the top of `resources/css/app.css`.** Components use tokens only; never hard-code a hex value in a view.

## Tokens (current brand: taken from gobritaintrips.com)
| Token | Value | Use |
|---|---|---|
| `--color-brand` / `brand-dark` / `brand-soft` / `slate` | #1B2C44 / #142338 / #243251 / #3A485E | headings, header, footer, navy sections, "why us" cards, "our story" band |
| `--color-cta` / `cta-dark` | #C8102E / #A30D25 | **red call-to-action buttons** (sampled from the live site) |
| `--color-highlight` | #F19738 | orange: hero italic phrase, stars, quiz card border, focus on dark |
| `--color-accent` / `accent-light` | #C9A75C / #E0CA96 | gold rules, numerals and labels on dark |
| `--color-accent-dark` | #AA9565 | decoration only (fails AA for text) |
| `--color-accent-ink` | #7A6530 | gold **text** on white/cream (AA) |
| `--color-surface` / `surface-alt` / `cream` | #FAF7F0 / #F1EADD / #F5F1E8 | section backgrounds; package cards use `surface-alt` |
| `--color-ink` | #3C4045 | body text |
| `--color-success` | #215339 | eyebrow dots/labels, links, ticks |
| `--color-danger` | #B42318 | errors |
| `--font-sans` / `--font-serif` / `--font-display` | Inter / Playfair Display / Inter (same fonts as goaustriatours.com) | body / headings / nav + buttons + small caps labels |
| `--shadow-card`, `--breakpoint-xs` | | card shadow, small-phone breakpoint |

Corners are **square** everywhere (as on the live site); `rounded-full` only for dots/icons. Headings are written in Title Case in the content.

Use them as Tailwind utilities: `bg-brand`, `text-accent-ink`, `border-accent`, `font-serif`, `shadow-card`.

## Components (`resources/views/components/`)
`x-page-hero` (inner-page banner), `x-button` (variants: primary = red, dark, outline, outline-light; `size="lg"`), `x-section-heading` (eyebrow, title, subtitle, id, dark), `x-package-card` (sand card, struck-through price, More info + Get a quote), `x-picture` (responsive WebP, lazy, width/height), `x-icon` (inline SVG set, includes quiz icons and flags), `x-faq-item` (native `<details>`), `x-field` (labelled input/select/textarea with inline error), `x-enquiry-form` (the shared lead form), `x-quiz-card` (hero quiz). The pop-up modal is `partials/enquiry-modal.blade.php` (open with `$dispatch('open-enquiry', {topic: '...'})`).
CSS classes in `@layer components`: `.btn`, `.btn-*`, `.field-input`, `.field-label`, `.field-error`, `.tile`, `.card`, `.eyebrow`, `.link`, `.container-x`, `.section`, `.prose-content`.

## Layout rules
Mobile first; test 360 / 768 / 1280. `.container-x` max-w-7xl with 16/24/32px gutters. Alternate `bg-white` and `bg-surface` sections. Touch targets at least 44px (`min-h-11`). Focus ring uses `outline-brand` (switches to accent inside `.on-dark`). Motion respects `prefers-reduced-motion`.

**Z-index scale (sitewide):** content `0`–`10` (photo backgrounds use `-z-20` / `-z-10` inside a `relative isolate` parent) < home hero `z-30` < header `z-40` < enquiry modal `z-50` < skip link `z-[100]`. On the home page the header sits INSIDE the hero, so the hero must keep `relative z-30`, not just `isolate`. Otherwise later sections (`isolate`, `.cv-auto`, hover-scaled images) cover the scrolled header and the mega menus.

## Re-skinning for a new brand
1. Change the colour, font and radius tokens in `@theme` (keep `accent-ink` dark enough for 4.5:1 on white and `surface`; check with a contrast tool).
2. Fonts: `npm install @fontsource-variable/<font>`, replace the two `@import` lines and `--font-sans` / `--font-serif`.
3. Replace images in `public/img` (`php artisan images:import <folder>`; files named hero, england, wales, self-drive, chauffeur, coach), update `IMAGE_CREDITS.md`.
4. Seed/admin: Site settings (names, contact, logo), Pages, tour types, destinations, quiz, packages, FAQs. Update `database/seeders/*` for new defaults; quiz step 1 tiles are data (Quiz admin).
5. Brand-specific words: search the repo for "Britain", "England", "Wales" (seeders, `PageController::HOME_FIELDS`, `quiz` icons, the `england`/`wales` flags in `x-icon`).
6. Update the consent text only through `config/gotour.php` (company name comes from settings), bump `terms_version`.
7. `npm run build`, run `php artisan test`, run Lighthouse.
