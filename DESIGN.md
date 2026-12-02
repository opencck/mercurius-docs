---
version: alpha
name: Mercurius
description: Visual system of mercurius.opencck.org — the landing page and documentation of Mercurius, an open-source self-hosted autonomous agent. Dark night-blue ground, cyan glow for action, gold reserved for the owner's decisions, titanium for quiet text.
---

# Mercurius design system

The source of design tokens for the site. `app/app.css` and `app.config.ts` implement these values; when a token
changes here, change it there in the same commit (spec: BRIEF §4.5). Brand references: `references/images/`.

## Overview

Mercurius is the messenger god's winged sandal (talaria) rebuilt in titanium and carbon: speed plus engineering.
The audience is developers and technical owners who run their own servers and want an agent they control. The
tone is calm, precise and trustworthy — a tool that asks before it acts, not a hype product.

Three materials carry the identity, all taken from the owner's brand images:

- **Night** — the deep blue-black ground of the banner. The site is dark-first.
- **Glow** — the cyan light running through the sandal's circuits. It marks what the visitor can do: links,
  primary buttons, the agent's own activity.
- **Gold** — the wings. It is reserved for the owner's power: approval cards, "Allow" buttons, the approval gate in
  diagrams. Gold never decorates; if it appears, a human decision is involved.

Titanium grey is for secondary text and borders. One bold element per screen; everything around it stays quiet.

## Colors

```yaml
colors:
  primary: "#2FD0EF"
  secondary: "#D9A935"
  tertiary: "#A9B4C2"
  neutral: "#070D18"
  surface: "#070D18"
  surface-muted: "#0B1422"
  surface-elevated: "#0F1A2B"
  surface-accented: "#15233A"
  on-surface: "#E8F1F7"
  on-surface-muted: "#C3CFDB"
  on-surface-subtle: "#8796A8"
  outline: "#3A4A60"
  outline-subtle: "#22324A"
  on-primary: "#04121C"
  on-secondary: "#1D1405"
  primary-soft: "#A5F0FC"
  secondary-soft: "#EEDC9A"
  bubble-outgoing: "#12607A"
  approval-surface: "#1F1D17"
```

- **primary (Glow, mercury-400)** — links, primary buttons, focus rings, the agent's status. Text on it is
  `on-primary`, never white.
- **secondary (Gold, gold-400)** — owner decisions only: approval cards, Allow buttons, the approval gate.
- **tertiary (Titanium)** — secondary text, metadata, quiet navigation.
- **neutral / surface (Night)** — the page ground. Elevated surfaces step up in blue, not in grey.
- Full 50–950 scales `mercury` (around primary) and `gold` (around secondary) live in `app/app.css` as Nuxt UI
  color scales (`ui.colors.primary: 'mercury'`, `secondary: 'gold'` in `app.config.ts`); 400 is the token here.
- Body text `on-surface-muted` on `surface` passes WCAG AA; `on-surface-subtle` is only for 14px+ metadata.

## Typography

```yaml
typography:
  headline-display:
    fontFamily: Onest
    fontSize: 64px
    fontWeight: 700
    lineHeight: 1.02
    letterSpacing: -0.03em
  headline-lg:
    fontFamily: Onest
    fontSize: 44px
    fontWeight: 700
    lineHeight: 1.08
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Onest
    fontSize: 32px
    fontWeight: 600
    lineHeight: 1.15
    letterSpacing: -0.015em
  headline-sm:
    fontFamily: Onest
    fontSize: 24px
    fontWeight: 600
    lineHeight: 1.25
  body-lg:
    fontFamily: Onest
    fontSize: 20px
    fontWeight: 400
    lineHeight: 1.55
  body-md:
    fontFamily: Onest
    fontSize: 16px
    fontWeight: 400
    lineHeight: 1.6
  body-sm:
    fontFamily: Onest
    fontSize: 14px
    fontWeight: 400
    lineHeight: 1.5
  label-lg:
    fontFamily: Onest
    fontSize: 16px
    fontWeight: 600
    lineHeight: 1.2
  label-md:
    fontFamily: Onest
    fontSize: 14px
    fontWeight: 500
    lineHeight: 1.2
  label-sm:
    fontFamily: Onest
    fontSize: 13px
    fontWeight: 500
    lineHeight: 1.2
  code-md:
    fontFamily: JetBrains Mono
    fontSize: 13.5px
    fontWeight: 400
    lineHeight: 1.75
```

- **Onest** for everything people read: a contemporary grotesque with full Latin and Cyrillic; Simplified Chinese
  falls back to the system CJK face (PingFang SC, Noto Sans SC). One family keeps the three languages consistent.
- **JetBrains Mono** only for commands, code, file names and settings (`docker compose up`, `APP_URL`).
- Headlines carry the personality through weight and tight tracking, not through color: never accent a single word.
- Sentence case everywhere. No all-caps labels.
- Line length under 80 characters for body text (`max-width: 34em` on hero copy).
- The first-screen variant may change the display face (Unbounded in variant A, Cormorant Garamond in variant C);
  until the owner picks a variant, Onest is the system face.

## Layout

```yaml
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 40px
  2xl: 64px
  3xl: 96px
  gutter: 56px
  content-max: 1360px
  prose-max: 760px
```

