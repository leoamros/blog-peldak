<?php

namespace Pelda\Cikkvazlat\Drafts;

use WP_Error;

/**
 * A témából vázlatot írat az AI Clienttel, és piszkozatként menti.
 */
final class DraftWriter
{
    public function write( string $tema ): int|WP_Error
    {
        $json = wp_ai_client_prompt( "Írj cikkvázlatot erről a témáról:\n\n" . $tema )
            ->using_system_instruction(
                'Magyar nyelvű szakmai blog szerkesztőjének írsz vázlatot. '
                . 'A tartalom HTML legyen, csak h2, p, ul, li és code elemekkel. '
                . 'Ha egy állításban nem vagy biztos, jelöld [ELLENŐRIZNI] megjegyzéssel.'
            )
            ->using_max_tokens( (int) get_option( 'cikkvazlat_max_tokens', 4000 ) )
            ->as_json_response( [
                'type'       => 'object',
                'properties' => [
                    'title'   => [ 'type' => 'string' ],
                    'content' => [ 'type' => 'string' ],
                ],
                'required'   => [ 'title', 'content' ],
            ] )
            ->generate_text();

        if ( is_wp_error( $json ) ) {
            return $json;
        }

        $vazlat = json_decode( $json, true );

        if ( ! is_array( $vazlat ) || empty( $vazlat['title'] ) || empty( $vazlat['content'] ) ) {
            return new WP_Error( 'cikkvazlat_format', 'A modell válasza nem a várt formátumú.' );
        }

        $post_id = wp_insert_post( wp_slash( [
            'post_title'   => sanitize_text_field( $vazlat['title'] ),
            'post_content' => wp_kses_post( $vazlat['content'] ),
            'post_status'  => 'draft',
            'post_author'  => get_current_user_id(),
        ] ), true );

        if ( is_wp_error( $post_id ) ) {
            return $post_id;
        }

        update_post_meta( $post_id, '_cikkvazlat_ai_tema', $tema );

        return $post_id;
    }
}
