# BDGate Payment Gateway for PrestaShop

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![PrestaShop](https://img.shields.io/badge/PrestaShop-1.7%2B-DF0067)](https://prestashop.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your PrestaShop store.

---

## Requirements

- PrestaShop 1.7+
- PHP 7.4+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Upload the `bdgate/` folder to `/modules/` in your PrestaShop root

   ```
   /your-prestashop-root/modules/bdgate/
   ```

2. Go to **PrestaShop Admin → Modules → Module Manager**
3. Search for **BDGate** → click **Install**
4. Click **Configure** → enter your **API Key** → **Save**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## File Structure

```
prestashop/bdgate/
├── bdgate.php                       ← Main module file
└── controllers/front/
    ├── checkout.php                 ← Redirects to BDGate checkout
    └── callback.php                 ← Handles payment callback
```

---

## How It Works

1. Customer selects BDGate at checkout
2. PrestaShop redirects to BDGate checkout page
3. Customer pays via bKash / Nagad / Rocket
4. BDGate sends callback to confirm payment
5. Order status updated to **Payment Accepted**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
