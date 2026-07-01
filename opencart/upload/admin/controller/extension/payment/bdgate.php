<?php

class ControllerExtensionPaymentBdgate extends Controller {

    public function index() {
        $this->load->language('extension/payment/bdgate');
        $this->document->setTitle('BDGate Payment Gateway');

        if ($this->request->server['REQUEST_METHOD'] === 'POST') {
            $this->model_setting_setting->editSetting('payment_bdgate', $this->request->post);
            $this->response->redirect($this->url->link('marketplace/extension', 'token=' . $this->session->data['token'] . '&type=payment', true));
        }

        $data['payment_bdgate_api_key']    = $this->config->get('payment_bdgate_api_key');
        $data['payment_bdgate_status']     = $this->config->get('payment_bdgate_status');
        $data['payment_bdgate_sort_order'] = $this->config->get('payment_bdgate_sort_order');
        $data['action']  = $this->url->link('extension/payment/bdgate', 'token=' . $this->session->data['token'], true);
        $data['cancel']  = $this->url->link('marketplace/extension', 'token=' . $this->session->data['token'] . '&type=payment', true);

        $this->response->setOutput($this->load->view('extension/payment/bdgate', $data));
    }
}
