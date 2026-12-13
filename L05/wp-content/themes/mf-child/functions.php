<?php
/**
 * Hotel Relaxx – child theme for Twenty Twenty-One.
 * Prefiks mf_ zabezpiecza przed konfliktem nazw funkcji.
 */

add_action( 'wp_enqueue_scripts', 'mf_child_enqueue_styles' );
function mf_child_enqueue_styles() {
    wp_enqueue_style(
        'mf-child-style',
        get_stylesheet_uri(),
        array( 'twenty-twenty-one-style' ),
        wp_get_theme()->get( 'Version' )
    );
}

add_action( 'after_setup_theme', 'mf_child_setup' );
function mf_child_setup() {
    load_child_theme_textdomain( 'mf-child', get_stylesheet_directory() . '/languages' );
}

add_filter( 'excerpt_length', 'mf_excerpt_length', 20 );
function mf_excerpt_length( $length ) {
    return 25;
}

add_filter( 'the_content', 'mf_add_note' );
function mf_add_note( $content ) {
    if ( is_single() && in_the_loop() && is_main_query() ) {
        $note = esc_html__( 'Masz pytania? Napisz do nas.', 'mf-child' );
        $url  = esc_url( home_url( '/kontakt/' ) );
        $content .= '<p class="mf-note">' . $note . ' <a href="' . $url . '">'
            . esc_html__( 'Kontakt', 'mf-child' ) . '</a></p>';
    }
    return $content;
}

add_action( 'init', 'mf_register_block_styles' );
function mf_register_block_styles() {
    register_block_style( 'core/button', array(
        'name'         => 'mf-cien',
        'label'        => __( 'Z cieniem', 'mf-child' ),
        'inline_style' => '.wp-block-button.is-style-mf-cien .wp-block-button__link {'
            . ' box-shadow: 0 5px 0 #183b34; }',
    ) );
    register_block_style( 'core/group', array(
        'name'         => 'mf-karta',
        'label'        => __( 'Karta', 'mf-child' ),
        'inline_style' => '.wp-block-group.is-style-mf-karta {'
            . ' border: 1px solid #b8c5bd; padding: 26px;'
            . ' border-radius: 12px; background-color: #fff; }',
    ) );
}

// Rozszerzenie B1–B3: demonstracyjny blok dynamiczny bez kompilacji npm.
add_action( 'init', 'mf_register_info_block' );
function mf_register_info_block() {
    register_block_type( get_stylesheet_directory() . '/blocks/info-firmy' );
}
