# Phase 1 - Foundation and Authentication

## Done

- [x] Session 1 baseline auth slice completed.
  - Date: 2026-04-04
  - Owner: Codex + user
  - Notes: Added role/status/wallet/PIN-ready user schema; implemented login/logout API with Sanctum token and 5-attempt/15-min limiter; added active-user and role middleware; added vendor dashboard summary endpoint; added JSON API error response standardization in exception handler; added feature tests for login and vendor dashboard flows.
- [x] Session 2 Phase 1 completion slice completed.
  - Date: 2026-04-04
  - Owner: Codex + user
  - Notes: Configured local MySQL (`communitywifi`, `communitywifi_test`) with root password; implemented Admin vendor onboarding API with validation and SMS notification hook; implemented suspend/reactivate API; added audit_logs entity + service with vendor status logging; implemented vendor PIN setup/update/verify flows with 3-fail lock for 10 minutes; enforced PIN setup before vendor dashboard access; set Sanctum token expiry to 30 minutes; added and passed 11 feature tests.
- [x] Session 3 login redirect and HTTP-only cookie behavior completed.
  - Date: 2026-04-04
  - Owner: Codex + user
  - Notes: Added login response role-based redirect target (`/admin/dashboard` or `/vendor/dashboard`), issued Sanctum token in HTTP-only `access_token` cookie, added cookie-to-bearer middleware for API requests, added dashboard routes, and expanded tests. Phase 1 checklist is now fully checked.
