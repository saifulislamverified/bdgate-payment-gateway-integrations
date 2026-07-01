# BDGate Payment Gateway for OpenCart

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![OpenCart](https://img.shields.io/badge/OpenCart-3.0%2B-23AADF)](https://opencart.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your OpenCart store.

---

## Requirements

- OpenCart 3.0+
- PHP 7.4+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Upload the contents of the `upload/` folder to your OpenCart root  
   *(Merge — do NOT overwrite your existing files)*

   ```
   /your-opencart-root/admin/controller/extension/payment/bdgate.php
   /your-opencart-root/admin/view/template/extension/payment/bdgate.twig
   /your-opencart-root/catalog/controller/extension/payment/bdgate.php
   ```

2. Go to **OpenCart Admin → Extensions → Extensions**
3. Select **Payments** from the extension type dropdown
4. Find **BDGate** → click **Install**
5. Click **Edit** → enter your **API Key** → **Save**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## File Structure

```
opencart/upload/
├── admin/
│   ├── controller/extension/payment/bdgate.php
│   └── view/template/extension/payment/bdgate.twig
└── catalog/
    └── controller/extension/payment/bdgate.php
```

---

## How It Works

1. Customer selects BDGate at checkout
2. OpenCart creates a BDGate checkout session via API
3. Customer is redirected to BDGate-hosted checkout
4. Customer pays via bKash / Nagad / Rocket
5. BDGate sends callback to your store
6. Order is automatically updated to **Processing**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
