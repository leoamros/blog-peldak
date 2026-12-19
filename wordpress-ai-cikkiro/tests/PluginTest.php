<?php

namespace Pelda\Cikkvazlat\Tests;

use Brain\Monkey\Functions;
use Pelda\Cikkvazlat\Plugin;

final class PluginTest extends TestCase
{
    public function test_it_registers_the_admin_page(): void
    {
        Functions\when( 'register_activation_hook' )->justReturn( null );

        ( new Plugin( '/tmp/cikkvazlat.php' ) )->register();

        self::assertSame( 10, has_action( 'admin_menu', 'Pelda\Cikkvazlat\Admin\DraftPage->addMenu()' ) );
        self::assertSame( 10, has_action( 'admin_post_cikkvazlat', 'Pelda\Cikkvazlat\Admin\DraftPage->handle()' ) );
    }
}
