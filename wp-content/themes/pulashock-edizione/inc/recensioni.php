<?php
defined( 'ABSPATH' ) || exit;
add_action( 'init', 'edizione_register_recensioni' );

function edizione_register_recensioni() {
	if ( post_type_exists( 'recensioni' ) ) return;
	$labels = [
		'name'                  => _x( 'Recensioni', 'Post Type General Name', 'pulashock-edizione' ),
		'singular_name'         => _x( 'Recensione', 'Post Type Singular Name', 'pulashock-edizione' ),
		'menu_name'             => __( 'Recensioni', 'pulashock-edizione' ),
		'name_admin_bar'        => __( 'Recensione', 'pulashock-edizione' ),
		'archives'              => __( 'Archivio Recensioni', 'pulashock-edizione' ),
		'attributes'            => __( 'Attributi Recensione', 'pulashock-edizione' ),
		'parent_item_colon'     => __( 'Recensione Genitore:', 'pulashock-edizione' ),
		'all_items'             => __( 'Tutte le Recensioni', 'pulashock-edizione' ),
		'add_new_item'          => __( 'Aggiungi Nuova Recensione', 'pulashock-edizione' ),
		'add_new'               => __( 'Aggiungi Nuova', 'pulashock-edizione' ),
		'new_item'              => __( 'Nuova Recensione', 'pulashock-edizione' ),
		'edit_item'             => __( 'Modifica Recensione', 'pulashock-edizione' ),
		'update_item'           => __( 'Aggiorna Recensione', 'pulashock-edizione' ),
		'view_item'             => __( 'Visualizza Recensione', 'pulashock-edizione' ),
		'view_items'            => __( 'Visualizza Recensioni', 'pulashock-edizione' ),
		'search_items'          => __( 'Cerca Recensione', 'pulashock-edizione' ),
		'not_found'             => __( 'Non trovata.', 'pulashock-edizione' ),
		'not_found_in_trash'    => __( 'Non trovata nel cestino.', 'pulashock-edizione' ),
		'featured_image'        => __( 'Immagine in Evidenza', 'pulashock-edizione' ),
		'set_featured_image'    => __( 'Imposta immagine in evidenza', 'pulashock-edizione' ),
		'remove_featured_image' => __( 'Rimuovi immagine in evidenza', 'pulashock-edizione' ),
		'use_featured_image'    => __( 'Usa come immagine in evidenza', 'pulashock-edizione' ),
		'insert_into_item'      => __( 'Inserisci nella recensione', 'pulashock-edizione' ),
		'uploaded_to_this_item' => __( 'Caricato in questa recensione', 'pulashock-edizione' ),
		'items_list'            => __( 'Lista recensioni', 'pulashock-edizione' ),
		'items_list_navigation' => __( 'Navigazione lista recensioni', 'pulashock-edizione' ),
		'filter_items_list'     => __( 'Filtra lista recensioni', 'pulashock-edizione' ),
	];

	$args = [
		'label'               => __( 'Recensione', 'pulashock-edizione' ),
		'description'         => __( 'Recensioni di album musicali.', 'pulashock-edizione' ),
		'labels'              => $labels,
		'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'comments' ],
		'taxonomies'          => [ 'category', 'post_tag' ],
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-star-filled',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => true,
		'can_export'          => true,
		'has_archive'         => true,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest'        => true,
		'rewrite'             => [ 'slug' => 'recensioni' ],
	];

	register_post_type( 'recensioni', $args );
}

