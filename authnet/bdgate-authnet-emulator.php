<?php
/**
 * BDGate Authorize.Net Emulator
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 *
 * Accepts Authorize.Net-style API calls (AIM method) and routes them
 * through BDGate. Useful for platforms that support Authorize.Net
 * but not direct BDGate integration.
 *
 * Endpoint: POST /bdgate-authnet.php
 * Compatible with: x_login, x_tran_key, x_amount, x_email fields
 */

header('Content-Type: text/plain');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '1|This endpoint requires POST method.';
    exit;
}

$bdgate_api_key = defined('BDGATE_API_KEY') ? BDGATE_API_KEY : ($_ENV['BDGATE_API_KEY'] ?? '');

if (empty($bdgate_api_key)) {
    echo '3|BDGate API key not configured. Set BDGATE_API_KEY in your environment or define it.';
    exit;
}

$amount      = isset($_POST['x_amount']) ? (string) $_POST['x_amount'] : '';
$email       = isset($_POST['x_email']) ? $_POST['x_email'] : '';
$order_id    = isset($_POST['x_invoice_num']) ? $_POST['x_invoice_num'] : ('an-' . uniqid());
$description = isset($_POST['x_description']) ? $_POST['x_description'] : 'Payment';
$first_name  = $_POST['x_first_name'] ?? '';
$last_name   = $_POST['x_last_name'] ?? '';
$phone       = $_POST['x_phone'] ?? '';
$callback    = $_POST['x_relay_url'] ?? '';

if (!$amount) {
    echo '3|x_amount is required.';
    exit;
}

$ch = curl_init('https://api.bdgate.net/api/v1/checkout');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode([
        'amount'         => $amount,
        'currency'       => 'BDT',
        'order_id'       => $order_id,
        'customer_name'  => trim($first_name . ' ' . $last_name),
        'customer_email' => $email,
        'customer_phone' => $phone,
        'description'    => $description,
        'callback_url'   => $callback ?: 'https://bdgate.net',
        'cancel_url'     => 'https://bdgate.net',
        'metadata'       => ['source' => 'authnet-emulator'],
    ]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_HTTPHEADER     => [
        'X-API-Key: ' . $bdgate_api_key,
        'Content-Type: application/json',
        'Accept: application/json',
    ],
]);
$response = curl_exec($ch);
$code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

if ($code === 200 && !empty($data['checkout_url'])) {
    // Authorize.Net approved response format: code|subcode|reason_code|reason_text|auth_code|avs|trans_id|...
    $trans_id = $data['slug'] ?? uniqid('bdg_');
    echo '1|1|1|This transaction has been approved.|' . $trans_id . '|P|' . $trans_id . '||' . $data['checkout_url'];
} else {
    $error = $data['error'] ?? 'BDGate API error';
    echo '3|1|46|' . $error . '||||';
}
