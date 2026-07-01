<?php
/**
 * Plugin Name:       BDGate Payment Gateway for Easy Digital Downloads
 * Plugin URI:        https://bdgate.net
 * Description:       Accept bKash, Nagad, Rocket and all Bangladesh MFS payments in Easy Digital Downloads via BDGate.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            BDGate
 * Author URI:        https://bdgate.net
 * License:           GPL v2 or later
 * Text Domain:       bdgate-edd
 */

if (!defined('ABSPATH')) exit;

define('BDGATE_EDD_API_URL', 'https://api.bdgate.net/api/v1');

function bdgate_edd_register_gateway($gateways) {
    $gateways['bdgate'] = [
        'admin_label'    => 'BDGate (bKash / Nagad / Rocket)',
        'checkout_label' => __('bKash / Nagad / Rocket via BDGate', 'bdgate-edd'),
    ];
    return $gateways;
}
add_filter('edd_payment_gateways', 'bdgate_edd_register_gateway');

function bdgate_edd_settings($settings) {
    $bdgate_settings = [
        [
            'id'   => 'bdgate_settings',
            'name' => '<strong>' . __('BDGate Settings', 'bdgate-edd') . '</strong>',
            'type' => 'header',
        ],
        [
            'id'   => 'bdgate_api_key',
            'name' => __('API Key', 'bdgate-edd'),
            'desc' => sprintf(
                __('Enter your API key from <a href="%s" target="_blank">BDGate Merchant Panel → Developers → API Keys</a>', 'bdgate-edd'),
                'https://my.bdgate.net'
            ),
            'type' => 'password',
            'size' => 'regular',
        ],
    ];
    $settings['gateways'] = array_merge($settings['gateways'], $bdgate_settings);
    return $settings;
}
add_filter('edd_settings_sections_gateways', 'bdgate_edd_settings');

function bdgate_edd_process_payment($purchase_data) {
    $api_key = edd_get_option('bdgate_api_key', '');
    if (empty($api_key)) {
        edd_set_error('bdgate_error', __('Payment error: BDGate API key is not configured.', 'bdgate-edd'));
        edd_send_back_to_checkout('?payment-mode=bdgate');
        return;
    }

    $payment_data = [
        'price'        => $purchase_data['price'],
        'date'         => $purchase_data['date'],
        'user_email'   => $purchase_data['user_email'],
        'purchase_key' => $purchase_data['purchase_key'],
        'currency'     => edd_get_currency(),
        'downloads'    => $purchase_data['downloads'],
        'cart_details' => $purchase_data['cart_details'],
        'user_info'    => $purchase_data['user_info'],
        'status'       => 'pending',
        'gateway'      => 'bdgate',
    ];

    $payment_id = edd_insert_payment($payment_data);
    if (!$payment_id) {
        edd_set_error('bdgate_error', __('Could not create payment record.', 'bdgate-edd'));
        edd_send_back_to_checkout('?payment-mode=bdgate');
        return;
    }

    $callback_url = add_query_arg(
        ['bdgate_callback' => '1', 'payment_id' => $payment_id],
        home_url('/')
    );

    $response = wp_remote_post(BDGATE_EDD_API_URL . '/checkout', [
        'headers' => [
            'X-API-Key'    => $api_key,
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ],
        'body'    => wp_json_encode([
            'amount'         => (string) $purchase_data['price'],
            'currency'       => edd_get_currency(),
            'order_id'       => (string) $payment_id,
            'customer_name'  => $purchase_data['user_info']['first_name'] . ' ' . $purchase_data['user_info']['last_name'],
            'customer_email' => $purchase_data['user_email'],
            'description'    => 'EDD Order #' . $payment_id,
            'callback_url'   => $callback_url,
            'cancel_url'     => edd_get_checkout_uri(),
        ]),
        'timeout' => 30,
    ]);

    if (is_wp_error($response)) {
        edd_set_error('bdgate_error', __('Could not connect to BDGate. Please try again.', 'bdgate-edd'));
        edd_send_back_to_checkout('?payment-mode=bdgate');
        return;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    $code = wp_remote_retrieve_response_code($response);

    if ($code !== 200 || empty($body['checkout_url'])) {
        $msg = isset($body['error']) ? $body['error'] : __('Payment initiation failed.', 'bdgate-edd');
        edd_set_error('bdgate_error', 'BDGate: ' . $msg);
        edd_send_back_to_checkout('?payment-mode=bdgate');
        return;
    }

    update_post_meta($payment_id, '_bdgate_slug', $body['slug']);
    wp_redirect($body['checkout_url']);
    exit;
}
add_action('edd_gateway_bdgate', 'bdgate_edd_process_payment');

function bdgate_edd_handle_callback() {
    if (!isset($_GET['bdgate_callback']) || !isset($_GET['payment_id'])) return;

    $payment_id = absint($_GET['payment_id']);
    $status     = sanitize_text_field($_GET['status'] ?? '');
    $trx_id     = sanitize_text_field($_GET['trx_id'] ?? '');

    if (!$payment_id) wp_die('Invalid payment ID', 400);

    if ($status === 'success' && $trx_id) {
        edd_update_payment_status($payment_id, 'complete');
        edd_insert_payment_note($payment_id, 'BDGate payment confirmed. TrxID: ' . $trx_id);
        wp_redirect(edd_get_success_page_uri());
    } else {
        edd_update_payment_status($payment_id, 'failed');
        wp_redirect(edd_get_checkout_uri() . '?payment-mode=bdgate&bdgate_failed=1');
    }
    exit;
}
add_action('init', 'bdgate_edd_handle_callback');
