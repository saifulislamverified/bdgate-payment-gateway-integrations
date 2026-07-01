# BDGate Payment Gateway — Official Integrations

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![API](https://img.shields.io/badge/API-api.bdgate.net-3b82f6)](https://api.bdgate.net)
[![Docs](https://img.shields.io/badge/Docs-docs.bdgate.net-green)](https://docs.bdgate.net)
[![Support](https://img.shields.io/badge/WhatsApp-%2B880%201719%20570794-25D366)](https://wa.me/8801719570794)

Official payment gateway plugins and SDKs for **BDGate** — Accept bKash, Nagad, Rocket, Upay and all major Bangladeshi MFS payments on any platform.

---

## Available Integrations

| Plugin | Platform | Version | Requirements |
|--------|----------|---------|-------------|
| [woocommerce/](woocommerce/) | WooCommerce / WordPress | 1.0.0 | WooCommerce 6.0+, PHP 7.4+ |
| [whmcs/](whmcs/) | WHMCS Billing | 1.1.0 | WHMCS 8.0+, PHP 7.4+ |
| [whmcs-reseller/](whmcs-reseller/) | WHMCS Reseller Add-on | 1.0.0 | WHMCS 8.0+, PHP 7.4+ |
| [laravel/](laravel/) | Laravel Framework | 1.0.0 | Laravel 9+, PHP 8.0+ |
| [nodejs/](nodejs/) | Node.js SDK | 1.0.0 | Node.js 14+ |
| [edd/](edd/) | Easy Digital Downloads | 1.0.0 | EDD 3.0+, PHP 7.4+ |
| [opencart/](opencart/) | OpenCart | 1.0.0 | OpenCart 3.0+ |
| [prestashop/](prestashop/) | PrestaShop | 1.0.0 | PrestaShop 1.7+ |
| [fossbilling/](fossbilling/) | FossBilling | 1.0.0 | FossBilling 0.5+ |
| [paymenter/](paymenter/) | Paymenter | 1.0.0 | Paymenter 1.0+ |
| [wisecp/](wisecp/) | WiseCCP | 1.0.0 | WiseCCP 6.0+ |
| [magento/](magento/) | Magento 2 | 1.0.0 | Magento 2.4+, PHP 8.0+ |
| [shopify/](shopify/) | Shopify | 1.0.0 | Shopify App + Node.js backend |
| [wordpress/](wordpress/) | WordPress (standalone) | 1.0.0 | WordPress 5.8+, PHP 7.4+ |
| [drupal/](drupal/) | Drupal Commerce | 1.0.0 | Drupal 9+, Commerce 2.x |
| [joomla/](joomla/) | Joomla VirtueMart | 1.0.0 | Joomla 4+, VirtueMart 4.0+ |
| [authnet/](authnet/) | Authorize.Net Emulator | 1.0.0 | PHP 7.4+ |
| [resellerclub/](resellerclub/) | ResellerClub / LogicBoxes | 1.0.0 | PHP 7.4+ |

---

## Quick Start

### 1. Get Your API Key

1. Sign in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys**
3. Click **Generate New Key**
4. Copy the key — it starts with `bd_live_...`

### 2. Install the Integration

Pick the plugin for your platform from the table above and follow the `README.md` inside that folder.

### 3. How It Works

```
Your Platform  →  BDGate API  →  BDGate Checkout  →  Customer pays
                                                         ↓
Your Platform  ←  Callback URL  ←  Payment Confirmed
```

Every integration follows the same flow:
1. Your platform calls `POST https://api.bdgate.net/api/v1/checkout` with order details
2. BDGate returns a `checkout_url`
3. Customer is redirected to the BDGate-hosted checkout page
4. Customer pays via bKash / Nagad / Rocket / Upay
5. BDGate sends a callback to your `callback_url` with payment status
6. Your platform marks the order as paid

---

## API Reference

**Base URL:** `https://api.bdgate.net/api/v1`

**Authentication:** `X-API-Key: bd_live_YOUR_KEY`

### Create Checkout

```http
POST /api/v1/checkout
Content-Type: application/json
X-API-Key: bd_live_YOUR_KEY

{
  "amount": "500",
  "currency": "BDT",
  "order_id": "ORD-001",
  "description": "Order #001",
  "customer_name": "John Doe",
  "customer_email": "john@example.com",
  "customer_phone": "01700000000",
  "callback_url": "https://yoursite.com/payment/callback",
  "cancel_url": "https://yoursite.com/checkout"
}
```

**Response:**
```json
{
  "checkout_url": "https://my.bdgate.net/pay/abc123",
  "slug": "abc123",
  "status": "pending"
}
```

Full API documentation: **[docs.bdgate.net](https://docs.bdgate.net)**

---

## Supported Payment Methods

| Method | Type |
|--------|------|
| bKash Personal | MFS |
| bKash Merchant | MFS API |
| Nagad Personal | MFS |
| Nagad Merchant | MFS API |
| Rocket | MFS |
| Upay | MFS |
| DBBL Mobile Banking | MFS |
| Dutch-Bangla Bank | Card / MFS |

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Documentation | [docs.bdgate.net](https://docs.bdgate.net) |
| 🌐 Website | [bdgate.net](https://bdgate.net) |
| 👤 Merchant Panel | [my.bdgate.net](https://my.bdgate.net) |

---

## License

MIT License — see [LICENSE](LICENSE) for details.

Copyright © 2024 [BDGate](https://bdgate.net)
