<?php

class ControllerExtensionPaymentBdgate extends Controller {

    public function index() {
        $data['button_confirm'] = $this->language->get('button_confirm');
        $data['action'] = $this->url->link('extension/payment/bdgate/checkout', '', true);
        return $this->load->view('extension/payment/bdgate', $data);
    }

    public function checkout() {
        $this->load->model('checkout/order');
        $order_info = $this->model_checkout_order->getOrder($this->session->data['order_id']);
        if (!$order_info) {
            $this->response->redirect($this->url->link('checkout/checkout', '', true));
            return;
        }

        $api_key = $this->config->get('payment_bdgate_api_key');
        if (empty($api_key)) {
            $this->response->redirect($this->url->link('checkout/checkout', '', true));
            return;
        }

        $callback_url = HTTPS_SERVER . 'index.php?route=extension/payment/bdgate/callback&order_id=' . $order_info['order_id'];

        $payload = json_encode([
            'amount'         => (string) $order_info['total'],
            'currency'       => $order_info['currency_code'],
            'order_id'       => (string) $order_info['order_id'],
            'customer_name'  => $order_info['firstname'] . ' ' . $order_info['lastname'],
            'customer_email' => $order_info['email'],
            'customer_phone' => $order_info['telephone'],
            'description'    => 'OpenCart Order #' . $order_info['order_id'],
            'callback_url'   => $callback_url,
            'cancel_url'     => HTTPS_SERVER . 'index.php?route=checkout/checkout',
        ]);

        $ch = curl_init('https://api.bdgate.net/api/v1/checkout');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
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

        $data = json_decode($response, true);
        if ($code === 200 && !empty($data['checkout_url'])) {
            $this->response->redirect($data['checkout_url']);
        } else {
            $this->session->data['error'] = isset($data['error']) ? $data['error'] : 'BDGate payment error.';
            $this->response->redirect($this->url->link('checkout/checkout', '', true));
        }
    }

    public function callback() {
        $order_id = isset($this->request->get['order_id']) ? (int)$this->request->get['order_id'] : 0;
        $status   = isset($this->request->get['status']) ? $this->request->get['status'] : '';
        $trx_id   = isset($this->request->get['trx_id']) ? $this->request->get['trx_id'] : '';

        if (!$order_id) die('Invalid order');

        $this->load->model('checkout/order');

        if ($status === 'success' && $trx_id) {
            $this->model_checkout_order->addOrderHistory($order_id, 5, 'BDGate payment confirmed. TrxID: ' . $trx_id, true);
            $this->response->redirect($this->url->link('checkout/success', '', true));
        } else {
            $this->model_checkout_order->addOrderHistory($order_id, 10, 'BDGate payment failed or cancelled.', false);
            $this->response->redirect($this->url->link('checkout/checkout', '', true));
        }
    }
}
