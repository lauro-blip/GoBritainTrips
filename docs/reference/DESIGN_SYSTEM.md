# Design system

Hand-crafted with Tailwind v4. **All tokens live in one place: the `@theme` block at the top of `resources/css/app.css`.** Components use tokens only; never hard-code a hex value in a view.

## Tokens (current brand: taken from gobritaintrips.com)
| Token | Value | Use |
|---|---|---|
| `--color-brand` / `brand-dark` / `brand-soft` | #1B2C44 / #121F30 / #2F4052 | headings, header top bar, footer, dark buttons |
| `--color-accent` / `accent-light` | #C9A75C / #E0CA96 | primary buttons, borders, highlights, quiz card border |
| `--color-accent-dark` | #AA9565 | decoration only (fails AA for text) |
| `--color-accent-ink` | #7A6530 | gold **text** on white/cream (AA) |
| `--color-surface` / `surface-alt` | #FAF7F0 / #F1EADD | alternating section backgrounds |
| `--color-ink` | #3C4045 | body text |
| `--color-success` | #215339 | links, success states, ticks |
| `--color-danger` | #B42318 | errors |
| `--font-sans` / `--font-serif` | Inter Variable / Cormorant Garamond Variable | body / headings |
| `--radius-card`, `--shadow-card`, `--breakpoint-xs` | | cards, small-phone breakpoint |

Use them as Tailwind utilities: `bg-brand`, `text-accent-ink`, `border-accent`, `font-serif`, `shadow-card`.

## Components (`resources/views/components/`)
`x-button` (variants: primary, dark, outline, outline-light; `size="lg"`), `x-section-heading` (eyebrow, title, subtitle, id), `x-package-card`, `x-picture` (responsive WebP, lazy, width/height), `x-icon` (inline SVG set, includes quiz icons and flags), `x-faq-item` (native `<details>`), `x-field` (labelled input/select/textarea with inline error), `x-enquiry-form` (the shared lead form), `x-quiz-card` (hero quiz). The pop-up modal is `partials/enquiry-modal.blade.php` (open with `$dispatch('open-enquiry', {topic: '...'})`).
CSS classes in `@layer components`: `.btn`, `.btn-*`, `.field-input`, `.field-label`, `.field-error`, `.tile`, `.card`, `.eyebrow`, `.link`, `.container-x`, `.section`, `.prose-content`.

## Layout rules
Mobile first; test 360 / 768 / 1280. `.container-x` max-w-7xl with 16/24/32px gutters. Alternate `bg-white` and `bg-surface` sections. Touch targets at least 44px (`min-h-11`). Focus ring uses `outline-brand` (switches to accent inside `.on-dark`). Motion respects `prefers-reduced-motion`.

## Re-skinning for a new brand
1. Change the colour, font and radius tokens in `@theme` (keep `accent-ink` dark enough for 4.5:1 on white and `surface`; check with a contrast tool).
2. Fonts: `npm install @fontsource-variable/<font>`, replace the two `@import` lines and `--font-sans` / `--font-serif`.
3. Replace images in `public/img` (`php artisan images:import <folder>`; files named hero, england, wales, self-drive, chauffeur, coach), update `IMAGE_CREDITS.md`.
4. Seed/admin: Site settings (names, contact, logo), Pages, tour types, destinations, quiz, packages, FAQs. Update `database/seeders/*` for new defaults; quiz step 1 tiles are data (Quiz admin).
5. Brand-specific words: search the repo for "Britain", "England", "Wales" (seeders, `PageController::HOME_FIELDS`, `quiz` icons, the `england`/`wales` flags in `x-icon`).
6. Update the consent text only through `config/gotour.php` (company name comes from settings), bump `terms_version`.
7. `npm run build`, run `php artisan test`, run Lighthouse.
