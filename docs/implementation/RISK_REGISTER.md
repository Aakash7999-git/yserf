# YSERF Risk Register

| ID | Risk | Impact | Mitigation | Status |
|---|---|---|---|---|
| R-01 | Unverified 80G receipt wording in `routes/api.php` | Legal/compliance exposure | Replace `"80G Donation Receipt"` with general donation receipt; gate 80G behind verified config flag. | Addressing in Phase 1 |
| R-02 | Missing record-level IDOR scoping in `PortalController` | Cross-department / cross-student data exposure | Centralize `AccessPolicy` and enforce unit/owner `WHERE` clauses on all queries & mutations. | Addressing in Phase 1 |
| R-03 | Lack of Razorpay server-side signature & webhook verification | Payment spoofing / duplicate receipts | Implement dedicated `RazorpayIntegration` + idempotent `payment_webhooks` + `payment_orders`. | Addressing in Phase 6 |
| R-04 | Lack of rate limiting on public forms | Spam / automated DB flooding | Add server-side IP + session rate limiter in `Security.php` / `routes/api.php`. | Addressing in Phase 1 |
| R-05 | Missing PDF/QR libraries in `composer.json` | No real PDF document generation | Evaluate and install PHP 8.3 compatible PDF & QR packages in Phase 5. | Addressing in Phase 5 |
