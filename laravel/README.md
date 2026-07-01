# BDGate Payment Gateway for Laravel

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](.)
[![Laravel](https://img.shields.io/badge/Laravel-9.0%2B-FF2D20)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](../LICENSE)

BDGate Laravel package — integrate **bKash, Nagad, Rocket** and all Bangladeshi MFS payments into any Laravel application.

---

## Requirements

- Laravel 9.0+
- PHP 8.0+
- cURL extension enabled
- A [BDGate merchant account](https://my.bdgate.net) with an API key

---

## Installation

### Step 1 — Add the package to your project

Copy the `laravel/` folder into your Laravel project root, then add it as a local path repository in `composer.json`:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "./laravel"
        }
    ],
    "require": {
        "bdgate/laravel": "*"
    }
}
```

Then run:

```bash
composer update
```

### Step 2 — Add your API key to `.env`

```env
BDGATE_API_KEY=bd_live_your_api_key_here
```

### Step 3 — Publish config (optional)

```bash
php artisan vendor:publish --tag=bdgate-config
```

This creates `config/bdgate.php` where you can configure advanced options.

---

## Usage

### Create a Checkout Session

```php
use BDGate\Laravel\BDGate;

$bdgate = app(BDGate::class);

$result = $bdgate->createCheckout([
    'amount'         => '500',
    'currency'       => 'BDT',
    'order_id'       => 'order-' . $order->id,
    'description'    => 'Payment for Order #' . $order->id,
    'customer_name'  => $user->name,
    'customer_email' => $user->email,
    'customer_phone' => $user->phone,
    'callback_url'   => route('bdgate.callback'),
    'cancel_url'     => route('checkout'),
]);

return redirect($result['checkout_url']);
```

### Handle the Callback

```php
// routes/web.php
Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('bdgate.callback');

// PaymentController.php
public function callback(Request $request)
{
    $status  = $request->query('status');   // 'success' | 'failed' | 'cancelled'
    $trxId   = $request->query('trx_id');
    $orderId = $request->query('order_id');

    if ($status === 'success') {
        // Mark order as paid
        Order::where('id', $orderId)->update(['status' => 'paid', 'trx_id' => $trxId]);
        return redirect()->route('order.success', $orderId);
    }

    return redirect()->route('order.failed');
}
```

### Check Payment Status

```php
$checkout = $bdgate->getCheckout($slug);
// $checkout['status'] => 'pending' | 'completed' | 'failed'
```

### Verify Your API Key

```php
$me = $bdgate->verify();
// $me['merchant']['business_name']
```

---

## Configuration

After publishing, edit `config/bdgate.php`:

```php
return [
    'api_key'  => env('BDGATE_API_KEY', ''),
    'base_url' => env('BDGATE_API_URL', 'https://api.bdgate.net/api/v1'),
    'timeout'  => 30,
];
```

---

## Support

| Channel | Details |
|---------|---------|
| 📧 Email | support@bdgate.net |
| 💬 WhatsApp | [+880 1719 570794](https://wa.me/8801719570794) |
| 📖 Docs | [docs.bdgate.net](https://docs.bdgate.net) |
