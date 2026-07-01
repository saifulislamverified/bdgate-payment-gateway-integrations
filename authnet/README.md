# BDGate Authorize.Net Emulator

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Route payments through BDGate on platforms that natively support **Authorize.Net (AIM)** — without a direct BDGate integration.

---

## What Is This?

Many billing platforms (WHMCS, HostBill, Blesta, etc.) support Authorize.Net as a payment gateway. This emulator intercepts Authorize.Net-format POST requests from those platforms, translates them to BDGate API calls, and returns an Authorize.Net-compatible response.

**This means:** if your platform supports Authorize.Net, you can use BDGate without a native plugin.

---

## Requirements

- PHP 7.4+
- cURL extension enabled
- A [BDGate merchant account](https://my.bdgate.net) with an API key
- A platform that supports Authorize.Net (AIM) gateway

---

## Setup

### Step 1 — Configure the script

Open `bdgate-authnet-emulator.php` and set your API key:

```php
define('BDGATE_API_KEY', 'bd_live_your_api_key_here');
```

Or set it as an environment variable:

```bash
export BDGATE_API_KEY=bd_live_your_api_key_here
```

### Step 2 — Upload to your server

Upload `bdgate-authnet-emulator.php` to any PHP-enabled web server:

```
https://yourserver.com/bdgate-authnet-emulator.php
```

### Step 3 — Configure your platform

In your billing platform's Authorize.Net settings:

| Setting | Value |
|---------|-------|
| API Endpoint / Gateway URL | `https://yourserver.com/bdgate-authnet-emulator.php` |
| Login ID | `any_value` (not validated) |
| Transaction Key | `any_value` (not validated) |

---

## Supported Authorize.Net Fields

| Field | Mapped to BDGate |
|-------|-----------------|
| `x_amount` | amount |
| `x_email` | customer_email |
| `x_invoice_num` | order_id |
| `x_description` | description |
| `x_first_name` + `x_last_name` | customer_name |
| `x_phone` | customer_phone |
| `x_relay_url` | callback_url |

---

## How It Works

```
Platform sends Authorize.Net POST request to emulator
        ↓
Emulator translates request → calls BDGate API
        ↓
BDGate creates checkout session
        ↓
Emulator returns Authorize.Net-format response with checkout URL
        ↓
Customer redirected to BDGate checkout
        ↓
Customer pays via bKash / Nagad / Rocket
```

---

## Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
