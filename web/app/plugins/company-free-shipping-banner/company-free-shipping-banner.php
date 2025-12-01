<?php
/**
 * Plugin Name: Company Free Shipping Banner
 * Description: Shows a dynamic free shipping notice on cart & checkout pages.
 */

namespace Company\FreeShippingBanner;


use App\Helpers\Html; // Abstract helper.

use function Env\env;
use function App\logger; // Abstract logger.

defined( 'ABSPATH' ) || exit;

class Plugin
{
	/**
	 * The threshold value.
	 * @var float|null
	 */
    protected ?float $threshold = null;

    public function __construct()
    {
		// Loading the pre-defined threshold from .env file.
	    $this->threshold = ( env( 'FREE_SHIPPING_THRESHOLD' ) ?? null );

		// Adding the notice to the cart page.
	    add_action( 'woocommerce_before_cart_contents', [ $this, 'render_notice' ] );
    }

	/**
	 * The method returns the threshold value.
	 * @return float|null
	 */
	public function get_threshold() : ?float {
		return $this->threshold;
	}

	/**
	 * Renders a notice in the cart page based on cart subtotal and a predefined free shipping threshold.
	 *
	 * The method checks if WooCommerce and its cart functionalities are available. It validates the cart's
	 * contents and the presence of a configured shipping threshold. If the cart subtotal is below the threshold,
	 * the method displays a notice encouraging the user to add more products to qualify for free shipping.
	 * Conversely, if the subtotal meets or exceeds the threshold, a congratulatory free shipping notice is displayed.
	 *
	 * @return void
	 */
    public function render_notice(): void
    {
		// Bail.
		if ( ! function_exists( 'WC' ) ) {
			logger( 'debug', '[Plugin::render_notice] WC() is not defined yet.' );
			return;
		}

		// Bail, if doesn't exist.
		if ( ! isset( WC()->cart ) ) {
			logger( 'debug', '[Plugin::render_notice] Cart is not available.' );
			return;
		}

	    // Bail, if cart is empty.
	    if ( empty( WC()->cart->get_cart_contents() ) ) {
		    logger( 'debug', '[Plugin::render_notice] Cart is not available.' );
		    return;
	    }

		// Casting the threshold to float.
		$threshold = (float) $this->get_threshold();

		// Bail, if a threshold is not set.
		if ( empty( $threshold ) ) {
			return;
		}

		// Getting the cart subtotal.
	    $cart_subtotal = (float) WC()->cart->get_cart_subtotal();

	    // Bail, if cart subtotal is less than a threshold.
	    if ( $cart_subtotal < $threshold ) {
		    // Rendering the notice for the customer to add more products.
		    Html::render(
			    'p',
			    Html::get(
				    'b',
				    sprintf(
					    __( "Dear customer, to get a free shipping you should add more products for %s.", 'company-free-shipping-banner' ),
					    wc_price( $threshold - $cart_subtotal )
				    )
			    )
		    );

		    return;
	    }

	    // Rendering the congratulatory notice.
	    Html::render(
		    'p',
		    Html::get(
			    'b',
			    __( "Congratulations! Free shipping available!", 'company-free-shipping-banner' )
		    )
	    );
    }
}
