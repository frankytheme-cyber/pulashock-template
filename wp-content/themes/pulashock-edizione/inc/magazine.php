<?php
defined( 'ABSPATH' ) || exit;

function edizione_summary( $post, $words = 26 ) {
    if ( post_password_required( $post ) ) return '';
    $text = get_the_excerpt( $post );
    if ( ! has_excerpt( $post ) && has_block( 'group', $post ) ) {
        foreach ( parse_blocks( $post->post_content ) as $block ) {
            if ( 'core/paragraph' === $block['blockName'] && trim( wp_strip_all_tags( $block['innerHTML'] ) ) ) {
                $text = $block['innerHTML'];
                break;
            }
        }
    }
    $summary = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $text ), true ), $words, '…' );
    return preg_replace( '/[,;:.!?]+…$/u', '…', $summary );
}

function edizione_story( $post, $lead = false ) {
    $url = get_permalink( $post );
    $photo = get_the_post_thumbnail( $post, $lead ? 'large' : 'medium_large', [
        'alt' => '', 'loading' => $lead ? 'eager' : 'lazy',
        'fetchpriority' => $lead ? 'high' : 'auto',
        'sizes' => $lead ? '(max-width: 760px) 94vw, (max-width: 1280px) 50vw, 630px' : '(max-width: 760px) 32vw, 380px',
    ] );
    if ( ! $photo && $lead ) $photo = '<img alt="" width="900" height="660" src="' . esc_url( get_theme_file_uri( 'assets/solchi.svg' ) ) . '">';
    $tag = $lead ? 'h1' : 'h3';
    ?>
    <article class="<?php echo $lead ? 'cover' : 'story'; ?>">
        <?php if ( $photo ) : ?><div class="art"><?php echo $photo; ?></div><?php endif; ?>
        <div class="story-text">
            <<?php echo $tag; ?>><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $post ) ?: 'Leggi articolo' ); ?></a></<?php echo $tag; ?>>
            <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y', $post ) ); ?></time>
            <?php if ( $lead ) : ?>
                <p><?php echo esc_html( edizione_summary( $post ) ); ?></p>
                <span class="read"><?php echo preg_match( '/\brecension[ei]\b/iu', $post->post_title ) || 'recensioni' === $post->post_type ? 'Leggi la recensione' : 'Leggi l’articolo'; ?> <svg width="26" height="18" viewBox="0 0 26 18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 9h23m-8-8 8 8-8 8"/></svg></span>
            <?php endif; ?>
        </div>
    </article>
    <?php
}

add_shortcode( 'edizione_magazine', function () {
    $settings = edizione_home_settings();
    $hi_fi = get_category_by_slug( 'hi-fi' );
    $lead = $settings['show_featured'] ? edizione_home_featured_post( $settings['featured_id'] ) : null;
    if ( $settings['show_featured'] && ! $lead && $hi_fi ) {
        $featured = get_posts( [
            'post_type' => 'post',
            'cat' => $hi_fi->term_id,
            'numberposts' => 1,
            'has_password' => false,
        ] );
        $lead = $featured[0] ?? null;
    }

    $equipment = $hi_fi && $settings['hi_fi_visible'] ? get_posts( [
        'post_type' => 'post',
        'cat' => $hi_fi->term_id,
        'numberposts' => $settings['hi_fi_count'],
        'orderby' => $settings['hi_fi_orderby'],
        'order' => $settings['hi_fi_order'],
        'post__not_in' => $lead ? [ $lead->ID ] : [],
        'has_password' => false,
    ] ) : [];

    $albums = $settings['albums_visible'] ? get_posts( [
        'post_type' => 'recensioni',
        'numberposts' => $settings['albums_count'],
        'orderby' => $settings['albums_orderby'],
        'order' => $settings['albums_order'],
        'post__not_in' => $lead ? [ $lead->ID ] : [],
        'has_password' => false,
    ] ) : [];
    $featured_ids = wp_list_pluck( $equipment, 'ID' );
    if ( $lead ) $featured_ids[] = $lead->ID;
    $posts = $settings['latest_visible'] ? get_posts( [
        'numberposts' => $settings['latest_count'],
        'orderby' => $settings['latest_orderby'],
        'order' => $settings['latest_order'],
        'post__not_in' => $featured_ids,
        'has_password' => false,
    ] ) : [];
    $blog = get_option( 'page_for_posts' );
    ob_start();
    if ( $lead ) edizione_story( $lead, true );
    else echo '<h1>Hi-Fi e musica</h1>';
    foreach ( [
        [ $settings['hi_fi_title'], $equipment, $hi_fi ? get_category_link( $hi_fi ) : '', 'Tutti gli articoli Hi-Fi' ],
        [ $settings['albums_title'], $albums, get_post_type_archive_link( 'recensioni' ), 'Tutte le recensioni' ],
        [ $settings['latest_title'], $posts, $blog ? get_permalink( $blog ) : '', 'Tutti gli articoli' ],
    ] as list( $title, $items, $link, $link_label ) ) {
        if ( ! $items ) continue;
        echo '<section class="shelf"><div class="rule"><h2>' . esc_html( $title ) . '</h2>';
        if ( $link && ! is_wp_error( $link ) ) echo '<a href="' . esc_url( $link ) . '">' . esc_html( $link_label ) . '</a>';
        echo '</div><div class="stories">';
        foreach ( $items as $item ) edizione_story( $item );
        echo '</div></section>';
    }
    if ( is_home() && $settings['latest_visible'] ) the_posts_pagination( [ 'prev_text' => 'Precedenti', 'next_text' => 'Successivi' ] );
    return ob_get_clean();
} );

