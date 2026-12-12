# Phase 08 — Performance & Scalability Observations

1. **Indexes:** Core lookup columns (`serial_number`, `email`, `submission_ref`, `razorpay_order_id`, `razorpay_payment_id`, `webhook_event_id`, `session_date`) are indexed with `UNIQUE` or `INDEX` constraints.
2. **Transactions & Locking:** Atomic serial allocation (`SerialAllocator::next`), admission approval, payment verification, and webhook capture use `InnoDB` transactions and `FOR UPDATE` / `INSERT IGNORE` idempotency.
3. **Pagination:** ERP tables use DataTables pagination (`pageLength: 15`) and `LIMIT` clauses on activity/audit logs (`LIMIT 8`–`50`) to prevent unbounded payloads.
4. **PDF Generation:** Dompdf renders single-document A4 PDFs into `storage/documents/` and caches `pdf_path` + `pdf_sha256` on `documents` so subsequent downloads stream directly from disk without re-rendering.
