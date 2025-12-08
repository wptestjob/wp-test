<?php
/**
 * Plugin Name: Company Free Shipping Banner
 * Description: Shows a dynamic free shipping notice on cart & checkout pages.
 * Text Domain: company-free-shipping-banner
 */

namespace Company\FreeShippingBanner;

if (!defined('ABSPATH')) {
    exit;
}

class Plugin
{
    /**
     * @var int
     */
    protected int $threshold;

    public function __construct()
    {
      add_action('woocommerce_before_cart', [$this, 'render_notice']);
      add_action('woocommerce_before_checkout_form', [$this, 'render_notice']);
    }

    
    public function render_notice(): void
    {
        if (!class_exists('\WC')) {
            return;
        }

        $threshold = $this->get_threshold();

        $cart = \WC()->cart;
        if (!$cart || $cart->is_empty()) {
            return;
        }

        if ($threshold <= 0) {
            return;
        }

        $subtotal = $this->get_cart_subtotal();
        if ($subtotal >= $threshold) {
            wc_print_notice(__('You got free shipping!', 'company-free-shipping-banner'), 'notice');
            return;
        }

        $remaining = $threshold - $subtotal;
        $formatted_remaining = wc_price($remaining);

        wc_print_notice(
            sprintf(
                'Add %s грн more for free shipping',
                esc_html($formatted_remaining)
            ), 'notice'
        );
    }


    public function get_threshold(): int
    {
        // tbd: check getenv success
        $threshold = getenv('FREE_SHIPPING_THRESHOLD');
        return $threshold ? (int)$threshold : 0;
    }
}