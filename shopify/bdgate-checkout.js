/**
 * BDGate Payment for Shopify
 * Version: 1.0.0
 * Author: BDGate (https://bdgate.net)
 *
 * This script integrates BDGate into a Shopify store using
 * Shopify Payments Custom Checkout or a simple redirect app approach.
 *
 * Usage: Add this to your Shopify theme OR use as a Shopify App proxy.
 */

const BDGATE_API = 'https://api.bdgate.net/api/v1/checkout';

/**
 * Call from your Shopify App / Backend to create a BDGate checkout session.
 * Never expose your API key in frontend JavaScript.
 *
 * @param {string} apiKey       - Your BDGate API key (bd_live_...)
 * @param {Object} orderData    - Shopify order data
 * @returns {Promise<string>}   - checkout_url to redirect customer
 */
async function createBDGateCheckout(apiKey, orderData) {
  const response = await fetch(BDGATE_API, {
    method: 'POST',
    headers: {
      'X-API-Key': apiKey,
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    },
    body: JSON.stringify({
      amount:          String(orderData.total_price / 100),
      currency:        orderData.currency,
      order_id:        String(orderData.id),
      customer_name:   orderData.billing_address?.name || '',
      customer_email:  orderData.email,
      customer_phone:  orderData.billing_address?.phone || '',
      description:     `Shopify Order #${orderData.order_number}`,
      callback_url:    orderData.callback_url,
      cancel_url:      orderData.cancel_url || 'https://yourstore.myshopify.com/checkout',
      metadata: {
        shopify_order_id: orderData.id,
        order_number: orderData.order_number,
      },
    }),
  });

  if (!response.ok) {
    const err = await response.json();
    throw new Error(err.error || 'BDGate API error');
  }

  const data = await response.json();
  return data.checkout_url;
}

module.exports = { createBDGateCheckout };
