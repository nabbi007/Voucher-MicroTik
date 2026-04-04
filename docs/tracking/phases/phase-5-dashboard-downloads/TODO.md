# Phase 5 - Vendor Dashboard and Voucher Downloads

Goal: provide secure vendor voucher viewing, PIN-based reveal, and printable QR-enabled card exports.

## To Do

- [ ] Build voucher listing with codes masked by default (US-501).
- [ ] Expose non-sensitive fields without PIN (status, package, purchase date, filters) (US-501).
- [ ] Implement one-time-per-session PIN verification to reveal visible voucher codes (US-502).
- [ ] Keep revealed state until refresh/session timeout (US-502).
- [ ] Lock reveal for 10 minutes after 3 incorrect PIN attempts and show countdown (US-502).
- [ ] Log each reveal action in audit log (US-502).
- [ ] Build single voucher card PDF (A6 portrait) with SSID, code, QR, package details, instructions (US-503).
- [ ] Encode QR with portal URL containing prefilled voucher code query parameter (US-503).
- [ ] Require successful PIN verification before single download (US-503).
- [ ] Build bulk selection flow with checkbox and select-all controls (US-504).
- [ ] Build bulk PDF export (6 cards per A4 page) and queue generation for large batches (US-504).
- [ ] Enforce export target for up to 200 vouchers in under 30 seconds (US-504).
- [ ] Generate bulk file names using `vouchers_{vendor_id}_{date}.pdf` format (US-504).
- [ ] Require successful PIN verification before bulk download (US-504).
- [ ] Add filters: status, package, purchase date range, active filter tags, result count (US-505).

