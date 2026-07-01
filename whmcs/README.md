# BDGate Payment Gateway for WHMCS

[![Version](https://img.shields.io/badge/version-1.1.0-blue)](.)
[![WHMCS](https://img.shields.io/badge/WHMCS-8.0%2B-FF6C37)](https://whmcs.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your WHMCS billing panel. Invoices are automatically marked as paid after successful payment.

---

## Requirements

- WHMCS 8.0+
- PHP 7.4+
- cURL extension enabled
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. **Upload the `modules` folder** to your WHMCS root directory  
   *(Merge — do NOT overwrite your existing `modules/` folder)*

   ```
   /your-whmcs-root/modules/gateways/bdgate.php
   /your-whmcs-root/modules/gateways/callback/bdgate.php
   ```

2. Log in to **WHMCS Admin Panel**

3. Go to **Setup → Apps & Integrations → Payments**  
   *(or Setup → Payment Gateways → All Payment Gateways on older versions)*

4. Find **BDGate — bKash / Nagad / Rocket** → click **Activate**

5. Enter your **API Key** → **Save Changes**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys**
3. Click **Generate New Key**
4. Copy the key (starts with `bd_live_...`)

---

## File Structure

```
whmcs/
└── modules/
    └── gateways/
        ├── bdgate.php          ← Main gateway module
        └── callback/
            └── bdgate.php      ← Payment callback handler
```

---

## How It Works

```
Client clicks "Pay Now" on invoice
        ↓
WHMCS calls BDGate API  (POST /api/v1/checkout)
        ↓
Client redirected to BDGate checkout page
        ↓
Client pays via bKash / Nagad / Rocket
        ↓
BDGate sends callback to WHMCS callback URL
        ↓
Invoice automatically marked as "Paid"
```

---

## Troubleshooting

| Error | Cause | Fix |
|-------|-------|-----|
| "Could not connect to BDGate" | Wrong API key or network issue | Verify your API key at my.bdgate.net |
| HTTP 401 Unauthorized | API key invalid or inactive | Generate a new key at my.bdgate.net → Settings → API Keys |
| HTTP 403 Forbidden | WHMCS domain not in allowed list | Add your domain at my.bdgate.net → Settings → Allowed Domains |
| Invoice not marked paid | Callback URL blocked by firewall | Ensure `https://api.bdgate.net` is reachable from your server |

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
