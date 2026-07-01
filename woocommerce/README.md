# BDGate Payment Gateway for WooCommerce

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-6.0%2B-96588A)](https://woocommerce.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket, Upay** and all major Bangladeshi MFS payments directly in your WooCommerce store via BDGate.

---

## Requirements

- WordPress 5.8+
- WooCommerce 6.0+
- PHP 7.4+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

### Option A — Upload via WordPress Admin (Recommended)

1. Download the latest release ZIP from [my.bdgate.net](https://my.bdgate.net) → **Plugins**
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**
3. Choose the ZIP file → **Install Now** → **Activate**

### Option B — Manual Upload via FTP / File Manager

1. Upload the `bdgate-woocommerce` folder to `/wp-content/plugins/`
2. Go to **WordPress Admin → Plugins** → find **BDGate Payment Gateway** → **Activate**

---

## Configuration

1. Go to **WooCommerce → Settings → Payments**
2. Find **BDGate — bKash / Nagad / Rocket** → click **Manage**
3. Enable the gateway and fill in your **API Key**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys**
3. Click **Generate New Key**
4. Copy the key (starts with `bd_live_...`) and paste it into WooCommerce settings
5. **Save changes**

---

## How It Works

```
Customer clicks "Place Order"
        ↓
WooCommerce calls BDGate API  (POST /api/v1/checkout)
        ↓
Customer redirected to BDGate checkout
        ↓
Customer pays via bKash / Nagad / Rocket
        ↓
BDGate sends callback to your store
        ↓
Order automatically marked as "Processing"
```

---

## File Structure

```
bdgate-woocommerce/
├── bdgate-payment-gateway.php   ← Main plugin file
└── includes/
    └── ...                      ← Helper classes
```

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Gateway not visible at checkout | Make sure the plugin is activated and enabled in WooCommerce → Payments |
| "Invalid API Key" error | Regenerate your key at my.bdgate.net → Settings → API Keys |
| Payment not received | Check your callback URL is accessible from the internet |
| HTTP 403 on checkout | Add your domain to my.bdgate.net → Settings → Allowed Domains |

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
