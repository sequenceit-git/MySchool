---
name: Lumina Academic
colors:
  surface: '#f8f9fa'
  surface-dim: '#d9dadb'
  surface-bright: '#f8f9fa'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f4f5'
  surface-container: '#edeeef'
  surface-container-high: '#e7e8e9'
  surface-container-highest: '#e1e3e4'
  on-surface: '#191c1d'
  on-surface-variant: '#414844'
  inverse-surface: '#2e3132'
  inverse-on-surface: '#f0f1f2'
  outline: '#717973'
  outline-variant: '#c1c8c2'
  surface-tint: '#3f6653'
  primary: '#012d1d'
  on-primary: '#ffffff'
  primary-container: '#1b4332'
  on-primary-container: '#86af99'
  inverse-primary: '#a5d0b9'
  secondary: '#116c4a'
  on-secondary: '#ffffff'
  secondary-container: '#a1f4c8'
  on-secondary-container: '#1b724f'
  tertiary: '#401b1b'
  on-tertiary: '#ffffff'
  tertiary-container: '#5a302f'
  on-tertiary-container: '#d29895'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#c1ecd4'
  primary-fixed-dim: '#a5d0b9'
  on-primary-fixed: '#002114'
  on-primary-fixed-variant: '#274e3d'
  secondary-fixed: '#a1f4c8'
  secondary-fixed-dim: '#86d7ad'
  on-secondary-fixed: '#002113'
  on-secondary-fixed-variant: '#005236'
  tertiary-fixed: '#ffdad8'
  tertiary-fixed-dim: '#f5b7b4'
  on-tertiary-fixed: '#331111'
  on-tertiary-fixed-variant: '#673a39'
  background: '#f8f9fa'
  on-background: '#191c1d'
  surface-variant: '#e1e3e4'
typography:
  headline-xl:
    fontFamily: Manrope
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Manrope
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Manrope
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Hanken Grotesk
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Hanken Grotesk
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Hanken Grotesk
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
  headline-lg-mobile:
    fontFamily: Manrope
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-padding: 24px
  gutter: 20px
  card-gap: 16px
  sidebar-width: 260px
---

## Brand & Style

The design system is engineered for the modern educational ecosystem, prioritizing clarity, institutional authority, and administrative efficiency. It transitions from a disparate dashboard to a unified, professional workspace that feels more like an enterprise tool and less like a legacy portal.

The visual style is **Corporate / Modern** with a subtle lean toward **Minimalism**. It utilizes a "Surface-on-Surface" approach where functional areas are clearly demarcated through light tonal shifts rather than heavy borders or high-intensity colors. The aesthetic evokes a sense of reliability and calm, essential for handling complex academic data. 

Key attributes include:
- **Professionalism:** High-density layouts that don't feel cluttered.
- **Harmony:** A disciplined color palette that replaces high-contrast blocks with semantic tonal variations.
- **Clarity:** Unmistakable hierarchy where data points are the focal point.

## Colors

The palette is anchored by a **Sophisticated Forest Green** (`#1B4332`), moving away from the previous brighter greens to a more academic, "Ivy League" tone. This primary color is used for the sidebar and critical branding elements to establish a solid foundation.

- **Semantic Cohesion:** Status cards no longer use dark, heavy backgrounds. Instead, they utilize a "soft-semantic" approach: light-tinted backgrounds (5-10% opacity) with high-contrast text and icons in the semantic color.
- **Analytics:** Charts and trend lines use the primary green for "positive/standard" data and the semantic set for comparative metrics (e.g., Absence in red, Leaves in a muted slate).
- **Surface Strategy:** The main workspace uses a light grey-green background to reduce eye strain, while active cards and data tables sit on pure white surfaces to pop visually.

## Typography

This design system uses a dual-font strategy to balance character with utility. **Manrope** provides a geometric, modern feel for headlines and dashboard titles. **Hanken Grotesk** is used for all functional data, tables, and body text due to its exceptional legibility at small sizes.

- **Data Emphasis:** Numerical values in status cards use the `headline-xl` style with tighter letter-spacing to appear more impactful.
- **Hierarchy:** Table headers use `label-md` with uppercase styling to clearly distinguish the structure from the content.
- **Coloration:** Primary text uses a deep slate-green (`#2D3436`) rather than pure black to maintain the professional atmosphere.

## Layout & Spacing

The layout follows a **Fluid Grid** model with a sidebar-main-content structure. 

- **The Dashboard Grid:** Uses a 12-column system. Status cards typically span 3 columns each on desktop, collapsing to 6 on tablet and 12 on mobile.
- **Spacial Rhythm:** A strict 8px base unit is used. Margins around the main content area are generous (24px) to create a "breathing room" effect that makes dense data tables feel less overwhelming.
- **Card Padding:** All cards use internal padding of 24px to ensure content does not feel cramped near edges.

## Elevation & Depth

Hierarchy is achieved through **Tonal Layers** and **Ambient Shadows**.

1.  **Level 0 (Background):** A light neutral wash (`#F4F7F5`).
2.  **Level 1 (Cards/Tables):** Pure white surfaces with a very soft, diffused shadow (Blur: 12px, Y: 4px, Color: 4% Black).
3.  **Level 2 (Dropdowns/Modals):** Higher elevation with a more pronounced shadow and a 1px border in a slightly darker neutral shade to define boundaries.

Avoid heavy dark shadows; the goal is for elements to feel like they are floating just above the surface, not heavily detached from it.

## Shapes

The design system adopts a **Rounded** (Level 2) corner language. This provides a approachable, modern feel that softens the "industrial" nature of a management dashboard.

- **Standard Elements:** 0.5rem (8px) for cards, input fields, and standard buttons.
- **Large Elements:** 1rem (16px) for major dashboard containers and featured modals.
- **Chips & Badges:** Use a pill-shaped (full-round) radius to distinguish them from interactive buttons.

## Components

- **Status Cards:** Abandon the solid dark backgrounds. Instead, use a white background with a colored top-border (primary/semantic) and a large, low-opacity icon in the top right corner.
- **Buttons:**
    - *Primary:* Solid Forest Green with white text.
    - *Secondary:* Ghost style with Primary-colored border and text.
    - *Action:* High-density icons within circular containers for table row actions (e.g., View, Edit).
- **Data Tables:** Remove vertical borders. Use 1px horizontal dividers. Alternating row colors (zebra striping) should be very subtle (2% opacity of primary green).
- **Navigation (Sidebar):** Use a high-contrast dark-mode appearance. Active states should be indicated by a subtle light-green background pill and a bolded font-weight.
- **Input Fields:** Outlined style with 1px border. Focus state should use a 2px Primary green border with a soft green glow (3px spread).