---
name: "RC3ID IT Work Hub"
description: "Clean, developer-first light workspace for RC3ID IT staff with dark-teal navigation, crisp white 12px cards, and flat-teal status & metric primitives."
---

## Overview

**RC3ID IT Work Hub** is the daily operational workspace for RC3ID's web programmer and IT staff, where tickets, releases, uptime checks, security findings, and IDP milestones live in one place—and where HR/supervisor KPI reports are automatically derived from real daily work rather than extra data entry.

The aesthetic is a **crisp developer tool** (inspired by Linear and GitHub Projects) rather than a heavy corporate BI dashboard: high information density balanced with generous whitespace, clear typographic hierarchy, and restrained color used strictly for navigation framing, primary actions, and semantic status signals.

## Colors

A light-mode-first palette anchored on cool slate-gray canvas (`#F6F8FA`), pure white (`#FFFFFF`) elevated cards, and deep/primary teal (`#0B3D39` sidebar, `#0F766E` primary actions). Status colors (`#16A34A` success, `#F59E0B` warning, `#DC2626` danger) are reserved strictly for status pills, indicator dots, and threshold alerts—never decorative chrome. Charts use flat teal shades with zero gradients.

```yaml
colors:
  sidebar-bg: "#0B3D39"
  on-sidebar: "#FFFFFF"
  sidebar-active: "#13524D"
  sidebar-muted: "#A7CBC7"
  success: "#12883E"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#A56A07"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  danger: "#DC2626"
  danger-container: "#FEE2E2"
  on-danger-container: "#7F1D1D"
  teal-900: "#0B3D39"
  teal-700: "#0F766E"
  teal-500: "#14B8A6"
  teal-300: "#5EEAD4"
  teal-100: "#CCFBF1"
  light:
    primary: "#0F766E"
    on-primary: "#FFFFFF"
    primary-container: "#E6F4F1"
    on-primary-container: "#0B3D39"
    background: "#F6F8FA"
    on-background: "#1F2937"
    surface: "#FFFFFF"
    on-surface: "#1F2937"
    surface-container-low: "#F6F8FA"
    surface-container: "#EEF2F5"
    surface-container-high: "#E5E7EB"
    on-surface-variant: "#6B7280"
    outline: "#6B7280"
    outline-variant: "#E5E7EB"
```

## Typography

**Inter** drives all interface headings, body copy, navigation labels, and tabular metrics (`tabular-nums`). **Source Code Pro** is used for ticket IDs (`TKT-104`), release versions (`v2.4`), Git tags, and timestamps so technical identifiers scan cleanly at a glance.

```yaml
typography:
  headline-lg:
    fontFamily: "Inter"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: -0.01em
  title-md:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.02em
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

A persistent **240px** dark-teal (`#0B3D39`) left sidebar anchors the application shell, paired with a compact top bar (app name, quick "New ticket" button, and current date) and a **24px** padded main workspace (`#F6F8FA`). Content grids use **16px** gaps so dense operational lists, Kanban columns, and 320px right-hand rails stay airy and scannable. On mobile viewports, the sidebar collapses behind a menu toggle and multi-column grids stack into a single column.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  page-padding: 24px
  sidebar-width: 240px
```

## Elevation & Depth

Surfaces rely on subtle contrast against `#F6F8FA`, crisp `1px` `#E5E7EB` hairline borders, and soft ambient shadows (`0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.03)`). No heavy drop shadows, no glassmorphism/backdrop-blur, and no gradient fills.

## Shapes

Cards and primary panels use a **12px** (`rounded-md`) radius; buttons, inputs, and interactive rows use **8px** (`rounded`); status pills and indicator dots use **full** (`rounded-full`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Interactions are crisp and immediate—hover states, checkbox toggles, and status transitions settle in `120ms` (`ease-out`) without bouncy or decorative motion. Respect `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Tone:** Direct, operational, and matter-of-fact. Emphasize that this is the staff member's own daily work tool—never use surveillance or monitoring-of-staff phrasing.
- **Capitalisation:** Sentence case for headings, buttons, and labels ("Active tickets", "Confirm day", "New ticket").
- **Numbers & Dates:** Use `tabular-nums` for all metrics, durations, and dates (`Tuesday, 22 Dec`, `4 days open`, `≤7 days`).
- **Status Signals:** Always render status as compact pills or 8px colored dots paired with a concise label.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

## Do's and Don'ts

- **Do** keep charts in flat teal shades (`#0F766E`, `#14B8A6`, `#5EEAD4`, `#CCFBF1`).
- **Don't** use gradients, neon accents, or heavy BI dashboard chrome.
- **Don't** add extra data-entry friction to work logs; emphasize auto-captured drafts that take under 2 minutes to confirm.
