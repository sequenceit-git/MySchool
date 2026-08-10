---
name: Lumina Professional
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#434655'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#737686'
  outline-variant: '#c3c6d7'
  surface-tint: '#0053db'
  primary: '#004ac6'
  on-primary: '#ffffff'
  primary-container: '#2563eb'
  on-primary-container: '#eeefff'
  inverse-primary: '#b4c5ff'
  secondary: '#4648d4'
  on-secondary: '#ffffff'
  secondary-container: '#6063ee'
  on-secondary-container: '#fffbff'
  tertiary: '#6a1edb'
  on-tertiary: '#ffffff'
  tertiary-container: '#8343f4'
  on-tertiary-container: '#f7edff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe1ff'
  primary-fixed-dim: '#b4c5ff'
  on-primary-fixed: '#00174b'
  on-primary-fixed-variant: '#003ea8'
  secondary-fixed: '#e1e0ff'
  secondary-fixed-dim: '#c0c1ff'
  on-secondary-fixed: '#07006c'
  on-secondary-fixed-variant: '#2f2ebe'
  tertiary-fixed: '#eaddff'
  tertiary-fixed-dim: '#d2bbff'
  on-tertiary-fixed: '#25005a'
  on-tertiary-fixed-variant: '#5a00c6'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  display-lg:
    fontFamily: Manrope
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
  headline-md:
    fontFamily: Manrope
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Manrope
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Manrope
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Manrope
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-lg:
    fontFamily: Manrope
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
  label-sm:
    fontFamily: Manrope
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
  headline-sm-mobile:
    fontFamily: Manrope
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 24px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  container-max-width: 1440px
  gutter: 24px
  margin-x: 32px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 24px
---

## Brand & Style

This design system is built for the modern enterprise, specifically targeting high-growth SaaS and financial platforms where clarity and trust are paramount. The aesthetic is rooted in **Corporate Modernism** with a focus on high-clarity information density and a calming, professional atmosphere.

The personality is reliable yet approachable, achieved through a blend of "airbound" whitespace and soft, pastel accents that reduce cognitive load. The UI evokes a sense of organized efficiency, utilizing subtle depth and a clean, light-themed palette to ensure the user feels in control of complex data.

## Colors

The color strategy relies on a foundational "White-Plus" approach. The background is a crisp, cool neutral, while the primary accent is a vibrant, high-energy blue used sparingly for interaction points and critical branding.

A key differentiator of the design system is the use of **Soft-Chroma Status Blocks**. Instead of harsh semantic colors, we use highly desaturated, pastel-toned backgrounds paired with high-contrast text for status indicators (e.g., green for paid, red for unpaid). This allows the dashboard to remain visually quiet even when populated with multiple status badges.

## Typography

The design system utilizes **Manrope** for its entire type scale. This geometric sans-serif offers the perfect balance between modern tech-forwardness and professional readability. 

Headlines use a tighter tracking and heavier weights to anchor content blocks. Body text is set with generous line heights to ensure long-form data tables and reports remain legible. For mobile environments, headline sizes are scaled down to preserve vertical space while maintaining the same weight hierarchy found on desktop.

## Layout & Spacing

This design system employs a **Fluid-Fixed Hybrid Grid**. The main sidebar remains fixed at 260px, while the main content area utilizes a 12-column fluid grid. 

Margins and gutters are generous (24px - 32px) to create an "airy" dashboard feel that prevents information overload. Components within cards should follow an 8px base grid for internal padding and vertical stacking, ensuring a consistent rhythm across varied data widgets.

## Elevation & Depth

Visual hierarchy is established through **Tonal Layering** and ultra-soft ambient shadows. 

1.  **Level 0 (Base):** The main background uses the lightest neutral tint (#F8FAFC).
2.  **Level 1 (Cards):** Primary containers are pure white (#FFFFFF) with a very subtle, light-blue-tinted shadow (0px 4px 20px rgba(37, 99, 235, 0.04)).
3.  **Level 2 (Modals/Popovers):** Floating elements use a more defined shadow with a slight increase in blur to suggest height.

The design system avoids heavy borders; instead, it uses color shifts and depth to separate functional areas.

## Shapes

The shape language is defined as **Refined-Rounded**. A base radius of 8px (0.5rem) is applied to most standard components like buttons and input fields. Larger containers and dashboard cards use a more pronounced 16px (1rem) radius to soften the overall appearance of the interface. This curvature helps the "Lumina Professional" aesthetic feel modern and accessible without losing its corporate authority.

## Components

### Buttons
Primary buttons use the vibrant blue fill with white text. Secondary buttons are ghost-style with a thin neutral border. All buttons feature an 8px corner radius and medium-weight labels.

### Cards
Cards are the primary building block. They must be white, use a 16px radius, and include internal padding of 24px. Header titles within cards should be consistently styled with `label-lg` in a dark navy or primary blue.

### Chips & Badges
Status badges use the **Soft-Chroma** style: a very pale background (success, error, etc.) with high-contrast text. They are pill-shaped (full radius) to distinguish them from interactive buttons.

### Input Fields
Inputs are minimal with a light gray border that transitions to the primary blue on focus. Use `body-md` for placeholder text.

### Progress Bars
Data visualization bars should use rounded ends and the soft status color palette. The background track of the progress bar should be a very light gray (#F1F5F9).