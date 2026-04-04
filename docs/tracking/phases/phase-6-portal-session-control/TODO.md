# Phase 6 - Captive Portal and Session Control

Goal: deliver branded captive portal login, first-login timer behavior, MAC lock, and expiry enforcement.

## To Do

- [ ] Configure MikroTik captive redirect to custom HTTPS portal URL (US-601).
- [ ] Build responsive portal page with SSID label, voucher input, and QR scan option (US-601).
- [ ] Validate voucher login conditions (`exists`, `UNUSED`) in Laravel API (US-602).
- [ ] Authenticate valid voucher against RouterOS and activate access flow (US-602).
- [ ] Persist first-login timestamp, set voucher status to `ACTIVE`, and store locked MAC address (US-602).
- [ ] Show customer welcome page with package name and remaining time (US-602).
- [ ] Return clear errors for invalid/used vouchers (US-602).
- [ ] Support QR login URL pattern with prefilled voucher code query param (US-603).
- [ ] Set router uptime-limit from package duration at first login (US-604).
- [ ] Enforce continuous timer behavior regardless of disconnect/reconnect (US-604).
- [ ] Auto-expire and disable voucher/router user when time is exhausted (US-604).
- [ ] Show `voucher expired` message on reconnect attempts after expiry (US-604).
- [ ] Enforce single-device MAC lock; reject different MAC after first successful login (US-605).
- [ ] Allow original MAC reconnect within valid window (US-605).