// Surface the size of the current archive, including filtered result sets.
add_shortcode( 'edizione_count', function () {
    global $wp_query;
    $total = (int) $wp_query->found_posts;
    return sprintf( '<span class="archive-count">%s %s</span>', esc_html( number_format_i18n( $total ) ), 1 === $total ? 'risultato' : 'risultati' );
} );

function edizione_amazon_offer( $post ) {
    if ( ! in_array( $post->post_type, [ 'post', 'recensioni' ], true ) ) return [];

    $html = new WP_HTML_Tag_Processor( $post->post_content );
    while ( $html->next_tag( [ 'tag_name' => 'A', 'class_name' => 'wp-block-button__link' ] ) ) {
        $url = $html->get_attribute( 'href' );
        if ( ! is_string( $url ) ) continue;

        $parts = wp_parse_url( $url );
        $host = strtolower( $parts['host'] ?? '' );
        if ( 'https' !== ( $parts['scheme'] ?? '' ) ) continue;

        $short_link = in_array( $host, [ 'amzn.to', 'amzn.eu' ], true );
        $product_link = in_array( $host, [ 'amazon.it', 'www.amazon.it' ], true )
            && preg_match( '~/(?:dp|gp/product)/[a-z0-9]{10}(?:/|$)~i', $parts['path'] ?? '' );
        if ( ! $short_link && ! $product_link ) continue;

        wp_parse_str( $parts['query'] ?? '', $query );
        return [
            'url' => $url,
            'affiliate' => $short_link || ! empty( $query['tag'] ),
        ];
    }
    return [];
}

add_shortcode( 'edizione_related', function () {
    $current = get_queried_object();
    if ( ! is_single() || ! ( $current instanceof WP_Post ) || post_password_required( $current ) ) {
        return '';
    }

    // The article footer already links to the previous and next posts.
    $excluded = [ $current->ID ];
    foreach ( [ get_previous_post(), get_next_post() ] as $adjacent ) {
        if ( $adjacent instanceof WP_Post ) {
            $excluded[] = $adjacent->ID;
        }
    }

    $query = [
        'post_type' => $current->post_type,
        'post__not_in' => $excluded,
        'numberposts' => 2,
        'has_password' => false,
    ];
    $tags = wp_get_post_tags( $current->ID, [ 'fields' => 'ids' ] );
    $related = $tags && ! is_wp_error( $tags ) ? get_posts( $query + [ 'tag__in' => $tags ] ) : [];
    $categories = wp_get_post_categories( $current->ID );
    if ( count( $related ) < 2 && $categories ) {
        $query['post__not_in'] = array_merge( $query['post__not_in'], wp_list_pluck( $related, 'ID' ) );
        $query['numberposts'] = 2 - count( $related );
        $related = array_merge( $related, get_posts( $query + [ 'category__in' => $categories ] ) );
    }

    $heading = 'Da leggere anche';
    if ( ! $related && 'recensioni' === $current->post_type ) {
        $related = get_posts( $query );
        $heading = 'Altre recensioni di album';
    }
    $offer = edizione_amazon_offer( $current );
    if ( ! $related && ! $offer ) return '';

    ob_start();
    ?>
    <aside class="article-sidebar" aria-label="Approfondimenti">
        <?php if ( $offer ) : ?>
            <section class="sidebar-offer" aria-labelledby="sidebar-offer-title">
                <h2 id="sidebar-offer-title"><?php echo 'recensioni' === $current->post_type ? 'L’album su Amazon' : 'Il prodotto su Amazon'; ?></h2>
                <a class="sidebar-offer-link" href="<?php echo esc_url( $offer['url'] ); ?>" rel="<?php echo $offer['affiliate'] ? 'sponsored' : 'nofollow'; ?>">Vedi disponibilità <span aria-hidden="true">&#x2197;&#xFE0E;</span></a>
                <?php if ( $offer['affiliate'] ) : ?><p>Il link può essere affiliato.</p><?php endif; ?>
            </section>
        <?php endif; ?>
        <?php if ( $related ) : ?>
        <section class="sidebar-related" aria-labelledby="sidebar-related-title">
            <h2 id="sidebar-related-title"><?php echo esc_html( $heading ); ?></h2>
            <ul>
                <?php foreach ( $related as $item ) : ?>
                    <li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>">
                        <?php echo get_the_post_thumbnail( $item, 'thumbnail', [ 'alt' => '', 'loading' => 'lazy', 'sizes' => '56px' ] ); ?>
                        <span><?php echo esc_html( get_the_title( $item ) ?: 'Leggi articolo' ); ?></span>
                    </a></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>
    </aside>
    <?php
    return ob_get_clean();
} );

add_shortcode( 'edizione_duration', function () {
    $post = get_queried_object();
    if ( ! ( $post instanceof WP_Post ) || post_password_required( $post ) ) return '';
    $copy = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
    $words = preg_match_all( '/[\p{L}\p{N}]+/u', $copy );
    if ( ! $words ) return '';
    return '<span class="duration">' . (int) ceil( $words / 220 ) . ' min di lettura</span>';
} );

add_action( 'wp_enqueue_scripts', function () {
    if ( ! is_single() || false === strpos( get_post_field( 'post_content', get_queried_object_id() ), 'id="indice"' ) ) return;
    wp_enqueue_script( 'edizione-index', get_theme_file_uri( 'assets/indice.js' ), [], wp_get_theme()->get( 'Version' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
} );
