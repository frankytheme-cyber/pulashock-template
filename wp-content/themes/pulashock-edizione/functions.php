<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/inc/recensioni.php';
require_once __DIR__ . '/inc/home-settings.php';
require_once __DIR__ . '/inc/magazine.php';
require_once __DIR__ . '/inc/metadata.php';

add_action( 'after_setup_theme', function () {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/edizione.css' );
} );
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'pulashock-edizione', get_theme_file_uri( 'assets/edizione.css' ), [], filemtime( __DIR__ . '/assets/edizione.css' ) );
} );

add_action( 'pre_get_posts', function ( $q ) {
    if ( is_admin() || ! $q->is_main_query() || $q->is_feed() || $q->get( 'post_type' ) ) return;
    if ( $q->is_category() || $q->is_tag() ) $q->set( 'post_type', [ 'post', 'recensioni', 'biografie' ] );
} );

add_shortcode( 'edizione_logo', function () {
    if ( has_custom_logo() ) return get_custom_logo();
    return sprintf( '<a class="brand" href="%s"><img src="%s" width="563" height="154" alt="%s"></a>',
        esc_url( home_url( '/' ) ), esc_url( get_theme_file_uri( 'assets/logo.png' ) ), esc_attr( get_bloginfo( 'name' ) ) );
} );

require_once __DIR__ . '/inc/navigation.php';

add_shortcode( 'edizione_footer', function () {
    return '<div class="footline"><a href="' . esc_url( home_url( '/' ) ) . '">Pulashock.it</a> · Hi-Fi e musica ' .
        get_the_privacy_policy_link() . '<a href="' . esc_url( get_feed_link() ) . '">RSS</a></div>';
} );

add_filter( 'document_title_parts', function ( $parts ) {
    if ( is_front_page() && empty( $parts['tagline'] ) ) $parts['tagline'] = 'Recensioni Hi-Fi e musica';
    return $parts;
} );

// When the front page shows posts there is no static page body to render.
add_filter( 'render_block_core/post-content', function ( $html, $block ) {
    return is_home() && is_front_page() && 'static-home' === ( $block['attrs']['className'] ?? '' ) ? '' : $html;
}, 10, 2 );

add_filter( 'frontpage_template_hierarchy', function ( $templates ) {
    return is_home() && is_paged() ? [ 'home.php', 'index.php' ] : $templates;
} );

// Public RSS copies retain the displayed signature without creating local accounts.
add_filter( 'render_block_core/post-author-name', function ( $html, $block, $instance ) {
    $id = $instance->context['postId'] ?? 0;
    $name = $id ? get_post_meta( $id, '_edizione_byline', true ) : '';
    return $name ? '<div class="wp-block-post-author-name">' . esc_html( $name ) . '</div>' : $html;
}, 10, 3 );

// Preserve the public biography routes if no site-level registration exists.
add_action( 'init', function () {
    if ( post_type_exists( 'biografie' ) ) return;
    register_post_type( 'biografie', [
        'labels' => [ 'name' => 'Biografie', 'singular_name' => 'Biografia' ],
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => true,
        'rewrite' => [ 'slug' => 'biografie' ],
        'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'author', 'comments', 'revisions' ],
        'taxonomies' => [ 'category', 'post_tag' ],
    ] );
}, 20 );
