<?php
defined( 'ABSPATH' ) || exit;

function edizione_owns_metadata() {
    return ! ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || ! apply_filters( 'edizione_metadata', true ) );
}

// Preserve editorial metadata across edits. Only the modification date follows local changes.
function edizione_imported_seo() {
    if ( ! is_singular() || is_preview() || post_password_required() ) return [];
    $post = get_queried_object();
    $seo = get_post_meta( $post->ID, '_edizione_seo', true );
    if ( ! is_array( $seo ) ) return [];
    if ( ( $seo['snapshot'] ?? '' ) !== $post->post_modified_gmt ) unset( $seo['article:modified_time'] );
    return array_filter( $seo );
}

add_filter( 'pre_get_document_title', function ( $title ) {
    if ( $title || ! edizione_owns_metadata() || get_query_var( 'page' ) > 1 ) return $title;
    $seo = edizione_imported_seo();
    return isset( $seo['title'] ) ? esc_html( $seo['title'] ) : $title;
} );

add_action( 'wp_head', function () {
    if ( is_404() || is_search() || is_preview() || is_feed() || ! edizione_owns_metadata() ) return;
    $home = home_url( '/' );
    $front = is_front_page() && ! is_paged();
    $single = is_singular() && ! $front;
    $post = get_queried_object();
    if ( $single && ( post_password_required( $post ) || ! is_post_publicly_viewable( $post ) ) ) return;

    $url = is_singular() ? wp_get_canonical_url() : get_pagenum_link( max( 1, get_query_var( 'paged' ) ), false );
    $title = wp_get_document_title();
    $desc = $front ? ( get_bloginfo( 'description' ) ?: 'Recensioni hi-fi, prove di ascolto e musica su Pulashock. Esplora le recensioni e gli articoli per argomento.' ) :
        ( $single ? edizione_summary( $post, 28 ) : wp_trim_words( wp_strip_all_tags( get_the_archive_description() ), 28 ) );
    $seo = edizione_imported_seo();
    $desc = $seo['description'] ?? $desc;
    $article = $single && is_singular( [ 'post', 'recensioni', 'biografie' ] );
    $image = $single ? get_the_post_thumbnail_url( $post, 'full' ) : '';
    $site = [ '@type' => 'Organization', '@id' => $home . '#publisher', 'name' => get_bloginfo( 'name' ), 'url' => $home,
        'logo' => wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) ?: get_theme_file_uri( 'assets/logo.png' ) ];
    $node = [
        '@type' => $front ? 'WebSite' : ( $article ? 'Article' : ( $single ? 'WebPage' : 'CollectionPage' ) ),
        'name' => $front ? get_bloginfo( 'name' ) : $title, 'url' => $url,
        'inLanguage' => get_bloginfo( 'language' ), 'publisher' => [ '@id' => $site['@id'] ],
    ];
    if ( $article ) {
        $node['headline'] = wp_strip_all_tags( $post->post_title );
        $node['mainEntityOfPage'] = $url;
        $node['datePublished'] = get_the_date( DATE_W3C, $post );
        $node['dateModified'] = $seo['article:modified_time'] ?? get_the_modified_date( DATE_W3C, $post );
        $byline = get_post_meta( $post->ID, '_edizione_byline', true );
        $node['author'] = $byline ? [ '@type' => 'Person', 'name' => $byline ] : [ '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $post->post_author ), 'url' => get_author_posts_url( $post->post_author ) ];
    }
    if ( $image ) $node['image'] = $image;
    if ( $desc ) {
        $node['description'] = $desc;
        printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
    }
    if ( ! is_singular() ) printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
    foreach ( [ 'title' => $seo['og:title'] ?? $title, 'description' => $seo['og:description'] ?? $desc, 'type' => $article ? 'article' : 'website', 'url' => $url, 'locale' => get_locale(), 'image' => $image, 'site_name' => get_bloginfo( 'name' ) ] as $key => $value ) {
        if ( $value ) printf( "<meta property=\"og:%s\" content=\"%s\">\n", esc_attr( $key ), esc_attr( $value ) );
    }
    foreach ( [ 'card' => $image ? 'summary_large_image' : 'summary', 'title' => $title, 'description' => $desc, 'image' => $image ] as $key => $fallback ) {
        $value = $seo[ 'twitter:' . $key ] ?? $fallback;
        if ( $value ) printf( '<meta name="twitter:%s" content="%s">', esc_attr( $key ), esc_attr( $value ) );
    }
    echo '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => [ $site, $node ] ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES ) . '</script>';
}, 6 );
