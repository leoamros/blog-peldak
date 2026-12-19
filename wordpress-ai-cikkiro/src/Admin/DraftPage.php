<?php

namespace Pelda\Cikkvazlat\Admin;

use Pelda\Cikkvazlat\Drafts\DraftWriter;

/**
 * Az Eszközök → Cikkvázlat oldal és az űrlap feldolgozása.
 * A kód az első cikk cikkvazlat_ai_oldal() és cikkvazlat_ai_kezelo() függvénye, osztályba rendezve.
 */
final class DraftPage
{
    public function addMenu(): void
    {
        add_management_page(
            'Cikkvázlat AI-jal',
            'Cikkvázlat AI-jal',
            'edit_posts',
            'cikkvazlat',
            [ $this, 'render' ]
        );
    }

    public function render(): void
    {
        echo '<div class="wrap"><h1>Cikkvázlat AI-jal</h1>';

        if ( ! function_exists( 'wp_ai_client_prompt' )
            || ! wp_ai_client_prompt( 'teszt' )->is_supported_for_text_generation() ) {
            echo '<p>Nincs beállított AI-szolgáltató. Kérd meg a rendszergazdát, hogy a Beállítások → Connectors oldalon állítson be egyet.</p></div>';
            return;
        }
        ?>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="cikkvazlat">
            <?php wp_nonce_field( 'cikkvazlat' ); ?>
            <p><label for="tema">Miről szóljon a cikk? Írd le a fő pontokat is.</label></p>
            <textarea id="tema" name="tema" rows="6" class="large-text" required></textarea>
            <?php submit_button( 'Vázlat írása' ); ?>
        </form>
        </div>
        <?php
    }

    public function handle(): void
    {
        if ( ! current_user_can( 'edit_posts' ) ) {
            wp_die( 'Ehhez nincs jogosultságod.', '', [ 'response' => 403 ] );
        }

        check_admin_referer( 'cikkvazlat' );

        $tema = sanitize_textarea_field( wp_unslash( $_POST['tema'] ?? '' ) );

        if ( $tema === '' ) {
            wp_die( 'Adj meg egy témát.' );
        }

        $post_id = ( new DraftWriter() )->write( $tema );

        if ( is_wp_error( $post_id ) ) {
            wp_die( esc_html( $post_id->get_error_message() ) );
        }

        wp_safe_redirect( get_edit_post_link( $post_id, 'raw' ) );
        exit;
    }
}
