<?php
/**
 * BDGate Reseller WHMCS Callback Handler
 */

require_once __DIR__ . '/../../../../../../../init.php';
require_once __DIR__ . '/../../../../../../../includes/gatewayfunctions.php';
require_once __DIR__ . '/../../../../../../../includes/invoicefunctions.php';

$gatewayModuleName = 'bdgate_reseller';
$gatewayParams     = getGatewayVariables($gatewayModuleName);
if (!$gatewayParams['type']) die('Module not activated.');

$invoiceId = isset($_GET['invoice_id']) ? (int) $_GET['invoice_id'] : 0;
$status    = $_GET['status'] ?? '';
$trxId     = $_GET['trx_id'] ?? '';

if (!$invoiceId) die('Invalid request.');

checkCbInvoiceID($invoiceId, $gatewayModuleName);
checkCbTransID($trxId);

$invoiceData = getInvoice($invoiceId);

if ($status === 'success' && $trxId) {
    addInvoicePayment($invoiceId, $trxId, $invoiceData['balance'], 0, $gatewayModuleName);
    logTransaction($gatewayModuleName, $_GET, 'Successful');
    header('Location: ' . $gatewayParams['systemurl'] . 'viewinvoice.php?id=' . $invoiceId . '&paidsuccess=true');
} else {
    logTransaction($gatewayModuleName, $_GET, 'Failed/Cancelled');
    header('Location: ' . $gatewayParams['systemurl'] . 'viewinvoice.php?id=' . $invoiceId);
}
exit;
