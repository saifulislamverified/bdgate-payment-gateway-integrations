<?php
/**
 * BDGate Payment Gateway for Paymenter
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 */

namespace App\Extensions\Gateways\BDGate;

use App\Classes\Extensions\Gateway;
use App\Helpers\ExtensionHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BDGate extends Gateway {

    public function getMetadata(): array {
        return [
            'display_name' => 'BDGate (bKash / Nagad / Rocket)',
            'version'      => '1.0.0',
            'author'       => 'BDGate',
            'website'      => 'https://bdgate.net',
        ];
    }

    public function getConfig(): array {
        return [
            [
                'name'        => 'api_key',
                'friendlyName'=> 'API Key',
                'type'        => 'text',
                'description' => 'Get from my.bdgate.net → Developers → API Keys',
                'required'    => true,
            ],
        ];
    }

    public function pay(int $invoiceId, float $total, string $currency): mixed {
        $apiKey = ExtensionHelper::getConfig('BDGate', 'api_key');
        if (empty($apiKey)) {
            return redirect()->back()->withErrors(['BDGate API key not configured.']);
        }

        $callbackUrl = route('paymenter.gateway.webhook', ['extension' => 'bdgate', 'invoice_id' => $invoiceId]);

        $response = Http::withHeaders([
            'X-API-Key'    => $apiKey,
            'Accept'       => 'application/json',
        ])->post('https://api.bdgate.net/api/v1/checkout', [
            'amount'       => (string) $total,
            'currency'     => $currency,
            'order_id'     => 'pm-inv-' . $invoiceId,
            'description'  => 'Paymenter Invoice #' . $invoiceId,
            'callback_url' => $callbackUrl,
            'cancel_url'   => route('paymenter.invoice', $invoiceId),
        ]);

        if ($response->successful() && !empty($response['checkout_url'])) {
            return redirect($response['checkout_url']);
        }

        return redirect()->back()->withErrors([$response['error'] ?? 'BDGate payment error.']);
    }

    public function webhook(Request $request): mixed {
        $invoiceId = $request->input('invoice_id');
        $status    = $request->input('status');
        $trxId     = $request->input('trx_id');

        if ($status === 'success' && $trxId) {
            ExtensionHelper::paymentDone($invoiceId, 'BDGate', $trxId);
        }

        return response()->json(['success' => true]);
    }
}
