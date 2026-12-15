<?php
/**
 * Plugin Name: VRPayment
 * Author: VR Payment GmbH
 * Text Domain: vrpayment
 * Domain Path: /languages/
 *
 * VRPayment
 * This plugin will add support for all VRPayment payments methods and connect the VRPayment servers to your WooCommerce webshop (https://www.vr-payment.de).
 *
 * @category Class
 * @package  VRPayment
 * @author   VR Payment GmbH (https://www.vr-payment.de)
 * @license  http://www.apache.org/licenses/LICENSE-2.0 Apache Software License (ASL 2.0)
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="error notice notice-error">
	<p><strong><?php esc_html_e( 'vrpayment is missing required database tables. Payment methods are not available until they are restored.', 'woo-vrpayment' ); ?></strong></p>
	<p><?php esc_html_e( 'Missing tables:', 'woo-vrpayment' ); ?> <code><?php echo esc_html( implode( ', ', $missing_tables ) ); ?></code></p>
	<p><?php esc_html_e( 'Check whether the tables exist under an older name (for example with a "wc_" prefix) and restore them from a backup or rename them. Contact support and include this message and the WooCommerce logs if you need help.', 'woo-vrpayment' ); ?></p>
</div>
