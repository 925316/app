# DESIGN.md - "Signal Console" Design Language

Single source of truth for the site-wide visual redesign.
Every layout, component, and page MUST conform to this spec.
This REPLACES the previous "Command Surface SaaS / indigo" direction.

## Concept

This is a licensing / device / session operations console. The design
language is **industrial utilitarian ops console**: precise, dense,
confident. Think mission-control instrumentation panel, not generic
SaaS dashboard. The one memorable trait: **monospaced telemetry data on
a phosphor-accented dark canvas**.

## Typography

Load via Bunny Fonts CDN (replace existing Inter links everywhere):

- UI/body: `IBM Plex Sans` (400/500/600/700)
- Data/display: `IBM Plex Mono` (400/500/600)

Rules:
- ALL machine data uses IBM Plex Mono: license keys, HWIDs, IPs, MACs,
  timestamps, log bodies, metric values, table IDs, version strings,
  changelog/code blocks.
- Headings: IBM Plex Sans 600/700, tight tracking (-0.02em).
- Body base 14px inside app shell (data-dense product), 16px on
  guest/auth pages and welcome landing.
- Column headers in tables: 11px mono uppercase, letter-spacing 0.08em.

## Color

Dark-first. Values live as CSS custom properties in
`resources/css/modules/tokens.css`, consumed by Tailwind via
`<alpha-value>` semantic scales (`brand/surface/ink/line`). Keep that
architecture; change the VALUES.

### Dark theme (default)

| Token | Value | Usage |
|---|---|---|
| surface | #0C0F0D | app background (near-black, faint green cast) |
| surface-raised | #121613 | cards, sidebar, modals |
| surface-overlay | #171C18 | hover states, table row hover |
| line | #232B25 | 1px hairline borders |
| ink | #E8EDE9 | primary text |
| ink-dim | #8A9690 | secondary text |
| brand | #5BE49B | phosphor green accent |
| brand-deep | #2FBF71 | brand hover / gradient end |
| warn | #F5B84D | amber warnings |
| danger | #F26D6D | destructive |

### Light theme

| Token | Value | Usage |
|---|---|---|
| surface | #F4F6F3 | app background (cool paper) |
| surface-raised | #FFFFFF | cards |
| line | #DFE5DF | hairlines |
| ink | #17201A | text |
| brand | #1F9D61 | darker green for contrast on light |

Rules:
- Accent used SPARINGLY but decisively: active nav indicator, primary
  button, focus rings, positive/live metrics. Never tint large surfaces
  green except the welcome hero band.
- Status semantics consistent everywhere: green = valid/active/online,
  amber = expiring/pending/degraded, red = revoked/blocked/error,
  neutral gray = inactive/expired.
- NO indigo/purple anywhere. Migrate all legacy `primary.*` / `cool.*`
  usages to semantic tokens, then remove those palettes from
  tailwind.config.js.

## Geometry & Depth

- Radius: controls 6px, cards/modals 10px, badges full pill.
- 1px hairline borders (`line`) are the primary separation device;
  shadows only for elevated layers (dropdown/modal), soft low-opacity.
- Signature texture: subtle horizontal scanline pattern (CSS repeating
  linear gradient at ~3% opacity) allowed ONLY on: welcome hero band,
  auth card backdrop, admin dashboard health strip. Nowhere else.
- Focus: 2px brand ring, 2px offset, always keyboard-visible.

## Information Architecture

Keep these structural principles (they were correct):

- App shell: fixed sidebar (240px) + scrollable content column,
  max-width container. Header = single title line (slot `header`) +
  right-aligned `actions`; `subheader` slot for filter bar directly
  under header separated by hairline.
- Index pages: `[ metrics strip ] -> [ ops-workspace: single bordered
  surface containing search/filter row + full-bleed table + pagination
  foot ]`. No card-inside-card nesting.
- Dashboard: metrics strip -> split activity/health lists -> infra grid.

Forbidden patterns:
- Duplicate titles (header H1 + body H2 saying the same thing)
- Large icon+value stat tiles; use inline metric figures instead
- Boxed "Filter X" sections with own heading/icon
- Nested card wrapping another toolbar+table card

## Components

Rewrite these blade components (keep public API / props / slots
compatible so pages keep compiling):

- Buttons (primary/secondary/danger): solid brand fill primary;
  hairline-outline ghost secondary; danger red outline that fills on
  hover. Height 36px. No ALL CAPS.
- Table: sticky header, mono uppercase column labels, hairline row
  separators, zebra OFF, row hover raises surface. Keep empty-state
  icon+message pattern.
- status-badge: pill, dot indicator + label, tinted bg at ~12% opacity
  of its semantic color.
- ops-metric: value IBM Plex Mono 22-24px, label 11px uppercase dim,
  optional delta slot in semantic color.
