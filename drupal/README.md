# BDGate Payment Gateway for Drupal Commerce

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![Drupal](https://img.shields.io/badge/Drupal-9%2B-0678BE)](https://drupal.org)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your Drupal Commerce store.

---

## Requirements

- Drupal 9+
- Drupal Commerce 2.x
- PHP 8.0+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Copy the `bdgate_payment/` folder to your Drupal modules directory:

   ```
   /your-drupal-root/modules/custom/bdgate_payment/
   ```

2. Enable the module:

   ```bash
   drush en bdgate_payment
   # or via Drupal Admin → Extend → Enable
   ```

3. Go to **Commerce → Configuration → Payment Gateways**
4. Click **Add payment gateway** → select **BDGate**
5. Enter your **API Key** → **Save**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## File Structure

```
drupal/bdgate_payment/
├── bdgate_payment.info.yml             ← Module info
└── src/
    ├── Plugin/Commerce/PaymentGateway/
    │   └── BDGate.php                  ← Payment gateway plugin
    └── PluginForm/
        └── BDGateCheckoutForm.php      ← Checkout form
```

---

## How It Works

1. Customer selects BDGate at checkout
2. Drupal Commerce creates a BDGate checkout session via API
3. Customer is redirected to BDGate-hosted checkout
4. Customer pays via bKash / Nagad / Rocket
5. BDGate sends callback to your store
6. Order status updated to **Completed**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
