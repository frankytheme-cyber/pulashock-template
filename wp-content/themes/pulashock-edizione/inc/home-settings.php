<?php
defined( 'ABSPATH' ) || exit;

function edizione_home_sections() {
    return [
        'hi_fi' => [ 'label' => 'Hi-Fi', 'count' => 3 ],
        'albums' => [ 'label' => 'Recensioni album', 'count' => 4 ],
        'latest' => [ 'label' => 'Ultimi articoli', 'count' => 6 ],
    ];
}

function edizione_home_sort_fields() {
    return [
        'orderby' => [
            'label' => 'Ordina per',
            'default' => 'date',
            'choices' => [
                'date' => 'Data di pubblicazione',
                'modified' => 'Ultima modifica',
                'title' => 'Titolo',
            ],
        ],
        'order' => [
            'label' => 'Ordine',
            'default' => 'DESC',
            'choices' => [
                'DESC' => 'Decrescente',
                'ASC' => 'Crescente',
            ],
        ],
    ];
}

function edizione_home_featured_post( $id ) {
    $post = $id ? get_post( $id ) : null;
    if ( ! $post || 'publish' !== $post->post_status || '' !== $post->post_password ) return null;
    return in_array( $post->post_type, [ 'post', 'recensioni' ], true ) ? $post : null;
}

function edizione_home_settings() {
    $defaults = [ 'show_featured' => true, 'featured_id' => 0 ];
    foreach ( edizione_home_sections() as $key => $section ) {
        $defaults[ $key . '_visible' ] = true;
        $defaults[ $key . '_title' ] = $section['label'];
        $defaults[ $key . '_count' ] = $section['count'];
        foreach ( edizione_home_sort_fields() as $name => $field ) {
            $defaults[ $key . '_' . $name ] = $field['default'];
        }
    }

    $saved = get_option( 'edizione_home', [] );
    return wp_parse_args( is_array( $saved ) ? $saved : [], $defaults );
}

add_action( 'admin_init', function () {
    register_setting( 'edizione_home', 'edizione_home', [
        'type' => 'array',
        'sanitize_callback' => function ( $input ) {
            $input = is_array( $input ) ? $input : [];
            $featured = edizione_home_featured_post( absint( $input['featured_id'] ?? 0 ) );
            $clean = [
                'show_featured' => ! empty( $input['show_featured'] ),
                'featured_id' => $featured ? $featured->ID : 0,
            ];
            foreach ( edizione_home_sections() as $key => $section ) {
                $title = sanitize_text_field( $input[ $key . '_title' ] ?? '' );
                $count = (int) ( $input[ $key . '_count' ] ?? $section['count'] );
                $clean[ $key . '_visible' ] = ! empty( $input[ $key . '_visible' ] );
                $clean[ $key . '_title' ] = '' === $title ? $section['label'] : $title;
                $clean[ $key . '_count' ] = min( 12, max( 1, $count ) );
                foreach ( edizione_home_sort_fields() as $name => $field ) {
                    $setting = $key . '_' . $name;
                    $value = $input[ $setting ] ?? '';
                    $clean[ $setting ] = is_string( $value ) && isset( $field['choices'][ $value ] ) ? $value : $field['default'];
                }
            }
            return $clean;
        },
    ] );
} );

add_action( 'admin_menu', function () {
    add_theme_page( 'Homepage Pulashock', 'Homepage Pulashock', 'manage_options', 'edizione-home', function () {
        $settings = edizione_home_settings();
        $choices = get_posts( [
            'post_type' => [ 'post', 'recensioni' ],
            'posts_per_page' => -1,
            'has_password' => false,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ] );
        ?>
        <div class="wrap">
            <h1>Homepage Pulashock</h1>
            <p>Gestisci l’apertura e le sezioni della homepage. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Visualizza la homepage</a>.</p>
            <?php settings_errors(); ?>
            <form method="post" action="options.php">
                <?php settings_fields( 'edizione_home' ); ?>
                <h2>In evidenza</h2>
                <p><label><input type="checkbox" name="edizione_home[show_featured]" value="1" <?php checked( $settings['show_featured'] ); ?>> Mostra il contenuto in apertura</label></p>
                <p>
                    <label for="edizione-home-featured">Contenuto in apertura</label><br>
                    <select id="edizione-home-featured" name="edizione_home[featured_id]">
                        <option value="0">Automatico · Ultimo articolo Hi-Fi</option>
                        <?php foreach ( $choices as $item ) : ?>
                            <option value="<?php echo esc_attr( $item->ID ); ?>" <?php selected( $settings['featured_id'], $item->ID ); ?>>
                                <?php echo esc_html( get_the_title( $item ) ?: 'Senza titolo' ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <?php foreach ( edizione_home_sections() as $key => $section ) : ?>
                    <h2><?php echo esc_html( $section['label'] ); ?></h2>
                    <p><label><input type="checkbox" name="edizione_home[<?php echo esc_attr( $key ); ?>_visible]" value="1" <?php checked( $settings[ $key . '_visible' ] ); ?>> Mostra la sezione</label></p>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><label for="edizione-home-<?php echo esc_attr( $key ); ?>-title">Titolo</label></th>
                            <td><input class="regular-text" type="text" id="edizione-home-<?php echo esc_attr( $key ); ?>-title" name="edizione_home[<?php echo esc_attr( $key ); ?>_title]" value="<?php echo esc_attr( $settings[ $key . '_title' ] ); ?>"></td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="edizione-home-<?php echo esc_attr( $key ); ?>-count">Numero di contenuti</label></th>
                            <td><input class="small-text" type="number" min="1" max="12" id="edizione-home-<?php echo esc_attr( $key ); ?>-count" name="edizione_home[<?php echo esc_attr( $key ); ?>_count]" value="<?php echo esc_attr( $settings[ $key . '_count' ] ); ?>" required></td>
                        </tr>
                        <?php foreach ( edizione_home_sort_fields() as $name => $field ) : ?>
                            <?php $setting = $key . '_' . $name; ?>
                            <tr>
                                <th scope="row"><label for="edizione-home-<?php echo esc_attr( $setting ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
                                <td>
                                    <select id="edizione-home-<?php echo esc_attr( $setting ); ?>" name="edizione_home[<?php echo esc_attr( $setting ); ?>]">
                                        <?php foreach ( $field['choices'] as $value => $label ) : ?>
                                            <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $settings[ $setting ], $value ); ?>><?php echo esc_html( $label ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endforeach; ?>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    } );
} );
