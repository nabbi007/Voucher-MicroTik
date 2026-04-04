# Phase 4 - Voucher Purchase and Router Sync

Goal: enable atomic bulk voucher purchases with immediate RouterOS user creation and rollback safety.

## To Do

- [ ] Build package browsing view with live total-cost calculation by quantity (US-401).
- [ ] Show wallet balance and disable purchase when funds are insufficient (US-401).
- [ ] Implement purchase transaction wrapping wallet debit + voucher generation + router sync (US-402).
- [ ] Generate unique 12-character alphanumeric voucher codes (US-402).
- [ ] Call RouterOS `/rest/ip/hotspot/user` per voucher with mapped profile (US-402).
- [ ] Implement full rollback and vendor balance protection on any router/API failure (US-402).
- [ ] Show purchased vouchers in vendor dashboard within 5 seconds after success (US-402).
- [ ] Persist purchase reference in wallet ledger as `PURCHASE` transaction (US-402).
- [ ] Add router connectivity status card: `ONLINE`, `OFFLINE`, `DEGRADED` (US-403).
- [ ] Track and display last successful router API call timestamp (US-403).
- [ ] Add admin-triggered manual router connectivity test (US-403).
- [ ] Add scheduled router heartbeat check every 5 minutes with alerting (US-403).
- [ ] Build admin voucher-batch monitoring table with filters and drill-down to codes (US-404).

