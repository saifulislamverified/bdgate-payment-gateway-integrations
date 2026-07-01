# BDGate Payment Gateway for Shopify

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![Shopify](https://img.shields.io/badge/Shopify-App-96BF48)](https://shopify.com)
[![Node.js](https://img.shields.io/badge/Node.js-14%2B-339933)](https://nodejs.org)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Integrate **bKash, Nagad, Rocket** payments into your Shopify store via a BDGate-powered Shopify App backend.

---

> **Important:** Shopify does not allow third-party payment gateways in Bangladesh through standard Shopify Payments. This integration works via a **redirect-based approach using a Shopify App** with a Node.js backend.

---

## Requirements

- A Shopify App (public or custom) with **order write permissions**
- Node.js 14+ backend to handle API calls securely
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## How It Works

```
Customer clicks "Pay with bKash / Nagad / Rocket"
        ↓
Shopify App backend calls BDGate API (POST /api/v1/checkout)
        ↓
Customer redirected to BDGate-hosted checkout
        ↓
Customer pays via bKash / Nagad / Rocket
        ↓
BDGate sends callback to your App backend
        ↓
Backend marks Shopify order as paid (via Shopify Admin API)
```

---

## Setup

### Step 1 — Configure your environment

```env
BDGATE_API_KEY=bd_live_your_api_key_here
SHOPIFY_ACCESS_TOKEN=your_shopify_admin_api_token
SHOPIFY_STORE_DOMAIN=yourstore.myshopify.com
APP_URL=https://your-app-backend.com
```

### Step 2 — Integrate the helper

Copy `bdgate-checkout.js` into your Shopify App backend:

```js
const { createBDGateCheckout } = require('./bdgate-checkout');

// Create payment when customer initiates checkout
app.post('/create-bdgate-payment', async (req, res) => {
  const { order } = req.body;

  try {
    const checkoutUrl = await createBDGateCheckout(
      process.env.BDGATE_API_KEY,
      {
        amount:       order.total_price,
        order_id:     String(order.id),
        customer_name: order.customer.first_name + ' ' + order.customer.last_name,
        callback_url: `${process.env.APP_URL}/bdgate/callback?order_id=${order.id}`,
        cancel_url:   `https://${process.env.SHOPIFY_STORE_DOMAIN}/checkout`,
      }
    );
    res.json({ checkout_url: checkoutUrl });
  } catch (err) {
    res.status(400).json({ error: err.message });
  }
});

// Handle BDGate callback
app.get('/bdgate/callback', async (req, res) => {
  const { status, trx_id, order_id } = req.query;

  if (status === 'success') {
    // Mark Shopify order as paid via Admin API
    // ... your Shopify Admin API call here
    return res.redirect(`https://${process.env.SHOPIFY_STORE_DOMAIN}/orders/${order_id}`);
  }

  res.redirect(`https://${process.env.SHOPIFY_STORE_DOMAIN}/checkout`);
});
```

### Step 3 — Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
