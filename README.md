# Live Coding Task (30 min)

We use WordPress with [Bedrock](https://roots.io/bedrock/) and WooCommerce.

Your task:
- Complete the code in the plugin `company-free-shipping-banner`.
- The plugin should show a notice on the cart and checkout pages:
  - If cart subtotal is below FREE_SHIPPING_THRESHOLD (from .env):
    "Add {X} грн more for free shipping"
  - If subtotal is equal or above:
    "You got free shipping!"
- Threshold value must be read from the environment variable FREE_SHIPPING_THRESHOLD.

Requirements:
- Use WooCommerce cart API (WC()->cart).
- Use WordPress/WooCommerce hooks (no direct template edits).
- Do not change composer.json or Bedrock core files.
- Make at least one commit with your changes.

Optional (if you have time):
- Make the notice hidden on empty cart.
- Make the text translatable via __().