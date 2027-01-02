# Stash — Style Reference
> Darkroom inventory editorial. Cool darkness, white typography, one green signal.

**Theme:** dark only

Layout and typography adapted from the ORYZO AI style reference; colors follow the Stash logo. Stash is a QR-based inventory system for divisions. Do not reuse ORYZO's name, wordmark, copy, or imagery.

**Stack:** React + Tailwind v4. **Devices:** phone and laptop.

## Two Modes

| Mode | Where | Character |
|---|---|---|
| **Landing** | Public first view | Follows the reference closely: spacious, uppercase, one 3D visual |
| **App** | Sign in and everything after | Same colors, font, and radius. Calm, dense, readable |

Rules apply to both modes unless marked **[Landing]** or **[App]**.

## Tokens — Colors

| Name | Value | Token | Role |
|------|-------|-------|------|
| Snow | `#f5f7f6` | `--color-snow` | Text, labels, interactive borders |
| Ink | `#0c0d11` | `--color-ink` | Page canvas (matches logo background) |
| Graphite | `#14161c` | `--color-graphite` | **[App]** card, sidebar, row hover |
| Slate | `#1d2029` | `--color-slate` | Modal, dropdown, active item |
| Line | `#272b35` | `--color-line` | Hairline dividers, card outlines |
| Control | `#6b7280` | `--color-control` | Input and control borders |
| Mist | `#9ba1ac` | `--color-mist` | Muted text, placeholder, helper text |
| Stash Green | `#00e676` | `--color-brand` | Primary button, focus ring, active nav indicator, links |

Use Stash Green sparingly: it marks the action or the current location, not decoration or status.

### Status Colors (Stash addition)

| API value | Label EN / ID | Value | Icon |
|---|---|---|---|
| `TERSEDIA` | Available / Tersedia | `#5eead4` | check |
| `DIPINJAM` | Borrowed / Dipinjam | `#7db7ff` | arrow out |
| `RUSAK` | Damaged / Rusak | `#fbbf4d` | warning triangle |
| `HILANG` | Lost / Hilang | `#ff7a7a` | question mark |
| `PENDING` | Pending review / Menunggu verifikasi | `#c4a7ff` | clock, dashed border |

Status badge: full-round, 1px border, icon + text in the status color, transparent fill. Never rely on color alone. `#ff7a7a` also marks form errors and destructive actions.

## Tokens — Typography

**Inter** replaces Halyard Display Variable. Weights 400 and 500. Letter spacing normal at every size.

### Type Scale **[Landing]**

| Role | Weight | Size | Line Height | Token |
|------|--------|------|-------------|-------|
| subheading | 500 | 18px | 1 | `--text-subheading` |
| heading-sm | 500 | 24px | 1.09 | `--text-heading-sm` |
| body | 400 | 29px (phone: 18px) | 1.26 | `--text-body` |
| heading | 500 | 41px | 0.9 | `--text-heading` |
| display | 500 | 51px (phone: 41px) | 0.9 | `--text-display` |

### Type Scale **[App]**

| Role | Weight | Size | Line Height |
|------|--------|------|-------------|
| page title | 500 | 24px | 1.1 |
| section title | 500 | 18px | 1.3 |
| body, input | 400 | 16px | 1.5 |
| table, metadata | 400 | 14px | 1.4 |
| label, badge | 500 | 12px | 1.2 |

### Case
- **[Landing]** Uppercase 500 for headings, nav, labels, links, buttons. Mixed case 400 for body copy.
- **[App]** Uppercase only for nav, labels, and buttons. Item names, descriptions, table cells, and messages stay mixed case.

## Tokens — Spacing & Shapes

**Density:** comfortable **[Landing]**, compact **[App]**

**Spacing scale (px):** 6, 8, 9, 10, 12, 14, 18, 24, 31, 41, 45, 68, 204

| Element | Radius |
|---------|--------|
| links | 0px |
| inputs | 0px **[Landing]**, 12px **[App]** |
| cards, modals | 12px |
| buttons, outlined | 22.5px |
| buttons, filled | 36px |
| badges | 9999px |

- **Card padding:** 24px (phone: 18px)
- **Element gap:** 18px (**[App]** inside tables: 8–12px)
- **Touch target:** 44px minimum

## Components

### Pill Button (Filled)
36px radius, 14px 24px padding, weight 500, uppercase. Stash Green fill, Ink text, in both modes.

One filled button per screen or section.

### Outlined Ghost Button
Secondary action. 22.5px radius, transparent fill, 1px Snow border and text, 8px 18px padding. Destructive variant uses `#ff7a7a`.

### Underline Text Link
0px radius, no container, Stash Green text, underline indicator.

### Input Field
- **[Landing]** Bottom border only, 1px Snow.
- **[App]** Boxed, 1px Control border, 12px radius, 44px height, label always visible above.

### Navigation
- **[Landing]** Fixed, transparent, 4 items max, uppercase 12px. Stash logo left, **Sign in** right.
- **[App] Laptop:** left sidebar, active item on Slate with a Stash Green indicator.
- **[App] Phone:** bottom bar, 4 items max, **Scan** most prominent.

