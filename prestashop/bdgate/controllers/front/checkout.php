<?php

class BdgateCheckoutModuleFrontController extends ModuleFrontController {

    public function postProcess() {
        $cart    = $this->context->cart;
        $order   = Order::getByCartId($cart->id);
        $apiKey  = Configuration::get('BDGATE_API_KEY');

        if (!$apiKey) {
            Tools::redirect('index.php?controller=order&step=1');
            return;
        }

        $customer = new Customer($cart->id_customer);
        $amount   = (string) $cart->getOrderTotal(true);
        $currency = new Currency($cart->id_currency);

        $callbackUrl = $this->context->link->getModuleLink('bdgate', 'callback', ['cart_id' => $cart->id]);

        $ch = curl_init('https://api.bdgate.net/api/v1/checkout');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount'         => $amount,
                'currency'       => $currency->iso_code,
                'order_id'       => 'ps-cart-' . $cart->id,
                'customer_name'  => $customer->firstname . ' ' . $customer->lastname,
                'customer_email' => $customer->email,
                'description'    => 'PrestaShop Order Cart #' . $cart->id,
                'callback_url'   => $callbackUrl,
                'cancel_url'     => $this->context->link->getPageLink('order'),
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => [
                'X-API-Key: ' . $apiKey,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);
        if ($code === 200 && !empty($data['checkout_url'])) {
            Tools::redirect($data['checkout_url']);
        } else {
            Tools::redirect('index.php?controller=order&step=1');
        }
    }
}
