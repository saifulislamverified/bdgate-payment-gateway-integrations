<?php

namespace BDGate\PaymentGateway\Model\Payment;

use Magento\Payment\Model\Method\AbstractMethod;
use Magento\Framework\Exception\LocalizedException;

class BDGate extends AbstractMethod {

    protected $_code = 'bdgate';
    protected $_isGateway = true;
    protected $_canCapture = true;

    public function isAvailable(\Magento\Quote\Api\Data\CartInterface $quote = null): bool {
        return parent::isAvailable($quote) && !empty($this->getConfigData('api_key'));
    }

    public function getOrderPlaceRedirectUrl(): string {
        return \Magento\Framework\App\ObjectManager::getInstance()
            ->get(\Magento\Framework\UrlInterface::class)
            ->getUrl('bdgate/checkout/redirect');
    }
}
