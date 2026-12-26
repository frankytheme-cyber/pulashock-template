<?php
defined( 'ABSPATH' ) || exit;

add_shortcode( 'edizione_breadcrumb', function () {
    $post = get_queried_object();
    if ( ! is_single() || ! ( $post instanceof WP_Post ) ) return '';

    $section_url = '';
    $section_label = '';
    if ( 'post' === $post->post_type ) {
        foreach ( [ 'hi-fi' => 'HI-FI', 'articoli' => 'Articoli' ] as $slug => $label ) {
            if ( has_category( $slug, $post ) ) {
                $section_url = get_category_link( get_category_by_slug( $slug ) );
                $section_label = $label;
                break;
            }
        }
    } else {
        $type = get_post_type_object( $post->post_type );
        $section_url = get_post_type_archive_link( $post->post_type );
        $section_label = $type ? $type->labels->name : '';
    }

    ob_start();
    ?>
    <nav class="article-breadcrumb" aria-label="Percorso di navigazione">
        <ol role="list">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
            <?php if ( $section_url && ! is_wp_error( $section_url ) && $section_label ) : ?>
                <li><span aria-hidden="true">›</span> <a href="<?php echo esc_url( $section_url ); ?>"><?php echo esc_html( $section_label ); ?></a></li>
            <?php endif; ?>
            <li><span aria-hidden="true">›</span> <span aria-current="page"><?php echo esc_html( get_the_title( $post ) ); ?></span></li>
        </ol>
    </nav>
    <?php
    return ob_get_clean();
} );

add_shortcode( 'edizione_topics', function () {
    $link = static function ( $url, $label, $current ) {
        if ( ! $url || is_wp_error( $url ) ) return '';
        return '<a href="' . esc_url( $url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';
    };
    $main = $link( home_url( '/' ), 'Home', is_front_page() );
    foreach ( [ 'hi-fi' => 'HI-FI', 'articoli' => 'Articoli' ] as $slug => $label ) {
        $term = get_category_by_slug( $slug );
        if ( $term ) {
            $main .= $link( get_category_link( $term ), $label, is_category( $term->term_id ) );
        }
    }
    foreach ( [ 'recensioni' => 'Recensioni', 'biografie' => 'Biografie' ] as $type => $label ) {
        $main .= $link( get_post_type_archive_link( $type ), $label, is_post_type_archive( $type ) );
    }
    ob_start();
    ?>
    <nav class="sections" aria-label="Navigazione principale">
        <div class="primary-links"><?php echo $main; ?></div>
        <details class="section-menu" name="edizione-tools">
            <summary>Menu</summary>
            <div class="section-list"><?php echo $main; ?></div>
        </details>
        <details class="find" name="edizione-tools">
            <summary aria-label="Cerca nel magazine"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="m15 15 7 7"/></svg></summary>
            <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="search" name="s" aria-label="Cerca nel magazine" placeholder="Cerca nel magazine" required value="<?php echo get_search_query(); ?>">
                <button type="submit">Cerca</button>
            </form>
        </details>
    </nav>
    <?php
    return ob_get_clean();
} );
