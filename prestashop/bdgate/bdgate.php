<?php
/**
 * BDGate Payment Gateway for PrestaShop
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 */

if (!defined('_PS_VERSION_')) exit;

class BDGate extends PaymentModule {

    public function __construct() {
        $this->name         = 'bdgate';
        $this->tab          = 'payments_gateways';
        $this->version      = '1.0.0';
        $this->author       = 'BDGate';
        $this->need_instance = 0;
        $this->bootstrap    = true;
        parent::__construct();
        $this->displayName  = $this->l('BDGate — bKash / Nagad / Rocket');
        $this->description  = $this->l('Accept Bangladesh MFS payments via BDGate Payment Gateway.');
    }

    public function install() {
        return parent::install() && $this->registerHook('paymentOptions') && $this->registerHook('paymentReturn');
    }

    public function uninstall() {
        return parent::uninstall();
    }

    public function getContent() {
        $output = '';
        if (Tools::isSubmit('submit_bdgate')) {
            Configuration::updateValue('BDGATE_API_KEY', Tools::getValue('BDGATE_API_KEY'));
            $output .= $this->displayConfirmation($this->l('Settings saved.'));
        }
        return $output . $this->renderForm();
    }

    protected function renderForm() {
        $form = [
            'form' => [
                'legend' => ['title' => $this->l('BDGate Settings')],
                'input'  => [
                    [
                        'type'     => 'password',
                        'label'    => $this->l('API Key'),
                        'name'     => 'BDGATE_API_KEY',
                        'size'     => 60,
                        'desc'     => $this->l('Get from my.bdgate.net → Developers → API Keys'),
                        'required' => true,
                    ],
                ],
                'submit' => ['title' => $this->l('Save')],
            ],
        ];
        $helper = new HelperForm();
        $helper->fields_value['BDGATE_API_KEY'] = Configuration::get('BDGATE_API_KEY');
        return $helper->generateForm([$form]);
    }

    public function hookPaymentOptions($params) {
        if (!$this->active) return;
        $option = new PrestaShop\PrestaShop\Core\Payment\PaymentOption();
        $option->setCallToActionText($this->l('Pay via bKash / Nagad / Rocket (BDGate)'))
               ->setAction($this->context->link->getModuleLink('bdgate', 'checkout'));
        return [$option];
    }

    public function hookPaymentReturn($params) {
        return $this->display(__FILE__, 'confirmation.tpl');
    }
}
