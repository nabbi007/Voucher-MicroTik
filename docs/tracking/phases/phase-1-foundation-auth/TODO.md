# Phase 1 - Foundation and Authentication

Goal: deliver secure Admin/Vendor auth, vendor onboarding, suspension controls, and PIN security.

## To Do

- [x] Implement Admin login endpoint with Sanctum token issuance (US-101).
- [x] Add login rate limiting (5 attempts / 15 minutes) for Admin and Vendor auth (US-101, US-104).
- [ ] Redirect authenticated Admin users to dashboard with secure session handling (US-101).
- [x] Build Admin vendor-creation flow (name, phone, email, temporary password) with full validation (US-102).
- [x] Enforce unique vendor email and phone constraints (US-102).
- [x] Initialize vendor status as `ACTIVE` and wallet balance as `0.00` on creation (US-102).
- [x] Send vendor onboarding notification by SMS or email with initial credentials (US-102).
- [x] Build vendor status toggle (`ACTIVE` <-> `SUSPENDED`) in Admin panel (US-103).
- [x] Block suspended vendors with `403` on protected API calls (US-103, US-104).
- [x] Log admin vendor-status actions in audit logs (US-103).
- [x] Implement Vendor login and dashboard landing summary (wallet + voucher overview) (US-104).
- [x] Enforce session timeout after 30 minutes of inactivity (US-104).
- [x] Enforce first-login PIN setup (4-6 digits) before dashboard access (US-105).
- [x] Store vendor PIN as bcrypt hash only (US-105).
- [x] Require current PIN verification before PIN update (US-105).
- [x] Lock voucher reveal for 10 minutes after 3 wrong PIN attempts (US-105).
