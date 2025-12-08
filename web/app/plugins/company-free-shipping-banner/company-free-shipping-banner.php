<?php
/**
 * Plugin Name: Company Free Shipping Banner
 * Description: Shows a dynamic free shipping notice on cart & checkout pages.
 */

namespace Company\FreeShippingBanner;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Plugin {
    /**
     * @var int
     */
    protected int $threshold;

    public function __construct() {
        $this->threshold = get_env( 'FREE_SHIPPING_THRESHOLD', 100 );

        add_action( 'woocommerce_before_cart', [ $this, 'render_notice' ], 0 );
        add_action( 'woocommerce_before_checkout_form', [ $this, 'render_notice' ], 0 );
    }


    public function render_notice(): void {
        if ( ! class_exists( 'WC' ) ) {
            return;
        }

        if ( ! is_cart() || ! is_checkout() ) {
            return;
        }

        if ( WC()->cart->is_empty() ) {
            return;
        }

        $cart_total = WC()->cart->get_cart_contents_total();

        if ( $cart_total >= $this->threshold ) {
            wc_print_notice( __( 'You got free shipping!', 'company-free-shipping-banner' ), 'success' );
        } else {
            $remaining = $this->threshold - $cart_total;
            wc_print_notice( sprintf( __( 'Add %s more for free shipping', 'company-free-shipping-banner' ), wc_price( $remaining, array( 'in_span' => false ) ) ), 'notice' );
        }
    }
}