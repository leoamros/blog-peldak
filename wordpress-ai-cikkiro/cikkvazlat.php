<?php
/**
 * Plugin Name:       Cikkvázlat
 * Description:       Cikkvázlatok AI-jal, mindig piszkozatként.
 * Version:           0.2.0
 * Requires at least: 7.0
 * Requires PHP:      8.2
 * Text Domain:       cikkvazlat
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_readable( __DIR__ . '/vendor/autoload.php' ) ) {
    add_action( 'admin_notices', static function (): void {
        echo '<div class="notice notice-error"><p>A Cikkvázlat bővítményből hiányzik a vendor mappa. Futtasd a <code>composer install</code> parancsot.</p></div>';
    } );

    return;
}

require __DIR__ . '/vendor/autoload.php';

( new Pelda\Cikkvazlat\Plugin( __FILE__ ) )->register();
