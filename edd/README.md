# BDGate Payment Gateway for Easy Digital Downloads

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![EDD](https://img.shields.io/badge/EDD-3.0%2B-3F7D58)](https://easydigitaldownloads.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

Accept **bKash, Nagad, Rocket** and all Bangladeshi MFS payments in your Easy Digital Downloads store.

---

## Requirements

- WordPress 5.8+
- Easy Digital Downloads 3.0+
- PHP 7.4+
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

1. Upload the `edd/` folder to `/wp-content/plugins/`
2. Go to **WordPress Admin → Plugins** → Activate **BDGate for EDD**
3. Go to **Downloads → Settings → Gateways**
4. Enable **BDGate** and enter your **API Key**
5. **Save Changes**

### Getting Your API Key

1. Log in at **[my.bdgate.net](https://my.bdgate.net)**
2. Go to **Settings → API Keys → Generate New Key**
3. Copy the key (starts with `bd_live_...`)

---

## How It Works

1. Customer completes EDD checkout and selects BDGate
2. EDD calls BDGate API to create a checkout session
3. Customer is redirected to BDGate-hosted checkout
4. Customer pays via bKash / Nagad / Rocket
5. BDGate sends callback to your store
6. EDD order is automatically marked as **Complete**

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
