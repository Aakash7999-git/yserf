# YSERF Image Asset Guide

## Organised Asset Directory

All public image assets live under `public/assets/images/` and are referenced via `App::asset()` (never hardcoded domain URLs or local machine paths):

- `logo/`: `yserf-crest.webp` (512x512 optimized from supplied official [logo.jpeg](file:///C:/xampp/htdocs/YSERF/public/assets/images/logo.jpeg))
- `hero/`: `education-banner.webp`
- `about/`: `foundation-library.webp`
- `backgrounds/`: `campus-backdrop.webp`
- `departments/`: `education.webp`, `research.webp`, `skill.webp`, `women-child.webp`, `health.webp`, `welfare.webp`, `environment.webp`, `rural.webp`, `awards.webp`, `digital.webp`
- `institutions/`: `media-network.webp`, `chapter54-labs.webp`, `agriculture-rural.webp`, `heritage-culture.webp`
- `courses/`: `it-classroom.webp`, `programming-lab.webp`, `design-studio.webp`, `skill-workshop.webp`, `office-management.webp`
- `research/`: `research-lab.webp`
- `events/`: `conference-fdp.webp`
- `ngo/`: `rural-literacy.webp`, `community-health.webp`, `green-india.webp`, `community-development.webp`
- `volunteers/`: `volunteer-hub.webp`
- `awards/`: `awards-ceremony.webp`
- `gallery/`: `classroom-session.webp`, `vocational-hub.webp`, `welfare-drive.webp`, `academic-symposium.webp`, `award-honour.webp`, `heritage-courtyard.webp`

## Governance Rules

- Below-the-fold images use `loading="lazy"` and descriptive `alt` text.
- No fabricated portraits of trustees, staff, students, or beneficiaries are stored or displayed.
- All 33 unique DB/template WebP image paths were verified present on disk by [tests/verify_platform.php](file:///C:/xampp/htdocs/YSERF/tests/verify_platform.php).
