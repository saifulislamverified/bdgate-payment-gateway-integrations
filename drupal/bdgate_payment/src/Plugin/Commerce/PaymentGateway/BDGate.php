<?php

namespace Drupal\bdgate_payment\Plugin\Commerce\PaymentGateway;

use Drupal\commerce_payment\Plugin\Commerce\PaymentGateway\OffsitePaymentGatewayBase;
use Drupal\commerce_order\Entity\OrderInterface;
use Symfony\Component\HttpFoundation\Request;
use GuzzleHttp\ClientInterface;
use Drupal\Core\Form\FormStateInterface;

/**
 * @CommercePaymentGateway(
 *   id = "bdgate",
 *   label = "BDGate (bKash / Nagad / Rocket)",
 *   display_label = "bKash / Nagad / Rocket via BDGate",
 *   modes = {"live": "Live", "test": "Test"},
 *   forms = {"offsite-payment": "Drupal\bdgate_payment\PluginForm\BDGateCheckoutForm"},
 * )
 */
class BDGate extends OffsitePaymentGatewayBase {

    public function defaultConfiguration(): array {
        return ['api_key' => ''] + parent::defaultConfiguration();
    }

    public function buildConfigurationForm(array $form, FormStateInterface $form_state): array {
        $form = parent::buildConfigurationForm($form, $form_state);
        $form['api_key'] = [
            '#type'          => 'textfield',
            '#title'         => $this->t('API Key'),
            '#default_value' => $this->configuration['api_key'],
            '#description'   => $this->t('Get from <a href="@url" target="_blank">my.bdgate.net → Developers → API Keys</a>', ['@url' => 'https://my.bdgate.net']),
            '#required'      => true,
        ];
        return $form;
    }

    public function submitConfigurationForm(array &$form, FormStateInterface $form_state): void {
        parent::submitConfigurationForm($form, $form_state);
        $this->configuration['api_key'] = $form_state->getValue($form['#parents'])['api_key'];
    }

    public function onReturn(OrderInterface $order, Request $request): void {
        $status = $request->query->get('status');
        $trx_id = $request->query->get('trx_id');

        if ($status === 'success' && $trx_id) {
            $payment_storage = $this->entityTypeManager->getStorage('commerce_payment');
            $payment = $payment_storage->create([
                'state'           => 'completed',
                'amount'          => $order->getTotalPrice(),
                'payment_gateway' => $this->entityId,
                'order_id'        => $order->id(),
                'remote_id'       => $trx_id,
            ]);
            $payment->save();
        } else {
            throw new PaymentGatewayException('Payment was cancelled or failed.');
        }
    }
}