### Icons
Icons are allowed, but use only icons provided by [React Icons](https://react-icons.github.io/react-icons/). Do not use icons from other libraries, emoji, or custom-drawn icons.

### Data Display **[App]**
- **Laptop:** table with 1px Line rows, filters on top, pagination below.
- **Phone:** card list showing name, code, and status.

### Overlays **[App]**
Modal on laptop, bottom sheet on phone. Toast for action results.

### States **[App]**
Every view needs loading (skeleton), empty, error, disabled, and success states. Focus: 2px Stash Green outline, 3px offset.

### Logo
Files live in `frontend/public/`:

| File | Use | Rendered box width |
|---|---|---|
| `logo-full-size.avif` | Landing nav, sign in, laptop sidebar | 200px (visible logo about 120px) |
| `logo-square.avif` | Phone header, collapsed sidebar, favicon, loading | 64px (visible mark 32px) |

- Reference from the root, for example `/logo-full-size.png`.
- Both PNGs are transparent and have wide built-in padding. Size the box, not the visible logo, and keep the aspect ratio.
- White and green: place on Ink, Graphite, or Slate only. Never on light backgrounds or white QR labels.
- The `.jpeg` versions have a solid background. Do not use them in the UI.
- Do not recolor, redraw, crop, stretch, or add effects.

### Section Divider
1px dashed Line. Only where it carries structure.

### Legal / Credit Text **[Landing]**
Arial 8–10px uppercase, Mist. Credit 3D assets here.

## Surfaces

| Level | Name | Value | Purpose |
|-------|------|-------|---------|
| 0 | Ink | `#0c0d11` | Canvas |
| 1 | Graphite | `#14161c` | **[App]** cards, sidebar |
| 2 | Slate | `#1d2029` | Modals, active items |

## Elevation

No shadows. Depth comes from the surface steps and, on the landing page, from the 3D visual.

## Imagery

- **[Landing]** One 3D object: a QR sticker on a laptop, isolated on Ink, lit from the upper right with a soft green rim light.
- Ship it as a pre-rendered transparent WebP under 200 KB. No 3D library.
- Motion: gentle CSS float. Disable under `prefers-reduced-motion`.
- No people, no stock photos.
- **[App]** No decorative imagery. Item photos only, 12px radius.

## Layout

### Landing
1. **Hero** (min 100svh): logo, nav, heading at display size, one filled **Sign in** button, 3D visual.
2. **How it works:** stick, scan, report. Three columns (phone: one).
3. **Footer:** short credit line.

Full-bleed, dashed dividers between sections. On laptop the hero uses text / object columns with 18px gutters.

### App

| Screen | Priority device |
|---|---|
| Sign in | both |
| Item list and detail | both |
| Scan, claim, report | phone |
| Approvals | laptop |
| QR batch and print | laptop |

Breakpoints: phone < 768px, tablet 768–1023px, laptop ≥ 1024px.

**Printed QR labels are always black on white.**

## Language

- Default: professional **English**. Option: **Bahasa Indonesia**.
- Keep all UI strings in translation files.
- Leave room for longer Indonesian text.

Use mock data, kept outside components, until the API is ready.

## Do's and Don'ts

### Do
- Use Snow for UI text. Pure white appears only inside the logo.
- Keep Stash Green for actions and location.
- Keep all colors as tokens.
- Left-align headings and body text.

### Don't
- No `#000` backgrounds (printed labels excepted).
- No green gradients outside the logo and the 3D visual.
- No drop shadows.
- No 3D or large motion inside the app.
- No 100vh sections, 29px body, or underline-only inputs inside the app.

## Agent Prompt Guide

- **Landing hero:** "Full-bleed Ink. Uppercase Inter 500 heading at 51px, line-height 0.9. One Stash Green pill button. QR-on-laptop render on the right, below the text on phones."
- **Item list:** "Laptop: compact table with status badges and filters. Phone: card list. Mixed-case content, no decorative imagery."
- **Claim form:** "Phone first. Boxed inputs, 12px radius, 44px height, visible labels, one Stash Green filled button at the bottom."

## Quick Start — Tailwind v4

```css
@theme {
  --color-snow: #f5f7f6;
  --color-ink: #0c0d11;
  --color-graphite: #14161c;
  --color-slate: #1d2029;
  --color-line: #272b35;
  --color-control: #6b7280;
  --color-mist: #9ba1ac;
  --color-brand: #00e676;

  --color-available: #5eead4;
  --color-borrowed: #7db7ff;
  --color-damaged: #fbbf4d;
  --color-lost: #ff7a7a;
  --color-pending: #c4a7ff;

  --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;

  --text-subheading: 18px;
  --text-subheading--line-height: 1;
  --text-heading-sm: 24px;
  --text-heading-sm--line-height: 1.09;
  --text-body: 29px;
  --text-body--line-height: 1.26;
  --text-heading: 41px;
  --text-heading--line-height: 0.9;
  --text-display: 51px;
  --text-display--line-height: 0.9;

  --radius-card: 12px;
  --radius-outlined: 22.5px;
  --radius-pill: 36px;
}
```