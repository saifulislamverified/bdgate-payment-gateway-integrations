<?php
/**
 * Plugin Name:       BDGate Payment Button for WordPress
 * Plugin URI:        https://bdgate.net
 * Description:       Add a BDGate payment button to any WordPress page or post. Accepts bKash, Nagad, Rocket payments.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            BDGate
 * Author URI:        https://bdgate.net
 * License:           GPL v2 or later
 * Text Domain:       bdgate-wp
 */

if (!defined('ABSPATH')) exit;

define('BDGATE_WP_API_URL', 'https://api.bdgate.net/api/v1');

class BDGateWordPress {

    public function __construct() {
        add_action('admin_menu', [$this, 'admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_shortcode('bdgate_pay', [$this, 'shortcode']);
        add_action('init', [$this, 'handle_callback']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_styles']);
    }

    public function admin_menu() {
        add_options_page('BDGate Payment', 'BDGate Payment', 'manage_options', 'bdgate', [$this, 'settings_page']);
    }

    public function register_settings() {
        register_setting('bdgate_options', 'bdgate_api_key');
        register_setting('bdgate_options', 'bdgate_success_page');
    }

    public function settings_page() {
        ?>
        <div class="wrap">
            <h1>BDGate Payment Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('bdgate_options'); ?>
                <table class="form-table">
                    <tr>
                        <th>API Key</th>
                        <td>
                            <input type="password" name="bdgate_api_key" value="<?php echo esc_attr(get_option('bdgate_api_key')); ?>" class="regular-text" />
                            <p class="description">Get from <a href="https://my.bdgate.net" target="_blank">my.bdgate.net → Developers → API Keys</a></p>
                        </td>
                    </tr>
                    <tr>
                        <th>Success Page URL</th>
                        <td>
                            <input type="url" name="bdgate_success_page" value="<?php echo esc_attr(get_option('bdgate_success_page')); ?>" class="regular-text" />
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Usage: [bdgate_pay amount="500" description="Donation" order_id="don-001"]
     */
    public function shortcode($atts) {
        $atts = shortcode_atts([
            'amount'      => '',
            'description' => 'Payment via BDGate',
            'order_id'    => 'wp-' . uniqid(),
            'button_text' => 'Pay via bKash / Nagad / Rocket',
        ], $atts);

        $form_action = add_query_arg('bdgate_action', 'pay', home_url('/'));

        ob_start();
        ?>
        <form method="post" action="<?php echo esc_url($form_action); ?>" class="bdgate-pay-form">
            <input type="hidden" name="bdgate_amount" value="<?php echo esc_attr($atts['amount']); ?>" />
            <input type="hidden" name="bdgate_description" value="<?php echo esc_attr($atts['description']); ?>" />
            <input type="hidden" name="bdgate_order_id" value="<?php echo esc_attr($atts['order_id']); ?>" />
            <?php wp_nonce_field('bdgate_pay', 'bdgate_nonce'); ?>
            <button type="submit" class="bdgate-pay-btn"><?php echo esc_html($atts['button_text']); ?></button>
        </form>
        <?php
        return ob_get_clean();
    }

    public function handle_callback() {
        if (isset($_GET['bdgate_action']) && $_GET['bdgate_action'] === 'pay') {
            if (!wp_verify_nonce($_POST['bdgate_nonce'] ?? '', 'bdgate_pay')) {
                wp_die('Security check failed.');
            }

            $api_key     = get_option('bdgate_api_key', '');
            $amount      = sanitize_text_field($_POST['bdgate_amount'] ?? '');
            $description = sanitize_text_field($_POST['bdgate_description'] ?? '');
            $order_id    = sanitize_text_field($_POST['bdgate_order_id'] ?? '');

            if (!$api_key || !$amount) {
                wp_die('BDGate is not configured properly.');
            }

            $callback_url = add_query_arg(['bdgate_callback' => '1', 'order_id' => $order_id], home_url('/'));

            $response = wp_remote_post(BDGATE_WP_API_URL . '/checkout', [
                'headers' => [
                    'X-API-Key'    => $api_key,
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ],
                'body'    => wp_json_encode([
                    'amount'       => $amount,
                    'currency'     => 'BDT',
                    'order_id'     => $order_id,
                    'description'  => $description,
                    'callback_url' => $callback_url,
                    'cancel_url'   => wp_get_referer() ?: home_url('/'),
                ]),
                'timeout' => 30,
            ]);

            if (!is_wp_error($response)) {
                $body = json_decode(wp_remote_retrieve_body($response), true);
                if (!empty($body['checkout_url'])) {
                    wp_redirect($body['checkout_url']);
                    exit;
                }
            }

            wp_die('Could not initiate BDGate payment. Please try again.');
        }

        if (isset($_GET['bdgate_callback'])) {
            $status  = sanitize_text_field($_GET['status'] ?? '');
            $trx_id  = sanitize_text_field($_GET['trx_id'] ?? '');
            $success = get_option('bdgate_success_page', home_url('/'));
            wp_redirect($status === 'success' ? add_query_arg('paid', $trx_id, $success) : home_url('/'));
            exit;
        }
    }

    public function enqueue_styles() {
        wp_add_inline_style('wp-block-library', '
            .bdgate-pay-btn {
                background: #00a651; color: #fff; border: none;
                padding: 12px 28px; border-radius: 6px;
                font-size: 16px; cursor: pointer; font-weight: 600;
            }
            .bdgate-pay-btn:hover { background: #008040; }
        ');
    }
}

new BDGateWordPress();
