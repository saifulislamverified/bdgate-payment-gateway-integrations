<?php
/**
 * BDGate Payment Gateway for WHMCS
 * Version: 1.0.1
 * Author: BDGate (https://bdgate.net)
 * Support: support@bdgate.net
 */

if (!defined('WHMCS')) die('Access denied.');

define('BDGATE_API_ENDPOINT', 'https://api.bdgate.net/api/v1/checkout');

function bdgate_MetaData() {
    return [
        'DisplayName' => 'BDGate — bKash / Nagad / Rocket',
        'APIVersion'  => '1.1',
        'DisableLocalCreditCardInput' => true,
        'TokenisedStorage' => false,
    ];
}

function bdgate_config() {
    return [
        'FriendlyName' => [
            'Type'  => 'System',
            'Value' => 'BDGate Payment Gateway',
        ],
        'apiKey' => [
            'FriendlyName' => 'API Key',
            'Type'         => 'password',
            'Size'         => 60,
            'Description'  => 'Get from my.bdgate.net → Developers → API Keys (starts with bd_live_...)',
        ],
    ];
}

function bdgate_link($params) {
    $apiKey      = $params['apiKey'];
    $invoiceId   = $params['invoiceid'];
    $amount      = $params['amount'];
    $currency    = $params['currency'];
    $clientEmail = $params['clientdetails']['email'];
    $clientName  = $params['clientdetails']['firstname'] . ' ' . $params['clientdetails']['lastname'];
    $clientPhone = $params['clientdetails']['phonenumber'];
    $systemUrl   = $params['systemurl'];

    if (empty($apiKey)) {
        return '<p style="color:red;">BDGate Error: API Key not configured in WHMCS gateway settings.</p>';
    }

    $callbackUrl = rtrim($systemUrl, '/') . '/modules/gateways/callback/bdgate.php?invoice_id=' . $invoiceId;

    $payload = json_encode([
        'amount'         => (string) $amount,
        'currency'       => $currency ?: 'BDT',
        'order_id'       => 'whmcs-inv-' . $invoiceId,
        'customer_name'  => trim($clientName),
        'customer_email' => $clientEmail,
        'customer_phone' => $clientPhone,
        'description'    => 'WHMCS Invoice #' . $invoiceId,
        'callback_url'   => $callbackUrl,
        'cancel_url'     => rtrim($systemUrl, '/') . '/viewinvoice.php?id=' . $invoiceId,
        'metadata'       => ['invoice_id' => $invoiceId],
    ]);

    $ch = curl_init(BDGATE_API_ENDPOINT);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER     => [
            'X-API-Key: ' . $apiKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
    ]);

    $response  = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    $curlErrNo = curl_errno($ch);
    curl_close($ch);

    // Log to WHMCS for admin debugging
    logModuleCall(
        'bdgate',
        'checkout',
        ['invoice_id' => $invoiceId, 'amount' => $amount, 'api_endpoint' => BDGATE_API_ENDPOINT],
        ['http_code' => $httpCode, 'curl_errno' => $curlErrNo, 'curl_error' => $curlError, 'response' => $response],
        null,
        []
    );

    // cURL failed entirely (network / DNS / SSL issue)
    if ($response === false || $curlErrNo !== 0) {
        return '<p style="color:red;">BDGate Error: Connection failed (cURL #' . $curlErrNo . ': ' . htmlspecialchars($curlError) . ')</p>';
    }

    $data = json_decode($response, true);

    if ($httpCode === 200 && !empty($data['checkout_url'])) {
        return '<a href="' . htmlspecialchars($data['checkout_url']) . '" class="btn btn-success" style="display:inline-block;padding:10px 24px;background:#28a745;color:#fff;border-radius:6px;text-decoration:none;font-weight:600;">'
             . '&#128178; Pay via bKash / Nagad / Rocket</a>';
    }

    // Show actual API error or HTTP code
    if (!empty($data['error'])) {
        $error = $data['error'];
    } elseif ($httpCode === 401) {
        $error = 'Invalid API Key. Please check your BDGate gateway settings in WHMCS.';
    } elseif ($httpCode === 404) {
        $error = 'API endpoint not found (HTTP 404). Please update your BDGate backend on the server.';
    } elseif ($httpCode === 500) {
        $error = 'BDGate server error (HTTP 500). Please check the Node.js app logs on cPanel.';
    } elseif ($httpCode === 0) {
        $error = 'No response from BDGate API. Check if api.bdgate.net Node.js app is running on cPanel.';
    } else {
        $error = 'Unexpected response (HTTP ' . $httpCode . '). Raw: ' . substr(htmlspecialchars($response), 0, 200);
    }

    return '<p style="color:red;">BDGate Error: ' . $error . '</p>';
}
