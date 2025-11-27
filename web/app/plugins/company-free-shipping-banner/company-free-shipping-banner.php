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
    protected int $threshold;

    public function __construct()
    {
        add_action( 'woocommerce_before_checkout_form', [$this, 'render_notice'], 10 );
        add_action( 'woocommerce_before_cart', [$this, 'render_notice'], 10 );
    }

    
    public function render_notice(): void
    {
        if ( WC()->cart && WC()->cart->is_empty() ) {
            return;
        }

        $subtotal = WC()->cart->get_subtotal();
        $getEnv = env('FREE_SHIPPING_THRESHOLD') ?? 100;
        $x = $subtotal - $getEnv;

        $string = ($subtotal < $getEnv)
            ? sprintf( __( 'Add %s грн more for free shipping', 'text-domain' ), $x )
            : __( 'You got free shipping!', 'text-domain' );

        echo __($string);
    }
}


/*
plan:
1) use WordPress/WooCommerce hooks on cart/checkout -> callback () => +
3) $string = (WC()->cart() < get_from_env(FREE_SHIPPING_THRESHOLD) ? __("Add {$x} грн more for free shipping") : __('string2');
4) $show =  (empty(WC()->cart()) // without any products  ?  false : true;
*/