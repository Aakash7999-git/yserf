# YSERF UI/UX Design Guide

## Brand Colour Tokens

Defined in [yserf-design-system.css](file:///C:/xampp/htdocs/YSERF/public/assets/css/yserf-design-system.css):

- **Navy (`#091324`, `#0f1e36`, `#1b2f52`)**: Institutional trust, headers, sidebar chrome, primary CTAs.
- **Gold (`#c9a227`, `#a67c10`)**: Achievement, awards, active menu border, official crest borders.
- **Green (`#15803d`, `#16a34a`)**: Social welfare, NGO progress, verified statuses.
- **Saffron (`#e07a16`, `#d97706`)**: Section eyebrows, energy and institutional identity accents.
- **Neutral Surfaces (`#f8fafc`, `#ffffff`, `#e2e8f0`)**: High-contrast readable workspace cards and tables.

## Typography

- **Primary UI & Body**: `Inter`, `system-ui`, `sans-serif`
- **Hindi / Devanagari**: `Noto Sans Devanagari` (UTF-8 / `utf8mb4_unicode_ci`)
- **Official Document Headings**: `Cinzel` and `Cormorant Garamond`

## Layouts & Reusable Components

- **Public Layout**: [resources/views/layouts/public.php](file:///C:/xampp/htdocs/YSERF/resources/views/layouts/public.php) — Sticky glass navbar, utility strip with EN/HI toggle, mobile off-canvas drawer, lightbox dialog, institutional footer.
- **Portal Layout**: [resources/views/layouts/portal.php](file:///C:/xampp/htdocs/YSERF/resources/views/layouts/portal.php) — Collapsible left sidebar, sticky breadcrumb header, workspace switcher badge, Chart.js & DataTables integration.
- **Shared Components**: [status-badge.php](file:///C:/xampp/htdocs/YSERF/resources/views/components/status-badge.php), [empty-state.php](file:///C:/xampp/htdocs/YSERF/resources/views/components/empty-state.php), toast stack (`window.yserfToast`), Bootstrap modals, Document Studio printable certificate frames (`cert-frame-gold`, `cert-frame-emerald`, `cert-frame-navy`).

## Responsive Breakpoints & Overflow Controls

- Desktop (`>= 1200px`): Fixed/collapsible left sidebar (`272px` expanded / `76px` collapsed).
- Tablet Landscape / Small Laptop (`992px–1199px`): Adapted sidebar width (`242px`) to preserve main workspace readability.
- Tablet Portrait & Mobile (`<= 991.98px`): Off-canvas sidebar drawer (`min(296px, 86vw)`) with backdrop, body scroll-lock, and auto-close on link selection.
- Small Mobile (`<= 575.98px`): Compact header controls keeping Logo, EN/HI toggle, **Donate Now**, and **Portal Login** visible without clipping or wrapping collisions.
- **Formatting & Text Protection**: `clamp()` fluid typography scale, `min-width: 0` on flex/grid containers, `overflow-wrap: anywhere` on cards/KPIs/tables, `.yserf-sticky-panel` (`z-index: 1010`) strictly below sticky header (`z-index: 1030`), and `overflow-x: clip` on root containers.
