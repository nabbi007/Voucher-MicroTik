# Phase 2 - Voucher Package Management

Goal: enable Admin to define, update, and analyze voucher packages mapped to MikroTik profiles.

## To Do

- [ ] Create package management CRUD for Admin (US-201, US-202).
- [ ] Validate required package fields: name, duration_minutes, wholesale_price, mikrotik_profile (US-201).
- [ ] Support optional fields: data_cap_mb, download_mbps, upload_mbps (US-201).
- [ ] Save new packages as `ACTIVE` by default and expose immediately to vendor store (US-201).
- [ ] Reject duplicate package names (US-201).
- [ ] Implement package edit without affecting existing sold vouchers (US-202).
- [ ] Implement package deactivation and hide deactivated packages from vendor store (US-202).
- [ ] Show warning when deactivating a package with `UNUSED` or `ACTIVE` vouchers (US-202).
- [ ] Add package analytics table: total sold and total revenue (US-203).
- [ ] Add package filters by status and date range (US-203).

