# FunPay Prototype — Catalog & Wallet

This build adds:
- Product catalog (listings) with public catalog page and API
- User registration/login, personal dashboard (account)
- Wallet with deposit (mock) and withdrawal requests to user's payout details (requisites)
- Payout info management (save user's payout details)
- Simple withdrawal flow: creates a pending withdraw transaction and logs payout requests to storage/payouts.log

Run locally:
1. Copy `.env.example` -> `.env`
2. Start server: `php -S localhost:8000 -t public`
3. Visit `/install` once to create DB and seed admin (admin@example.com / adminpass)
4. Register a user at `/register`, then use `/account` for dashboard and wallet actions.

Note: Prototype only. For production, integrate real payment providers and secure handling of payouts and sensitive data.
