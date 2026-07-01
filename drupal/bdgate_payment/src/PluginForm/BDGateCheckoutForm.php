<?php

namespace Drupal\bdgate_payment\PluginForm;

use Drupal\commerce_payment\PluginForm\PaymentOffsiteForm as BasePaymentOffsiteForm;
use Drupal\Core\Form\FormStateInterface;

class BDGateCheckoutForm extends BasePaymentOffsiteForm {

    public function buildConfigurationForm(array $form, FormStateInterface $form_state): array {
        $form   = parent::buildConfigurationForm($form, $form_state);
        $plugin = $this->plugin;
        $config = $plugin->getConfiguration();
        $apiKey = $config['api_key'];

        /** @var \Drupal\commerce_payment\Entity\PaymentInterface $payment */
        $payment = $this->entity;
        $order   = $payment->getOrder();
        $amount  = $payment->getAmount();

        $callbackUrl = \Drupal::request()->getSchemeAndHttpHost()
            . '/checkout/' . $order->id() . '/payment/return';

        $ch = curl_init('https://api.bdgate.net/api/v1/checkout');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount'        => $amount->getNumber(),
                'currency'      => $amount->getCurrencyCode(),
                'order_id'      => 'drupal-' . $order->id(),
                'customer_email'=> $order->getEmail(),
                'description'   => 'Drupal Commerce Order #' . $order->id(),
                'callback_url'  => $callbackUrl,
                'cancel_url'    => \Drupal::request()->getSchemeAndHttpHost() . '/cart',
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
            return $this->buildRedirectForm($form, $form_state, $data['checkout_url'], [], 'get');
        }

        $form['error'] = [
            '#markup' => '<p>' . t('BDGate error: @msg', ['@msg' => $data['error'] ?? 'Unknown error']) . '</p>',
        ];
        return $form;
    }
}
