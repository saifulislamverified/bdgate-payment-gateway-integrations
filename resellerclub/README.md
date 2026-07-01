# BDGate Payment Gateway for ResellerClub / LogicBoxes

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** payments in your ResellerClub (LogicBoxes) control panel using BDGate as a custom payment gateway.

---

## Requirements

- PHP 7.4+ hosting (to serve the gateway script)
- cURL extension enabled
- A [BDGate merchant account](https://my.bdgate.net) with an API key
- ResellerClub reseller account with gateway management access

---

## Setup

### Step 1 — Configure the script

Open `bdgate-resellerclub.php` and set your details at the top:

```php
define('BDGATE_API_KEY',    'bd_live_your_api_key_here');
define('AFTER_PAYMENT_URL', 'https://yourcontrolpanel.com/servlet/UserServlet?formaction=myaccount');
```

| Setting | Description |
|---------|-------------|
| `BDGATE_API_KEY` | Your API key from [my.bdgate.net](https://my.bdgate.net) → Settings → API Keys |
| `AFTER_PAYMENT_URL` | Where to redirect the customer after payment (your ResellerClub panel URL) |

### Step 2 — Upload the script

Upload `bdgate-resellerclub.php` to any PHP-enabled hosting:

```
# Option A — Use BDGate's own server (recommended, no hosting needed)
Gateway URL: https://my.bdgate.net/bdgate-resellerclub.php

# Option B — Upload to your own server
Gateway URL: https://yourdomain.com/bdgate-resellerclub.php
```

### Step 3 — Add in ResellerClub Admin

1. Log in to your **ResellerClub Admin Panel**
2. Go to **Settings → Payment Gateways → Add Custom Payment Gateway**
3. Fill in the details:

| Field | Value |
|-------|-------|
| Gateway Name | `BDGate (bKash / Nagad / Rocket)` |
| Gateway URL | `https://my.bdgate.net/bdgate-resellerclub.php` |

4. Click **Save** — done!

---

## How It Works

```
Customer clicks "Pay" on ResellerClub invoice
        ↓
ResellerClub sends invoice data to Gateway URL
        ↓
Script creates BDGate checkout session (POST /api/v1/checkout)
        ↓
Customer redirected to BDGate checkout page
        ↓
Customer pays via bKash / Nagad / Rocket
        ↓
Customer redirected back to AFTER_PAYMENT_URL
        ↓
Admin manually approves invoice in ResellerClub panel
```

> **Note:** ResellerClub does not support automatic invoice confirmation via callback. After payment, the admin must manually approve the invoice in the ResellerClub panel.

---

## Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys**
3. Click **Generate New Key**
4. Copy the key (starts with `bd_live_...`)

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
