<?php
/**
 * BDGate Payment Gateway for FossBilling
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 */

class Payment_Adapter_BDGate implements FOSSBilling\InjectionAwareInterface {

    protected $di;

    public function setDi(\Pimple\Container $di): void { $this->di = $di; }
    public function getDi(): \Pimple\Container { return $this->di; }

    public static function getConfig(): array {
        return [
            'supports_one_time_payments' => true,
            'description'                => 'Accept bKash, Nagad, Rocket payments via BDGate.',
            'form'                       => [
                'api_key' => [
                    'text',
                    [
                        'label' => 'API Key',
                        'description' => 'Get from my.bdgate.net → Developers → API Keys (starts with bd_live_...)',
                    ],
                ],
            ],
        ];
    }

    public function getHtml($api_admin, $invoice_id, $subscription = false): string {
        $invoice = $api_admin->invoice_get(['id' => $invoice_id]);
        $action  = $this->di['config']['url'] . 'ipn.php?gateway=BDGate&invoice_id=' . $invoice_id;
        return '<form method="post" action="' . $action . '">'
             . '<button type="submit" class="btn btn-success">Pay via bKash / Nagad / Rocket</button></form>';
    }

    public function processTransaction($api_admin, $id, $data, $gateway_id): void {
        $invoice_id = $data['get']['invoice_id'] ?? 0;
        $invoice    = $api_admin->invoice_get(['id' => $invoice_id]);
        $config     = $api_admin->payment_gateway_get(['id' => $gateway_id]);
        $api_key    = $config['config']['api_key'] ?? '';

        if (!$api_key) throw new Exception('BDGate API key not configured.');

        $callback_url = $this->di['config']['url'] . 'ipn.php?gateway=BDGate&invoice_id=' . $invoice_id . '&confirm=1';

        $ch = curl_init('https://api.bdgate.net/api/v1/checkout');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount'         => (string) $invoice['total'],
                'currency'       => $invoice['currency'],
                'order_id'       => 'fb-inv-' . $invoice_id,
                'customer_email' => $invoice['buyer']['email'],
                'description'    => 'FossBilling Invoice #' . $invoice_id,
                'callback_url'   => $callback_url,
                'cancel_url'     => $this->di['config']['url'],
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => [
                'X-API-Key: ' . $api_key,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($code === 200 && !empty($result['checkout_url'])) {
            header('Location: ' . $result['checkout_url']);
            exit;
        }

        throw new Exception($result['error'] ?? 'BDGate API error.');
    }
}
