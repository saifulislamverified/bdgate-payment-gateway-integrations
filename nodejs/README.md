# BDGate Payment Gateway SDK for Node.js

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![Node.js](https://img.shields.io/badge/Node.js-14%2B-339933)](https://nodejs.org)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Official Node.js SDK for **BDGate** — integrate bKash, Nagad, Rocket and all Bangladeshi MFS payments into any Node.js application.

---

## Requirements

- Node.js 14+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

Copy the `nodejs/` folder into your project, then require it:

```js
const BDGate = require('./nodejs');
const bdgate = new BDGate('bd_live_your_api_key_here');
```

Or set via environment variable:

```js
const bdgate = new BDGate(process.env.BDGATE_API_KEY);
```

---

## Usage

### Create a Checkout Session

```js
const result = await bdgate.createCheckout({
  amount:         '500',
  currency:       'BDT',
  order_id:       'order-123',
  description:    'Payment for Order #123',
  customer_name:  'John Doe',
  customer_email: 'john@example.com',
  customer_phone: '01700000000',
  callback_url:   'https://yoursite.com/payment/callback',
  cancel_url:     'https://yoursite.com/checkout',
});

// Redirect customer to checkout
res.redirect(result.checkout_url);
// result.slug — save this to check status later
```

### Handle the Callback

```js
app.get('/payment/callback', (req, res) => {
  const { status, trx_id, order_id } = req.query;

  if (status === 'success') {
    // Mark order as paid in your database
    console.log('Payment confirmed! TxID:', trx_id);
    return res.redirect('/order/success');
  }
  res.redirect('/order/failed');
});
```

### Check Payment Status

```js
const checkout = await bdgate.getCheckout(slug);
// checkout.status => 'pending' | 'completed' | 'failed'
```

### Verify Your API Key

```js
const me = await bdgate.verify();
console.log(me.merchant.business_name);
```

---

## Express.js Full Example

```js
const express = require('express');
const BDGate  = require('./nodejs');

const app    = express();
const bdgate = new BDGate(process.env.BDGATE_API_KEY);

app.use(express.json());

// Create payment
app.post('/pay', async (req, res) => {
  try {
    const checkout = await bdgate.createCheckout({
      amount:      req.body.amount,
      order_id:    req.body.orderId,
      callback_url: `${process.env.APP_URL}/payment/callback`,
      cancel_url:   `${process.env.APP_URL}/checkout`,
    });
    res.json({ checkout_url: checkout.checkout_url });
  } catch (err) {
    res.status(400).json({ error: err.message });
  }
});

// Handle callback from BDGate
app.get('/payment/callback', async (req, res) => {
  const { status, trx_id, order_id } = req.query;
  if (status === 'success') {
    // Update your database
    return res.redirect('/success?trx=' + trx_id);
  }
  res.redirect('/failed');
});

app.listen(3000);
```

---

## API Reference

| Method | Description |
|--------|-------------|
| `createCheckout(params)` | Create a new checkout session, returns `{ checkout_url, slug }` |
| `getCheckout(slug)` | Get checkout status by slug |
| `verify()` | Verify API key and get merchant info |

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
