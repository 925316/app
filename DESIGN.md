# Design System — Command Surface SaaS

Dark-first operational product UI. **Keep the indigo-on-near-black palette.** Change structure, hierarchy, and density — not just card order.

## Direction

- **Tone**: Product control plane (Linear / Vercel ops), not dashboard widgets collage
- **Default**: dark; light via same tokens
- **Brand**: single indigo-violet chromatic accent
- **Surfaces**: luminance stack only
- **Motion**: 150–200ms ease-out

## Color (unchanged)

### Dark
- page `8 9 10` · alt `15 16 17` · card `25 26 27` · muted `32 33 35` · elevated `28 29 31`
- text `247 248 248` / `208 214 224` / `138 143 152`
- border `35 37 42` / `62 62 68`
- brand `113 112 255` · hover `130 143 255` · soft `36 38 72`
- success / warning / danger as today

### Light
Near-white canvas, white cards, cool gray ink, brand `94 106 210`.

## Typography

- UI: Inter 400/500/600
- Mono: system mono
- Page title: 1.25–1.5rem / 600 / -0.03em
- Section: 0.9375rem / 600
- Meta / kicker: 0.6875–0.75rem, tracking 0.06em, muted (use sparingly — not every block)

## Radius & layout

- sm 0.375 · md 0.5 · lg 0.625 · xl 0.75
- content max 90rem · sidebar 15rem / 4rem · header 3.25rem
- content padding tighter: 1–1.5rem vertical rhythm

## Information architecture (the real redesign)

### App shell
1. **Sidebar** = product rail: brand mark, compact nav (active = soft brand fill + 2px left rail), account dock
2. **Header** = single title line + optional meta + **page actions** (primary CTA lives here, not in a second toolbar)
3. **Main** = one workspace plane — no nested “card inside card inside card”

### List / index pages (`ops-page`)
```
[ metrics strip — 4 inline figures, hairline dividers, no icon tiles ]
[ ops-workspace — single bordered surface ]
    [ ops-bar — search + filters + secondary actions in one dense row ]
    [ table — full bleed inside plane, sticky thead, scan density ]
    [ pagination foot ]
```

### Dashboard (`ops-page`)
```
[ metrics strip ]
[ signal chips row — text metrics, not mini-cards with icons ]
[ split: activity list | health list ]
[ infra grid ]
```

### Forbidden patterns (this redesign kills them)
- Duplicate titles (header H1 + body H2 saying the same thing)
- Large icon+value stat tiles on every list page
- Boxed “Filter X” section with its own heading and icon
- Left vertical KPI rail
- Nested `card-shell` wrapping another full toolbar+table card
- Uppercase military kickers on every panel

## Components

| Piece | Behavior |
|-------|----------|
| Metric strip | Number dominant, label under/right; 1px dividers; no colored icon boxes |
| Ops bar | Inline form controls, 2.25–2.5rem controls, submit as primary sm |
| Table | Hairline rows, muted thead, row hover only, action as quiet link/button |
| Sidebar link | 2.25rem height, 0.8125rem label |
| Buttons | Primary solid brand; secondary hairline; no ALL CAPS |

## Do not

Multi-glow, paper grids, serif display, decorative gradient bars on tables, restyling only without structure change.
