# BDGate Payment Gateway for Magento 2

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![Magento](https://img.shields.io/badge/Magento-2.4%2B-F26322)](https://magento.com)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your Magento 2 store.

---

## Requirements

- Magento 2.4+
- PHP 8.0+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Copy the module to your Magento installation:

   ```
   /your-magento-root/app/code/BDGate/Payment/
   ```

   The folder structure should be:

   ```
   app/code/BDGate/Payment/
   ├── Controller/Checkout/Redirect.php
   ├── Model/Payment/BDGate.php
   ├── etc/
   │   ├── config.xml
   │   └── module.xml
   └── registration.php
   ```

2. Run Magento setup commands:

   ```bash
   php bin/magento module:enable BDGate_Payment
   php bin/magento setup:upgrade
   php bin/magento cache:flush
   ```

3. Go to **Magento Admin → Stores → Configuration → Sales → Payment Methods**
4. Find **BDGate — bKash / Nagad / Rocket** → expand
5. Set **Enabled** to `Yes`, enter your **API Key** → **Save Config**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## How It Works

1. Customer selects BDGate at checkout
2. Magento creates a BDGate checkout session via API
3. Customer is redirected to BDGate-hosted checkout
4. Customer pays via bKash / Nagad / Rocket
5. BDGate sends callback to your store
6. Order status updated to **Processing**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
