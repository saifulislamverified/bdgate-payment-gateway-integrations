<?php
/**
 * BDGate Payment Plugin for Joomla VirtueMart
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 */

defined('_JEXEC') or die;

if (!class_exists('vmPSPlugin')) {
    require JPATH_VM_PLUGINS . DS . 'vmpsplugin.php';
}

class plgVmpaymentBdgate extends vmPSPlugin {

    public function __construct(&$subject, $config) {
        parent::__construct($subject, $config);
        $this->_loggable   = true;
        $this->tableFields = array_keys($this->getTableSQLFields());
        $this->_tablepkey  = 'id';
        $this->_tableId    = 'id';
        $varsToPush        = $this->getVarsToPush();
        $this->setConfigParameterable($this->_configTableFieldName, $varsToPush);
    }

    public function getVmPluginCreateTableSQL(): string {
        return $this->createTableSQL('BDGate Payment Table');
    }

    public function getTableSQLFields(): array {
        $SQLfields = [
            'id'              => 'int(1) UNSIGNED NOT NULL AUTO_INCREMENT',
            'virtuemart_order_id' => 'int(1) UNSIGNED',
            'order_number'    => 'char(64)',
            'virtuemart_paymentmethod_id' => 'mediumint(1) UNSIGNED',
            'payment_name'    => 'varchar(5000)',
            'payment_order_total' => 'decimal(15,5) NOT NULL DEFAULT \'0.00000\'',
            'payment_currency' => 'char(3)',
            'trx_id'          => 'varchar(128)',
            'bdgate_status'   => 'varchar(64)',
        ];
        return $SQLfields;
    }

    public function plgVmConfirmedOrder($cart, $order): bool {
        if (!($method = $this->getVmPluginMethod($order['details']['BT']->virtuemart_paymentmethod_id))) {
            return null;
        }
        if (!$this->selectedThisElement($method->payment_element)) {
            return false;
        }

        $apiKey = $method->api_key;
        if (empty($apiKey)) {
            vmError('BDGate API key not configured.');
            return false;
        }

        $totalInPaymentCurrency = vmPSPlugin::getAmountInPaymentCurrency($order['details']['BT']->order_total, $method);
        $callbackUrl = JURI::root() . 'index.php?option=com_virtuemart&view=pluginresponse&task=pluginresponsereceived&on=' . $order['details']['BT']->order_number . '&pm=' . $order['details']['BT']->virtuemart_paymentmethod_id;

        $ch = curl_init('https://api.bdgate.net/api/v1/checkout');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount'         => (string) $totalInPaymentCurrency,
                'currency'       => $order['details']['BT']->payment_currency_code,
                'order_id'       => $order['details']['BT']->order_number,
                'customer_name'  => $order['details']['BT']->first_name . ' ' . $order['details']['BT']->last_name,
                'customer_email' => $order['details']['BT']->email,
                'description'    => 'VirtueMart Order #' . $order['details']['BT']->order_number,
                'callback_url'   => $callbackUrl,
                'cancel_url'     => JURI::root() . 'index.php?option=com_virtuemart&view=cart',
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
            $app = JFactory::getApplication();
            $app->redirect($data['checkout_url']);
            return true;
        }

        vmError('BDGate: ' . ($data['error'] ?? 'Payment error.'));
        return false;
    }

    public function plgVmOnPaymentResponseReceived(&$html): bool {
        $input    = JFactory::getApplication()->input;
        $on       = $input->getString('on');
        $status   = $input->getString('status');
        $trx_id   = $input->getString('trx_id');

        if ($status === 'success' && $trx_id) {
            $modelOrder = VmModel::getModel('orders');
            $modelOrder->updateStatusForOneOrder($on, 'C', true);
            $html = '<p>Payment confirmed. Transaction ID: ' . htmlspecialchars($trx_id) . '</p>';
            return true;
        }

        $html = '<p>Payment failed or was cancelled.</p>';
        return false;
    }

    protected function getVarsToPush(): array {
        return [
            'api_key'      => ['', 'char'],
            'payment_logos'=> ['', 'char'],
        ];
    }
}