- Page container: max `content-max`, side padding `gutter` on desktop, 20px on phones.
- The hero is a two-column split on desktop (copy left, product right) that stacks below 900px.
- Sections are separated by `3xl`; related groups inside a section by `lg`–`xl`.
- Copy is left-aligned. Centered text only for a short closing call to action.
- Documentation pages keep Docus' three-column layout (navigation, content, table of contents); prose width
  stays near `prose-max`.

## Elevation & Depth

Depth comes from light, not shadow. Surfaces step up through the blue scale (`surface` → `surface-muted` →
`surface-elevated` → `surface-accented`) and are outlined with `outline-subtle`. The only glow is a soft cyan radial
light behind the product area, echoing the sandal's circuits. No drop shadows on cards.

## Shapes

```yaml
rounded:
  none: 0px
  sm: 6px
  md: 10px
  lg: 14px
  xl: 22px
  full: 9999px
```

- `md` — buttons and inputs. `lg` — approval cards and code panels. `xl` — the chat window and large media.
- `full` — avatars and pill badges only.
- Radius grows with the size of the container: a small element inside a large one gets the smaller radius.

## Motion & Micro-interaction

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0.8, 0.2, 1)
  hero-sequence:
    duration: 600ms
    delay: 150ms
    timingFunction: cubic-bezier(0.2, 0.8, 0.2, 1)
```

- One orchestrated moment: on the first screen the chat messages appear in order (task → plan → approval card →
  result) using `hero-sequence`. Nothing else animates on load.
- Hover and press use `state-change`; menus and dialogs use `surface-enter`.
- `prefers-reduced-motion: reduce` shows the final state at once.

## Voice & Content Strategy

- Facts only from the Mercurius repository (spec: BRIEF §2, §4.3). No superlatives that cannot be checked.
- Plain verbs and the visitor's words: "Install on your server", "Read the docs", "Allow", "Deny".
- Name things by what the person gets, not by the internals: "asks before anything irreversible", not "outward
  action classifier".
- Commands are shown exactly as they run and can be copied.
- The comparison states its date and sources (spec: BRIEF §4.2).
- Errors say what happened and what to do; they do not apologise.
- Three languages: English is primary; Russian and Simplified Chinese carry the same facts, not loose
  translations.

## Components

```yaml
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.on-primary}"
    typography: "{typography.label-lg}"
    rounded: "{rounded.md}"
    padding: 24px
    height: 48px
  button-primary-hover:
    backgroundColor: "{colors.primary-soft}"
    textColor: "{colors.on-primary}"
  button-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.on-surface}"
    typography: "{typography.label-lg}"
    rounded: "{rounded.md}"
    padding: 22px
    height: 48px
  button-approve:
    backgroundColor: "{colors.secondary}"
    textColor: "{colors.on-secondary}"
    typography: "{typography.label-md}"
    rounded: "{rounded.sm}"
    padding: 16px
    height: 40px
  approval-card:
    backgroundColor: "{colors.approval-surface}"
    textColor: "{colors.secondary-soft}"
    rounded: "{rounded.lg}"
    padding: 14px
  chat-bubble-incoming:
    backgroundColor: "{colors.surface-accented}"
    textColor: "{colors.on-surface}"
    typography: "{typography.body-md}"
    rounded: "{rounded.lg}"
    padding: 12px
  chat-bubble-outgoing:
    backgroundColor: "{colors.bubble-outgoing}"
    textColor: "{colors.on-surface}"
    typography: "{typography.body-md}"
    rounded: "{rounded.lg}"
    padding: 12px
  code-panel:
    backgroundColor: "{colors.surface-muted}"
    textColor: "{colors.on-surface-muted}"
    typography: "{typography.code-md}"
    rounded: "{rounded.lg}"
    padding: 16px
  nav-link:
    backgroundColor: "{colors.neutral}"
    textColor: "{colors.tertiary}"
    typography: "{typography.label-md}"
  divider:
    backgroundColor: "{colors.outline-subtle}"
    textColor: "{colors.on-surface}"
    height: 1px
  metadata:
    backgroundColor: "{colors.surface-elevated}"
    textColor: "{colors.on-surface-subtle}"
    typography: "{typography.body-sm}"
```

- **Buttons** — primary (Glow) for the one main action per screen; secondary is outlined with `outline`; approve
  (Gold) exists only inside approval cards.
- **Approval card** — gold 1px border on `approval-surface`, title "Approval needed", the exact command in a
  `code-panel`, then Allow / Allow always / Deny.
- **Chat** — incoming bubbles on `surface-accented`, outgoing on `bubble-outgoing`; the corner nearest the sender
  is `rounded.sm`.
- **Divider** — 1px `outline-subtle` lines between header, sections and the fact strip.
- **Code panel** — every command block; copy button top right; optional tabs for Server / Modules.

## Do's and Don'ts

- Do keep gold for human decisions; don't use it as a decorative accent.
- Do show the product working (a real Telegram exchange) instead of abstract illustrations.
- Do use the brand images from `references/images/` as photographic material; don't add stock 3D or emoji.
- Do state limits honestly (Telegram and WebSocket, Docker Compose install); don't imply features Mercurius lacks.
- Don't use gradient washes on cards, drop shadows, all-caps eyebrows or numbered markers on non-sequential content.
- Don't animate sections on scroll; the hero sequence is the only motion on load.
