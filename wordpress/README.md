# BDGate Payment Gateway for WordPress

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759B)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Standalone **BDGate payment button** for WordPress — add a Pay with bKash/Nagad/Rocket button anywhere on your site using a shortcode. No WooCommerce required.

---

## Requirements

- WordPress 5.8+
- PHP 7.4+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Upload the `bdgate-wordpress/` folder to `/wp-content/plugins/`
2. Go to **WordPress Admin → Plugins** → Activate **BDGate Pay Button**
3. Go to **Settings → BDGate** → enter your **API Key** → **Save**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## Usage

Use the shortcode anywhere on your site:

```
[bdgate_pay amount="500" order_id="order-001" description="Donation" label="Pay Now"]
```

### Shortcode Parameters

| Parameter | Required | Description | Example |
|-----------|----------|-------------|---------|
| `amount` | Yes | Amount in BDT | `500` |
| `order_id` | Yes | Your unique order/reference ID | `order-001` |
| `description` | No | Payment description | `Service payment` |
| `label` | No | Button text (default: "Pay with BDGate") | `Pay Now` |

---

## How It Works

1. Visitor clicks the Pay button on your WordPress page
2. Plugin calls BDGate API to create a checkout session
3. Visitor is redirected to BDGate-hosted checkout
4. Visitor pays via bKash / Nagad / Rocket
5. After payment, visitor is redirected back to your site

---

## For WooCommerce Users

If you use WooCommerce, use the **[woocommerce/](../woocommerce/)** plugin instead — it provides deeper integration with order management.

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
