# BDGate Payment Gateway for FossBilling

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![FossBilling](https://img.shields.io/badge/FossBilling-0.5%2B-4E9A06)](https://fossbilling.org)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your FossBilling panel.

---

## Requirements

- FossBilling 0.5+
- PHP 8.0+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Copy `BDGate.php` to your FossBilling gateway directory:

   ```
   /your-fossbilling-root/library/Payment/Adapter/BDGate.php
   ```

2. Go to **FossBilling Admin → Configuration → Payment Gateways**
3. Find **BDGate** → click **Activate**
4. Enter your **API Key** → **Save**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## How It Works

1. Client clicks **Pay Now** on invoice
2. FossBilling calls BDGate API to create checkout session
3. Client is redirected to BDGate-hosted checkout
4. Client pays via bKash / Nagad / Rocket
5. BDGate sends callback to FossBilling
6. Invoice automatically marked as **Paid**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
