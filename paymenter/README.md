# BDGate Payment Gateway for Paymenter

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![Paymenter](https://img.shields.io/badge/Paymenter-1.0%2B-6366F1)](https://paymenter.org)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your Paymenter billing panel.

---

## Requirements

- Paymenter 1.0+
- PHP 8.0+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Copy the `bdgate/` folder to Paymenter's gateways directory:

   ```
   /your-paymenter-root/app/Extensions/Gateways/bdgate/
   ```

2. Go to **Paymenter Admin → Settings → Payment Gateways**
3. Find **BDGate** → click **Enable**
4. Enter your **API Key** → **Save**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## How It Works

1. Client selects BDGate on invoice payment page
2. Paymenter creates a BDGate checkout session via API
3. Client is redirected to BDGate-hosted checkout
4. Client pays via bKash / Nagad / Rocket
5. BDGate callback confirms payment
6. Invoice automatically marked as **Paid**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
