# YSERF Enterprise ERP — UI/UX Design System

Distinct from the editorial public website (`public-website.css`), the authenticated ERP uses a restrained, high-clarity enterprise software aesthetic.

---

## 1. Colour System

| Token | Hex | Usage |
|---|---|---|
| `--erp-primary` | `#172A45` | Sidebar, primary action buttons, active navigation states |
| `--erp-secondary` | `#27466A` | Hover states, secondary headers, focus rings |
| `--erp-bg` | `#F5F7FA` | Workspace canvas background |
| `--erp-surface` | `#FFFFFF` | Data tables, structured forms, panels |
| `--erp-border` | `#DCE2EA` | Hairline borders, table dividers, input borders |
| `--erp-text` | `#202B3C` | Primary body and table text |
| `--erp-muted` | `#667085` | Secondary labels, timestamps, helper text |
| `--erp-success` | `#166534` / `#DCFCE7` | Approved, Active, Issued, Captured |
| `--erp-warning` | `#92400E` / `#FEF3C7` | Pending, Clarification Required, Draft |
| `--erp-danger` | `#991B1B` / `#FEE2E2` | Revoked, Rejected, Suspended, Failed |

---

## 2. Typography
- **Font Family:** `Inter` (with `Source Sans 3` / system fallback and `Noto Sans Devanagari` for Hindi). No decorative serif/display fonts inside the ERP.
- **Scale:**
  - Page Title: `20px–22px` (`1.25rem–1.375rem`), weight `600`
  - Section Heading: `15px–16px` (`0.95rem–1rem`), weight `600`
  - Body / Table Cell: `13.5px–14px` (`0.84rem–0.875rem`), weight `400`
  - Table Header / Micro Label: `12px` (`0.75rem`), weight `600`

---

## 3. Component & Layout Standards
- **Shell:** Collapsible left sidebar (`256px` expanded, `68px` collapsed) + compact `56px` top bar (Breadcrumbs, Page Title, Language Toggle, User Role Badge / Switcher, Logout).
- **Tables:** Compact row height (`44px`), sticky table header, integrated search input, status/unit filters, server-backed pagination, and clear row action buttons.
- **Forms:** Left-aligned labels, inline validation messages, preserved input on validation error, confirmation modal for irreversible actions (revoke, suspend, reject, refund).
- **Anti-Patterns Avoided:** No oversized KPI hero cards, no gradient backgrounds, no decorative icons on every heading, no fake activity feeds, no excessive pill badges.
