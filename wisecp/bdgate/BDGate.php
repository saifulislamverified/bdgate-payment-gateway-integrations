<?php
/**
 * BDGate Payment Gateway for WiseCCP
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 */

class BDGate {

    public $name     = 'BDGate';
    public $version  = '1.0.0';
    public $author   = 'BDGate';

    private $config;

    public function __construct($config) {
        $this->config = $config;
    }

    public function config(): array {
        return [
            'api_key' => [
                'label'       => 'API Key',
                'type'        => 'input',
                'placeholder' => 'bd_live_...',
                'description' => 'Get from my.bdgate.net → Developers → API Keys',
            ],
        ];
    }

    public function pay(array $order): array {
        $apiKey = $this->config['api_key'] ?? '';
        if (empty($apiKey)) {
            return ['error' => 'BDGate API key not configured.'];
        }

        $callbackUrl = Functions::url('gateways/callback/bdgate') . '?order_id=' . $order['id'];

        $ch = curl_init('https://api.bdgate.net/api/v1/checkout');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount'         => (string) $order['total'],
                'currency'       => $order['currency'],
                'order_id'       => 'wcp-' . $order['id'],
                'customer_name'  => $order['client']['name'],
                'customer_email' => $order['client']['email'],
                'description'    => 'WiseCCP Order #' . $order['id'],
                'callback_url'   => $callbackUrl,
                'cancel_url'     => Functions::url('clientarea/invoices'),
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
            return ['redirect' => $data['checkout_url']];
        }

        return ['error' => $data['error'] ?? 'BDGate API error.'];
    }

    public function callback(array $data): array {
        $orderId = $data['get']['order_id'] ?? 0;
        $status  = $data['get']['status'] ?? '';
        $trxId   = $data['get']['trx_id'] ?? '';

        if ($status === 'success' && $trxId) {
            return ['order_id' => $orderId, 'status' => 'success', 'transaction_id' => $trxId];
        }

        return ['order_id' => $orderId, 'status' => 'failed'];
    }
}
