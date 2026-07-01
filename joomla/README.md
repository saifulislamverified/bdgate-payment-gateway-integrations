# BDGate Payment Gateway for Joomla VirtueMart

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![Joomla](https://img.shields.io/badge/Joomla-4.0%2B-1A3867)](https://joomla.org)
[![VirtueMart](https://img.shields.io/badge/VirtueMart-4.0%2B-F7941E)](https://virtuemart.net)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your Joomla VirtueMart store.

---

## Requirements

- Joomla 4.0+
- VirtueMart 4.0+
- PHP 7.4+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Copy the `plg_payment_bdgate/` folder to VirtueMart's payment plugins directory:

   ```
   /your-joomla-root/plugins/vmpayment/bdgate/
   ```

2. Go to **Joomla Admin → Extensions → Plugin Manager**
3. Search for **bdgate** → Enable the plugin

4. Go to **VirtueMart → Payment Methods → New**
5. Select **BDGate** as the payment method
6. Enter your **API Key** → **Save**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## File Structure

```
joomla/plg_payment_bdgate/
├── bdgate.php                  ← Main plugin file
└── bdgate.xml                  ← Plugin manifest
```

---

## How It Works

1. Customer selects BDGate at VirtueMart checkout
2. Plugin creates a BDGate checkout session via API
3. Customer is redirected to BDGate-hosted checkout
4. Customer pays via bKash / Nagad / Rocket
5. BDGate sends callback to your store
6. Order status updated to **Confirmed**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
