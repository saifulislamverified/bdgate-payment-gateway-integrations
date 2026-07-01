<?php
/**
 * BDGate Payment Gateway for ResellerClub / LogicBoxes
 * Upload this file to any PHP hosting, then set the Gateway URL in ResellerClub.
 *
 * Gateway URL to enter in ResellerClub:
 *   https://YOUR-DOMAIN.com/bdgate-resellerclub.php
 */

// ─── CONFIG ──────────────────────────────────────────────────────────────────
define('BDGATE_API_KEY',    'bd_live_a7qw9jqj8btiablv52');  // Your BDGate API Key
define('BDGATE_API_URL',    'https://api.bdgate.net/api/v1/checkout');
define('AFTER_PAYMENT_URL', 'https://domainlogin.bdwebs.com/servlet/UserServlet?formaction=myaccount'); // customer redirect after pay
// ─────────────────────────────────────────────────────────────────────────────

// Collect all params (ResellerClub may send GET or POST)
$params    = array_merge($_GET, $_POST);
$invoiceId = $params['invoiceid']   ?? $params['invoice_id']  ?? ('RC-' . time());
$amount    = $params['amount']      ?? $params['total']        ?? '0';
$currency  = $params['currency']    ?? 'BDT';
$customerId = $params['customerid'] ?? $params['customer_id'] ?? '';
$returnUrl = $params['returnurl']   ?? $params['return_url']  ?? AFTER_PAYMENT_URL;

// Build our callback URL (BDGate will call this after payment)
$selfUrl     = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF'];
$callbackUrl = $selfUrl . '?bdgate_callback=1&invoice_id=' . urlencode($invoiceId) . '&return_url=' . urlencode($returnUrl);

// ── Handle BDGate callback (after payment) ───────────────────────────────────
if (isset($_GET['bdgate_callback'])) {
    $status    = $_GET['status']     ?? '';
    $trxId     = $_GET['trx_id']    ?? '';
    $returnUrl = $_GET['return_url'] ?? AFTER_PAYMENT_URL;

    if ($status === 'success' && $trxId) {
        // Payment done — redirect customer back to ResellerClub
        // Admin will verify in ResellerClub panel and approve manually
        $redirect = $returnUrl . (strpos($returnUrl, '?') !== false ? '&' : '?') . 'payment=success&trxid=' . urlencode($trxId);
    } else {
        $redirect = $returnUrl . (strpos($returnUrl, '?') !== false ? '&' : '?') . 'payment=failed';
    }
    header('Location: ' . $redirect);
    exit;
}

// ── Create BDGate checkout session ───────────────────────────────────────────
if (empty(BDGATE_API_KEY) || BDGATE_API_KEY === 'bd_live_YOUR_KEY_HERE') {
    die('<b style="color:red">Error:</b> BDGATE_API_KEY not configured in bdgate-resellerclub.php');
}

$payload = json_encode([
    'amount'       => (string) $amount,
    'currency'     => $currency,
    'order_id'     => 'rc-inv-' . $invoiceId,
    'description'  => 'ResellerClub Invoice #' . $invoiceId,
    'callback_url' => $callbackUrl,
    'cancel_url'   => $returnUrl,
    'metadata'     => [
        'invoice_id'  => $invoiceId,
        'customer_id' => $customerId,
        'source'      => 'resellerclub',
    ],
]);

$ch = curl_init(BDGATE_API_URL);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_HTTPHEADER     => [
        'X-API-Key: ' . BDGATE_API_KEY,
        'Content-Type: application/json',
        'Accept: application/json',
    ],
]);
$response  = curl_exec($ch);
$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

$data = json_decode($response, true);

if ($httpCode === 200 && !empty($data['checkout_url'])) {
    header('Location: ' . $data['checkout_url']);
    exit;
}

// Error page
$error = $data['error'] ?? ($curlError ?: 'HTTP ' . $httpCode . ': ' . substr($response, 0, 200));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Error — BDGate</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 500px; margin: 80px auto; text-align: center; }
  .box { border: 1px solid #f5c6cb; background: #fff3cd; padding: 30px; border-radius: 8px; }
  a { color: #007bff; }
</style>
</head>
<body>
  <div class="box">
    <h2>&#9888; Payment Error</h2>
    <p><?= htmlspecialchars($error) ?></p>
    <p><a href="<?= htmlspecialchars($returnUrl) ?>">← Go back</a></p>
  </div>
</body>
</html>
