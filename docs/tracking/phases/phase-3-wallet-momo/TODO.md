# Phase 3 - Vendor Wallet and Mobile Money

Goal: implement wallet top-up, transaction ledger, and admin wallet adjustments with auditability.

## To Do

- [x] Build vendor wallet top-up UI/API (amount + network + mobile number) with minimum amount validation (US-301).
- [x] Integrate Mobile Money initiation via Hubtel/Paystack gateway job (US-301).
- [x] Handle payment webhooks to confirm success/failure and update wallet atomically (US-301).
- [x] Persist transaction details (reference, amount, network, status, timestamp) (US-301).
- [x] Notify vendor on failed top-up with reason (US-301).
- [x] Build vendor wallet ledger view with running balance (US-302).
- [x] Add ledger filters by date range and transaction type (US-302).
- [x] Show current wallet balance prominently on dashboard (US-302).
- [x] Build admin manual credit/debit workflow with mandatory reason (US-303).
- [x] Record manual wallet entries as adjustment types and notify vendor (US-303).
- [x] Log admin adjustment actions in audit logs with admin ID and timestamp (US-303).
