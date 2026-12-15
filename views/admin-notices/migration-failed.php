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
	<p><strong><?php esc_html_e( 'There was an issue executing the database migration for vrpayment.', 'woo-vrpayment' ); ?></strong></p>
	<?php if ( ! empty( $migration_error ) ) : ?>
		<p><code><?php echo wp_kses( $migration_error, array() ); ?></code></p>
	<?php endif; ?>
	<p><?php esc_html_e( 'The migration is retried on every request until it succeeds. Payment methods may not be available until then. Please make sure the database user is allowed to create, alter and rename tables, then reload this page. If the problem persists, contact support and include this message and the WooCommerce logs.', 'woo-vrpayment' ); ?></p>
</div>
