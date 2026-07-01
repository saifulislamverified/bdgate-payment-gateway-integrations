<?php
/**
 * Plugin Name:       BDGate Payment Gateway for WooCommerce
 * Plugin URI:        https://bdgate.net
 * Description:       Accept bKash, Nagad, Rocket, Upay and all Bangladesh MFS payments in WooCommerce via BDGate.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            BDGate
 * Author URI:        https://bdgate.net
 * License:           GPL v2 or later
 * Text Domain:       bdgate
 * WC requires at least: 6.0
 * WC tested up to:   8.5
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BDGATE_VERSION', '1.0.0' );
define( 'BDGATE_API_URL', 'https://api.bdgate.net/api/v1' );

add_action( 'plugins_loaded', 'bdgate_init_gateway', 11 );

function bdgate_init_gateway() {
    if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
        add_action( 'admin_notices', function() {
            echo '<div class="error"><p><strong>BDGate:</strong> WooCommerce must be installed and active.</p></div>';
        });
        return;
    }

    class WC_BDGate_Gateway extends WC_Payment_Gateway {

        public function __construct() {
            $this->id                 = 'bdgate';
            $this->icon               = plugins_url( 'assets/logo.png', __FILE__ );
            $this->has_fields         = false;
            $this->method_title       = 'BDGate';
            $this->method_description = 'Accept bKash, Nagad, Rocket, Upay and all Bangladesh MFS payments via BDGate Payment Gateway.';
            $this->supports           = [ 'products' ];

            $this->init_form_fields();
            $this->init_settings();

            $this->title       = $this->get_option( 'title' );
            $this->description = $this->get_option( 'description' );
            $this->api_key     = $this->get_option( 'api_key' );

            add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, [ $this, 'process_admin_options' ] );
            add_action( 'woocommerce_api_bdgate_callback', [ $this, 'handle_callback' ] );
        }

        public function init_form_fields() {
            $this->form_fields = [
                'enabled' => [
                    'title'   => __( 'Enable / Disable', 'bdgate' ),
                    'type'    => 'checkbox',
                    'label'   => __( 'Enable BDGate Payment Gateway', 'bdgate' ),
                    'default' => 'yes',
                ],
                'title' => [
                    'title'       => __( 'Title', 'bdgate' ),
                    'type'        => 'text',
                    'description' => __( 'Shown to customers on the checkout page.', 'bdgate' ),
                    'default'     => __( 'bKash / Nagad / Rocket (BDGate)', 'bdgate' ),
                    'desc_tip'    => true,
                ],
                'description' => [
                    'title'   => __( 'Description', 'bdgate' ),
                    'type'    => 'textarea',
                    'default' => __( 'Pay securely via bKash, Nagad, Rocket, Upay and all major Bangladesh MFS.', 'bdgate' ),
                ],
                'api_key' => [
                    'title'       => __( 'API Key', 'bdgate' ),
                    'type'        => 'password',
                    'description' => sprintf(
                        __( 'Get your API key from <a href="%s" target="_blank">BDGate Merchant Panel → Developers → API Keys</a>.', 'bdgate' ),
                        'https://my.bdgate.net'
                    ),
                ],
            ];
        }

        public function process_payment( $order_id ) {
            $order = wc_get_order( $order_id );

            if ( empty( $this->api_key ) ) {
                wc_add_notice( __( 'Payment error: BDGate API key is not configured.', 'bdgate' ), 'error' );
                return;
            }

            $callback_url = add_query_arg(
                [ 'wc-api' => 'bdgate_callback', 'order_id' => $order_id, 'key' => $order->get_order_key() ],
                home_url( '/' )
            );

            $payload = [
                'amount'          => (string) $order->get_total(),
                'currency'        => get_woocommerce_currency(),
                'order_id'        => (string) $order_id,
                'customer_name'   => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
                'customer_email'  => $order->get_billing_email(),
                'customer_phone'  => $order->get_billing_phone(),
                'description'     => sprintf( __( 'Payment for Order #%s — %s', 'bdgate' ), $order_id, get_bloginfo( 'name' ) ),
                'callback_url'    => $callback_url,
                'cancel_url'      => wc_get_checkout_url(),
                'metadata'        => [ 'order_id' => $order_id, 'order_key' => $order->get_order_key() ],
            ];

            $response = wp_remote_post( BDGATE_API_URL . '/checkout', [
                'headers' => [
                    'X-API-Key'    => $this->api_key,
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ],
                'body'    => wp_json_encode( $payload ),
                'timeout' => 30,
            ] );

            if ( is_wp_error( $response ) ) {
                wc_add_notice( __( 'Payment error: Could not connect to BDGate. Please try again.', 'bdgate' ), 'error' );
                return;
            }

            $body = json_decode( wp_remote_retrieve_body( $response ), true );
            $code = wp_remote_retrieve_response_code( $response );

            if ( $code !== 200 || empty( $body['checkout_url'] ) ) {
                $msg = isset( $body['error'] ) ? $body['error'] : __( 'Payment initiation failed.', 'bdgate' );
                wc_add_notice( 'BDGate: ' . $msg, 'error' );
                return;
            }

            $order->update_status( 'pending', __( 'Awaiting BDGate payment.', 'bdgate' ) );
            $order->add_order_note( 'BDGate checkout initiated. Slug: ' . $body['slug'] );
            update_post_meta( $order_id, '_bdgate_slug', $body['slug'] );

            WC()->cart->empty_cart();

            return [
                'result'   => 'success',
                'redirect' => $body['checkout_url'],
            ];
        }

        public function handle_callback() {
            $order_id  = isset( $_GET['order_id'] ) ? absint( $_GET['order_id'] ) : 0;
            $order_key = isset( $_GET['key'] ) ? sanitize_text_field( $_GET['key'] ) : '';
            $status    = isset( $_GET['status'] ) ? sanitize_text_field( $_GET['status'] ) : '';
            $trx_id    = isset( $_GET['trx_id'] ) ? sanitize_text_field( $_GET['trx_id'] ) : '';

            if ( ! $order_id ) wp_die( 'Invalid request', 400 );

            $order = wc_get_order( $order_id );
            if ( ! $order || ! hash_equals( $order->get_order_key(), $order_key ) ) {
                wp_die( 'Invalid order', 400 );
            }

            if ( $status === 'success' && $trx_id ) {
                if ( ! $order->is_paid() ) {
                    $order->payment_complete( $trx_id );
                    $order->add_order_note( 'BDGate payment confirmed. Transaction ID: ' . $trx_id );
                }
                wp_redirect( $this->get_return_url( $order ) );
            } else {
                $order->update_status( 'failed', 'BDGate payment failed or was cancelled.' );
                wc_add_notice( __( 'Payment was cancelled or failed. Please try again.', 'bdgate' ), 'error' );
                wp_redirect( wc_get_checkout_url() );
            }
            exit;
        }
    }

    add_filter( 'woocommerce_payment_gateways', function( $gateways ) {
        $gateways[] = 'WC_BDGate_Gateway';
        return $gateways;
    } );
}
