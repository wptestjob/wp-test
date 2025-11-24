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
      
    }

    
    public function render_notice(): void
    {
    
    }
}

