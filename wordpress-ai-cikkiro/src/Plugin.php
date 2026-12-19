<?php

namespace Pelda\Cikkvazlat;

use Pelda\Cikkvazlat\Admin\DraftPage;

final class Plugin
{
    public function __construct( private string $file ) {}

    public function register(): void
    {
        $page = new DraftPage();

        add_action( 'admin_menu', [ $page, 'addMenu' ] );
        add_action( 'admin_post_cikkvazlat', [ $page, 'handle' ] );

        register_activation_hook( $this->file, [ self::class, 'activate' ] );
    }

    public static function activate(): void
    {
        add_option( 'cikkvazlat_max_tokens', 4000 );
    }
}
