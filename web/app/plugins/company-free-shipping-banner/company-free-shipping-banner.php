<?php
/**
 * Plugin Name: Company Free Shipping Banner
 * Description: Shows a dynamic free shipping notice on cart & checkout pages.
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
//    protected int $threshold = 1000;

    private float $threshold;

    public function __construct( float $threshold = 500 ) {
        $this->threshold = $threshold;

        add_action( 'woocommerce_before_cart', [ $this, 'render_notice' ] );
    }

    public function render_notice(): void {

        if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
            return;
        } // not sure if this is needed

        $cart = WC()->cart->get_cart();
        if ( empty( $cart ) ) return;

        $subtotal = WC()->cart->get_subtotal();
        $subtotal = is_numeric( $subtotal ) ? (float) $subtotal : 0;
        if ( $subtotal <= 0 ) return;

        if ( $subtotal < $this->threshold ) {
            $message = sprintf(
                __( 'Add %s UAH more for free shipping', 'company-free-shipping-banner' ),
                wc_price( $this->threshold - $subtotal )
            );
        } else {
            $message = __( 'You got free shipping!', 'company-free-shipping-banner' );
        }

        echo sprintf(
            '<div class="notice">%s</div>',
            wp_kses_post( $message )
        );
    }
}