<?php

namespace BDGate\PaymentGateway\Controller\Checkout;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Payment\Model\Config;

class Redirect extends Action {

    private CheckoutSession $checkoutSession;

    public function __construct(Context $context, CheckoutSession $checkoutSession) {
        parent::__construct($context);
        $this->checkoutSession = $checkoutSession;
    }

    public function execute() {
        $order   = $this->checkoutSession->getLastRealOrder();
        $apiKey  = $this->_objectManager->get(\Magento\Framework\App\Config\ScopeConfigInterface::class)
                       ->getValue('payment/bdgate/api_key');

        if (!$order->getId() || !$apiKey) {
            return $this->resultRedirectFactory->create()->setPath('checkout/cart');
        }

        $storeUrl    = $this->_objectManager->get(\Magento\Store\Model\StoreManagerInterface::class)->getStore()->getBaseUrl();
        $callbackUrl = $storeUrl . 'bdgate/checkout/callback?order_id=' . $order->getId();

        $ch = curl_init('https://api.bdgate.net/api/v1/checkout');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount'         => (string) $order->getGrandTotal(),
                'currency'       => $order->getOrderCurrencyCode(),
                'order_id'       => $order->getIncrementId(),
                'customer_name'  => $order->getCustomerName(),
                'customer_email' => $order->getCustomerEmail(),
                'description'    => 'Magento Order #' . $order->getIncrementId(),
                'callback_url'   => $callbackUrl,
                'cancel_url'     => $storeUrl . 'checkout/cart',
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
            return $this->resultRedirectFactory->create()->setUrl($data['checkout_url']);
        }

        $this->messageManager->addErrorMessage($data['error'] ?? 'BDGate payment error. Please try again.');
        return $this->resultRedirectFactory->create()->setPath('checkout/cart');
    }
}
