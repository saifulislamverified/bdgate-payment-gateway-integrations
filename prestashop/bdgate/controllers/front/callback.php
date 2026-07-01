<?php

class BdgateCallbackModuleFrontController extends ModuleFrontController {

    public function postProcess() {
        $cartId = (int) Tools::getValue('cart_id');
        $status = Tools::getValue('status');
        $trxId  = Tools::getValue('trx_id');

        if (!$cartId) die('Invalid request');

        if ($status === 'success' && $trxId) {
            $cart    = new Cart($cartId);
            $customer = new Customer($cart->id_customer);
            $payment  = new PaymentModule();
            $payment->validateOrder(
                $cartId,
                Configuration::get('PS_OS_PAYMENT'),
                $cart->getOrderTotal(true),
                'BDGate',
                'TrxID: ' . $trxId,
                [],
                null,
                false,
                $customer->secure_key
            );
            Tools::redirect('index.php?controller=order-confirmation&id_cart=' . $cartId . '&id_module=' . Module::getModuleIdByName('bdgate'));
        } else {
            Tools::redirect('index.php?controller=order&step=1');
        }
    }
}
