# YSERF Database Migration Register (Reconciled — Phase 8)

- **Baseline Backup:** `database/backups/yserf-baseline-20261212.sql` (`53` tables, SHA-256 `56324911C1EC75DC696C4185823CDFD9BC06E54E1C43BF6386BC3D19F260C136`)
- **Current Live Database (`yserf`):** `70` InnoDB tables, `utf8mb4_unicode_ci`, `45` foreign keys, `0` orphan/duplicate records.

| Migration | Purpose | Status | Backup Ref |
|---|---|---|---|
| `001`–`009` | Initial schema, auth security, 14 roles/RBAC, ERP modules, CMS, registration tokens | **Applied & Verified** (`53` tables) | `yserf-baseline-20261212.sql` |
| `010_erp_phase3_academics_fees.sql` | Attendance sessions, fee heads, student fee accounts, installments | **Applied & Verified** | `yserf-baseline-20261212.sql` |
| `011_erp_phase4_research_events_awards.sql` | Research reviewers/reviews/versions, event sessions/feedback, award jury | **Applied & Verified** | `yserf-baseline-20261212.sql` |
| `012_erp_phase5_documents_consent_cms.sql` | Document verification logs, revisions, PDF path/hash, consent versioning | **Applied & Verified** | `yserf-baseline-20261212.sql` |
| `013_erp_phase6_razorpay_payments.sql` | Payment orders, transactions, webhooks, refunds, notification outbox hook | **Applied & Verified** (`70` total tables) | `yserf-baseline-20261212.sql` |
