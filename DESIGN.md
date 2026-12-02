---
name: Indotechnology — Plerouse Editorial Contrast
description: High-contrast editorial landing system pairing warm paper grids, deep navy index blocks, soft sky offer sections, and a slide-over Midtrans checkout drawer.
colors:
  atelier-blue: "#0057e0"
  atelier-blue-hover: "#0047b8"
  soft-sky: "#dbeafe"
  soft-cyan: "#bae6fd"
  soft-lime: "#d9f99d"
  emerald-text: "#047857"
  emerald-tint: "#ecfdf5"
  emerald-border: "#a7f3d0"
  paper-canvas: "#f8f8f5"
  surface-white: "#ffffff"
  ink-navy: "#0b1727"
  navy-soft: "#13233a"
  ink-slate: "#475569"
  ink-subtle: "#526075"
  border-hairline: "#e2e8f0"
  border-control: "#cbd5e1"
typography:
  display:
    fontFamily: "Sora, system-ui, sans-serif"
    fontSize: "clamp(2.15rem, 4.8vw, 4.1rem)"
    fontWeight: 500
    lineHeight: 1.08
    letterSpacing: "-0.035em"
  headline:
    fontFamily: "Sora, system-ui, sans-serif"
    fontSize: "clamp(1.75rem, 3.1vw, 2.65rem)"
    fontWeight: 500
    lineHeight: 1.14
    letterSpacing: "-0.03em"
  title:
    fontFamily: "Sora, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.35
    letterSpacing: "-0.01em"
  body:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.625
    letterSpacing: "0em"
  label:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 700
    lineHeight: 1.25
    letterSpacing: "0em"
  mono:
    fontFamily: "JetBrains Mono, monospace"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.4
    letterSpacing: "0em"
rounded:
  sm: "8px"
  md: "12px"
  lg: "16px"
  tile: "20px"
  card: "22px"
  bonus: "24px"
  container: "26px"
  pill: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  2xl: "48px"
  3xl: "64px"
  section: "96px"
components:
  button-primary-navy:
    backgroundColor: "{colors.ink-navy}"
    textColor: "{colors.surface-white}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "8px 20px"
  button-primary-navy-hover:
    backgroundColor: "{colors.atelier-blue}"
  button-primary-blue:
    backgroundColor: "{colors.atelier-blue}"
    textColor: "{colors.surface-white}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "12px 20px"
  button-primary-blue-hover:
    backgroundColor: "{colors.atelier-blue-hover}"
  button-lime-cta:
    backgroundColor: "{colors.soft-lime}"
    textColor: "{colors.ink-navy}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "14px 28px"
  button-lime-cta-hover:
    backgroundColor: "{colors.surface-white}"
  button-outlined:
    backgroundColor: "{colors.surface-white}"
    textColor: "{colors.ink-navy}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "10px 20px"
  pill-badge-lime:
    backgroundColor: "{colors.soft-lime}"
    textColor: "{colors.ink-navy}"
    typography: "{typography.mono}"
    rounded: "{rounded.pill}"
    padding: "4px 14px"
  pill-badge-cyan:
    backgroundColor: "{colors.soft-cyan}"
    textColor: "{colors.ink-navy}"
    typography: "{typography.mono}"
    rounded: "{rounded.pill}"
    padding: "4px 14px"
  card-offer-navy:
    backgroundColor: "{colors.ink-navy}"
    textColor: "{colors.surface-white}"
    rounded: "{rounded.container}"
    padding: "36px"
  drawer-panel:
    backgroundColor: "{colors.surface-white}"
    textColor: "{colors.ink-navy}"
    width: "448px"
    padding: "24px"
---

# Design System: Indotechnology — Plerouse Editorial Contrast

## Overview

Scratch 1 is an editorial landing page for HRD Starterpack. Its layout pairs a warm paper canvas and faceless 2D line art with a navy index and footer and a blue offer band. The illustrated Indonesian HR professionals wear office blouses or button-up shirts. Women wear jilbabs, and one of the two men wears rectangular glasses. The buyer can read the package contents, compare the three prices, and open a side panel to try checkout or look up a sample order.

The design takes cues from Plerouse's use of inline portraits, typography, asymmetry, and modular composition. Indotechnology uses its own product copy, artwork, palette, and payment flow.

## Color

| Role | Value |
| --- | --- |
| Paper and header | `#f8f7ef` |
| Lower half of light sections | `#ffffff` |
| Text on light surfaces | `#0b1727` |
| Index, footer, and primary price card | `#101b24` |
| Offer band | `#c7d5ff` |
| Primary landing-page CTA and portrait caption | `#bae6fd` |
| Selected index, status chips, and accent dots | `#d9f99d` |
| Checkout submit and focus on light surfaces | `#0057e0` |

The grid lines end midway down the light sections. The warm hero illustration and the proof tiles cross that line. Cooler office illustrations balance the warm terracotta hero and the index companion illustration.

## Type and proportions

- Use Manrope 500 for hero, index rows, the offer question, and the proof statement. Use Manrope 800 for price, file count, and footer lettering. Keep Sora in the existing checkout display styles.
- The hero headline holds two lines on desktop and adapts to narrow screens. Its dot pill and circular portraits sit on the same reading line as the copy.
- Keep the offer headline narrow. Position the arrow separately at the upper right, then align the file count and portrait cluster with the bottom of the prices.
- Scale the `HRD Kit.` wordmark with its container. The labels sit at three different positions around the letters.
- Use tabular numerals for the index marker, price, and file count. Keep the current price larger than the comparisons.

## Layout and controls

- The hero frame uses a 4:3 illustration stage, a dark action row, and a rotated backing panel. Three labels share the footer's lime, paper, and cyan palette. On narrow screens, the labels anchor to the illustration edges and leave the order button clear. The capability strip bridges the hero and the dark index.
- The index uses a large number at the left, four interactive titles, a low portrait on the right, and a separated detail row with a companion portrait.
- The proof grid uses two editorial portraits and two graphics. It flows from four columns to two and gives captions enough vertical space at narrow widths.
- The open checkout drawer traps focus, returns focus at dismissal, and supports keyboard navigation in both tabs. The order and lookup paths simulate transactions within Scratch 1.

## Motion

The hero signal pops into place, pulses twice across its three dots, then settles. The hero labels appear in sequence around the portrait. As the visitor scrolls, the index and proof portraits settle inside their frames, the offer portraits form their cluster, and the price comparison strikes draw in. The proof statement types on its existing lines with a caret. The footer wordmark fades in and its labels pop in one by one. The complete proof heading stays available to assistive technology throughout. Reduced motion and a failed GSAP load both show the settled content immediately.

The scoped styles are in `theme_01/editorial.css`. The [landing specification](docs/hrd-landing-plerouse-spec.md) records the asset prompts and page composition.
