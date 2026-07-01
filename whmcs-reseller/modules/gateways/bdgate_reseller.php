<?php
/**
 * BDGate Reseller Payment Gateway for WHMCS
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 *
 * For WHMCS resellers — use your own BDGate account to accept
 * payments for your clients via bKash, Nagad, Rocket.
 */

if (!defined('WHMCS')) die('Access denied.');

define('BDGATE_RESELLER_API', 'https://api.bdgate.net/api/v1/checkout');

function bdgate_reseller_MetaData() {
    return [
        'DisplayName' => 'BDGate Reseller Gateway (bKash/Nagad/Rocket)',
        'APIVersion'  => '1.1',
        'DisableLocalCreditCardInput' => true,
        'TokenisedStorage' => false,
    ];
}

function bdgate_reseller_config() {
    return [
        'FriendlyName' => [
            'Type'  => 'System',
            'Value' => 'BDGate Reseller Gateway',
        ],
        'apiKey' => [
            'FriendlyName' => 'Reseller API Key',
            'Type'         => 'password',
            'Size'         => 60,
            'Description'  => 'Your BDGate reseller API key — get from my.bdgate.net → Developers → API Keys',
        ],
        'brandName' => [
            'FriendlyName' => 'Brand Name (optional)',
            'Type'         => 'text',
            'Size'         => 40,
            'Description'  => 'Shown on checkout page. Leave blank to show BDGate branding.',
        ],
    ];
}

function bdgate_reseller_link($params) {
    $apiKey    = $params['apiKey'];
    $invoiceId = $params['invoiceid'];
    $amount    = $params['amount'];
    $currency  = $params['currency'];
    $systemUrl = $params['systemurl'];

    $callbackUrl = $systemUrl . 'modules/gateways/callback/bdgate_reseller.php?invoice_id=' . $invoiceId;

    $payload = json_encode([
        'amount'         => (string) $amount,
        'currency'       => $currency,
        'order_id'       => 'whmcs-res-inv-' . $invoiceId,
        'customer_name'  => $params['clientdetails']['firstname'] . ' ' . $params['clientdetails']['lastname'],
        'customer_email' => $params['clientdetails']['email'],
        'customer_phone' => $params['clientdetails']['phonenumber'],
        'description'    => 'Invoice #' . $invoiceId . ($params['brandName'] ? ' — ' . $params['brandName'] : ''),
        'callback_url'   => $callbackUrl,
        'cancel_url'     => $systemUrl . 'viewinvoice.php?id=' . $invoiceId,
        'metadata'       => ['invoice_id' => $invoiceId, 'reseller' => true],
    ]);

    $ch = curl_init(BDGATE_RESELLER_API);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => [
            'X-API-Key: ' . $apiKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($httpCode === 200 && !empty($data['checkout_url'])) {
        return '<a href="' . htmlspecialchars($data['checkout_url']) . '" class="btn btn-success">Pay Now — bKash / Nagad / Rocket</a>';
    }

    $error = isset($data['error']) ? $data['error'] : 'Could not connect to BDGate.';
    return '<p style="color:red;">BDGate Error: ' . htmlspecialchars($error) . '</p>';
}
