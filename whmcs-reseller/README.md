# BDGate Payment Gateway for WHMCS Reseller

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![WHMCS](https://img.shields.io/badge/WHMCS-8.0%2B-FF6C37)](https://whmcs.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

BDGate gateway module for **WHMCS resellers** — allows your reseller clients to use BDGate as a payment method with separate API key management.

---

## Requirements

- WHMCS 8.0+ (reseller setup)
- PHP 7.4+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. **Upload the `modules` folder** to your WHMCS root  
   *(Merge — do NOT overwrite your existing `modules/` folder)*

   ```
   /your-whmcs-root/modules/gateways/bdgate_reseller.php
   /your-whmcs-root/modules/gateways/callback/bdgate_reseller.php
   ```

2. Log in to **WHMCS Admin Panel**
3. Go to **Setup → Payment Gateways → All Payment Gateways**
4. Find **BDGate Reseller** → click **Activate**
5. Enter your **API Key** → **Save Changes**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## File Structure

```
whmcs-reseller/
└── modules/
    └── gateways/
        ├── bdgate_reseller.php        ← Main gateway module
        └── callback/
            └── bdgate_reseller.php    ← Payment callback handler
```

---

## How It Works

1. Client clicks **Pay Now** on invoice
2. WHMCS calls BDGate API to create checkout session
3. Client is redirected to BDGate-hosted checkout
4. Client pays via bKash / Nagad / Rocket
5. BDGate confirms payment via callback
6. Invoice automatically marked as **Paid**

---

## Difference from Standard WHMCS Module

| Feature | whmcs | whmcs-reseller |
|---------|-------|----------------|
| Module name | `bdgate` | `bdgate_reseller` |
| Use case | Direct merchants | Reseller clients |
| API key source | Merchant's own | Reseller-provided |

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