- Inputs: filled surface fields, hairline border, brand focus ring;
  mono font for identifier-type inputs. Keep input-with-icon API.
- Sidebar: raised surface, section labels 11px uppercase mono dim;
  active item = 2px brand left-edge indicator + subtle tinted bg.
  Keep Alpine collapse/overlay behavior.
- Modals: raised surface, hairline border, backdrop dim 60% + blur 4px.
- Pagination: compact mono numerals in hairline boxes.
- Auth (guest layout / auth-card / auth-header): centered card on
  textured backdrop, logo top, generous whitespace.

## Motion

- CSS-only: 150ms ease-out for color/background/border; 200ms for
  transform.
- ONE orchestrated page-load moment per page TYPE (not per page):
  staggered fade+rise (12px, 40ms steps) applied to dashboard KPI
  strip, first 10 table rows, auth card. Shared CSS keyframe utility.
- Respect `prefers-reduced-motion`: disable staggers/transforms.

## Welcome landing

Dark hero regardless of theme, oversized mono headline, keep the
signal-board visual but restyle to the new palette.

## Dead Code Removal (do first)

Delete entirely (zero references confirmed):
- resources/views/layouts/app-topnav.blade.php
- resources/views/layouts/navigation.blade.php
- app/View/Components/AppLayout.php
- resources/views/components/nav-link.blade.php
- resources/views/components/responsive-nav-link.blade.php
- resources/views/components/dropdown.blade.php
- resources/views/components/dropdown-link.blade.php
- resources/views/components/modal-confirm.blade.php

---

# V2 SKELETON - "Conventional Console" (industry-standard structure)

The V1 pass preserved the original information architecture. V2 replaces
the skeleton itself, following the conventions of Stripe / Linear /
Vercel / GitHub consoles and licensing platforms (Keygen, Cryptlex,
LicenseSpring). Visual tokens/typography from the sections above are
unchanged and remain binding.

REJECTED AND BANNED (previous "Command Deck" experiment): live clocks,
pulsing/ambient LEDs, decorative ring gauges, asymmetric art-directed
grids, master-detail split views. Color is reserved for state signals
(green = success, red = failure); never decorative.

## 1. App shell

- **Standard sidebar (~240px, fixed left)**: logo + product name top;
  text nav items (icon + label, one per module: dashboard, accounts,
  licenses, devices, packages, sessions, logs, signing keys) grouped
  under small mono uppercase section labels; active item = subtle brand
  tint background + brand-colored icon/text, NO LED bars.
  Bottom cluster: theme toggle, language, avatar, logout.
  Below lg: sidebar hides behind a menu button in the topbar
  (slide-over drawer).
- **Topbar (h-14, top of content area)**: left = page title (from the
  header slot) or breadcrumb; right = global search input (static
  placeholder, no fake Cmd-K), notification bell placeholder optional,
  user chip. No clock, no status LED.
- The old slots (header/subheader/actions) MUST keep working: header
  slot renders as the topbar/page title; actions slot renders at the
  page level below the topbar, right-aligned.

## 2. List pages (licenses and all resources)

- Full-width data table, NOT split view. Toolbar anatomy:
  `[filter chips/selects + search input] --flex spacer-- [secondary btn] [+ New primary btn]`.
- Standard license columns: key (mono, truncated, copy button),
  status badge, product/package, customer/user, seats used/max,
  expires_at, last_used_at - ONLY columns backed by real data.
- Row click navigates to the full detail page. Pagination = compact
  mono numerals (V1 pagination component unchanged).

## 3. Detail pages (pattern: Keygen portal)

- Header block: title + meta info LEFT, action buttons RIGHT on the
  same row (e.g. Suspend / Extend / Revoke for a license).
- Below: key block with copy button -> attributes as a definition
  list / two-column KV table -> related sub-tables (devices,
  activations) if such data exists -> activity log if it exists.
- Only real data; do not invent sections without backing queries.

## 4. Dashboard (three-section convention)

- Section 1: KPI stat card row (grid-cols-2 lg:grid-cols-4), each card
  = muted label + large tabular-nums value (+ small period-comparison
  or delta where computable). Candidates: total licenses, active
  licenses, activations/devices count, expiring soon (30d) - adapt to
  stats actually available in the view.
- Section 2: simple chart or compact table of recent items.
- Section 3: recent activity table (time + who + what + resource).
- Regular aligned grid throughout; generous whitespace; density via
  typography, not color or gimmicks. user-panel keeps a simplified
  variant of the same three sections.

## Constraints

- Visual tokens, radii, motion, and component specs from V1 remain
  binding. This section only replaces structure.
- All existing routes, form actions, authorization checks stay intact.
- Tests must keep passing; update assertions that reference replaced
  markup (e.g. rail/clock/LED classes, split-view partial contract)
  to the new anatomy.
