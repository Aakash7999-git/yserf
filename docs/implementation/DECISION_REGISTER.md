# YSERF Decision Register (SRS Open Issues OI-01 to OI-17)

| ID | Topic | Status | Engineering Rule Until Confirmed |
|---|---|---|---|
| OI-01 | Final approved public content & bilingual translations | Pending | Use existing DB copy; mark unverified claims `TBC`. |
| OI-02 | Official logo & brand assets | Confirmed (Logo retained) | Use `assets/images/logo/yserf-crest.webp`. |
| OI-03 | Final departments, institutions & course catalog | Pending | Treat 13/73/80 as provisional DB records; editable in ERP. |
| OI-04 | Trustee/leadership names & public designations | Pending | Display only DB-active approved trustees. |
| OI-05 | Statutory registrations (12AB, 80G, CSR-1, Darpan, FCRA) | Pending | Keep `statutory_status = TBC`; **disable 80G claims/receipts**. |
| OI-06 | Academic/training authority & certificate wording | Pending | **Block degree/diploma issuance** in `api.php` & Document Studio. |
| OI-07 | Admission & student rules | Pending | Configurable statuses & numbering (`YSERF/YYYY/STU/XXXX`). |
| OI-08 | Fee, donation & refund policies | Pending | Server-validated amounts, authorized finance refunds only. |
| OI-09 | Razorpay merchant account (test/live keys, webhook secret) | Pending | Build full server-side integration using `.env` test-mode config. |
| OI-10 | Research/publication & DOI policy | Pending | **Disable automatic DOI generation**; record verified DOIs only. |
| OI-11 | Beneficiary privacy & safeguarding | Pending | Restrict beneficiary PII to authorized roles; mask in public/logs. |
| OI-12 | Document templates & authorized signatories | Pending | Configurable templates in Document Studio with approval gate. |
| OI-13 | Finance scope (operational register vs. full GL) | Confirmed (Initial Scope) | Implement operational income/expense register per SRS 8.12. |
| OI-14 | Hosting & domain | Pending | Keep portable Core PHP + MySQL `.env` architecture. |
| OI-15 | Historical data migration | Deferred | Out of scope until inventory & sign-off. |
| OI-16 | Future notifications (Email/SMS/WhatsApp/In-App) | Deferred | Build clean event-hook interface only (`notification_outbox`). |
| OI-17 | Support, SLA & commercial terms | Pending | Documented in handover package. |
