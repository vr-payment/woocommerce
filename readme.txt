=== vrpayment ===
Contributors: VR Payment GmbH
Tags: payment, vrpayment, e-commerce, invoice, psp
Requires at least: 6.0
Tested up to: 7.1
Stable tag: 3.4.12
License: Apache-2.0
License URI: http://www.apache.org/licenses/LICENSE-2.0

Accept payments in WooCommerce with vrpayment.

== Description ==

Website: [https://www.vr-payment.de](https://www.vr-payment.de)

The plugin offers an easy and convenient way to accept credit cards and all other payment methods, offered by vrpayment fast and securely. The payment forms will be fully integrated in your checkout and for credit cards there is no redirection to a payment page needed anymore. The pages are by default mobile optimized but the look and feel can be changed according the merchants needs.

This plugin will add support for all vrpayment payments methods and connect the vrpayment servers to your WooCommerce webshop.
To use this extension, a vrpayment account is required. Sign up on [vrpayment](https://gateway.vr-payment.de/user/login).

== Documentation ==

Additional documentation for this plugin is available:
[here](https://docs.plugin-documentation.vr-payment.de/vr-payment/woocommerce/3.4.12/docs/en/documentation.html).

== Support ==
Our technical support is available 24/7 at gateway@vr-payment.de or by phone at +49 (0)721 1209-66004.
If you have any questions about your contract, you can contact us Monday through Friday from 8 a.m. to 6 p.m. at haendlerservice@vr-payment.de or by phone at +49 (0)721 1209-66003.
For further information, please visit our [website](https://www.vr-payment.de/hotline).

== Privacy Policy ==

Enquiries about our privacy policy can be made on the [vrpayment privacy policies site](https://en.wallee.com/legal/privacy-policy).

== Terms of use ==

Enquiries about our terms of use can be made on the [vrpayment terms of use site](https://en.wallee.com/legal/agb).

== Source code and build process ==

This plugin ships a compiled WooCommerce Blocks bundle at `assets/js/frontend/blocks/build/index.js`. The human-readable source code is included in `assets/js/frontend/blocks/src/` alongside `webpack.config.js`.

To rebuild the bundle from source:

1. `cd assets/js/frontend/blocks`
2. `npm ci`
3. `npm run build`

This regenerates `build/index.js` and `build/index.asset.php` from the sources included with the plugin.

== External Services ==

This plugin loads a device-identification script from the vrpayment gateway to secure checkout and payment flows.

- **Service:** vrpayment device identification
- **Endpoint/domain:** Base gateway URL (default `https://gateway.vr-payment.de/`), script path `/s/{spaceId}/payment/device.js`
- **Data sent:** `sessionIdentifier` (value from cookie `wc_vrpayment_device_id`, a unique device/session ID) and the configured space ID in the request path; no payment or PII fields are sent by this script
- **When:** Enqueued on cart/checkout page load; the identifier is stored in the browser for up to one year to keep sessions consistent and prevent fraud
- **Purpose:** Device fingerprinting/session continuity to secure transactions
- **Policies:** See the service provider’s terms of use and privacy policy linked below in the “Privacy Policy” and “Terms of use” sections

== Payment Methods ==

For a complete list of payment methods, please refer to the VR-Payment Gateway under “Payment Methods.” Among others, the following payment methods are available:

- **Credit and debit cards:** Visa, Mastercard, AMEX, Diners, Discover, JCB
- **Purchase on account**
- **Buy now, pay later**
- **Wero**
- **PayPal**
- **SEPA (Direct Debit)**

= Minimum Requirements =

* PHP version 5.6 or greater
* WordPress 4.7 up to 6.6
* WooCommerce 3.0.0 up to 9.8.5

= Automatic installation =

1. Install the plugin via Plugins -> New plugin. Search for 'vrpayment'.
2. Activate the 'vrpayment' plugin through the 'Plugins' menu in WordPress
3. Set your vrpayment credentials at WooCommerce -> Settings -> vrpayment (or use the *Settings* link in the Plugins overview)
4. You're done, the active payment methods should be visible in the checkout of your webshop.

= Manual installation =

1. Unpack the downloaded package.
2. Upload the directory to the `/wp-content/plugins/` directory
3. Activate the 'vrpayment' plugin through the 'Plugins' menu in WordPress
4. Set your credentials at WooCommerce -> Settings -> vrpayment (or use the *Settings* link in the Plugins overview)
5. You're done, the active payment methods should be visible in the checkout of your webshop.

== Changelog ==

= 3.4.12 - Novemebr 30th 2026 =
- [Feature] Added GDPR mode which anonomizes transactions in the portal until payment is attempted
- [BugFix] Fixed error when address format is not in the expected data standard
- [Tested Against] PHP 8.4.27
- [Tested Against] Wordpress 7.1.5
- [Tested Against] Woocommerce 11.3.1
- [Tested Against] PHP SDK 4.9.3
