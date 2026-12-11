<?php
/**
 * FRESH Consultant Theme Functions & Setup
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

/**
 * Setup dukungan dasar tema WordPress.
 */
function fc_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary_menu' => __( 'Navigasi Utama', 'fresh-consultant' ),
			'footer_menu'  => __( 'Navigasi Footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Enqueue font, stylesheet, dan script tema.
 */
function fc_enqueue_assets() {
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fc-main-style',
		FC_THEME_URI . '/assets/css/main.css',
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);

	wp_enqueue_script(
		'fc-main-script',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		true
	);

	wp_localize_script(
		'fc-main-script',
		'fcApp',
		array(
			'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
			'nonce'           => wp_create_nonce( 'fc_ajax_nonce' ),
			'catalogUrl'      => home_url( '/' ),
			'registrationUrl' => fc_get_registration_url(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Helper ambil URL halaman Pendaftaran Pelatihan.
 */
function fc_get_registration_url() {
	$page = get_page_by_path( 'pendaftaran' );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/pendaftaran/' );
}

/**
 * Helper ambil URL halaman berdasar slug dengan fallback aman.
 */
function fc_get_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Helper parse textarea per baris jadi array bersih.
 */
function fc_parse_lines( $text ) {
	if ( empty( $text ) ) {
		return array();
	}
	$lines = preg_split( '/\r\n|\r|\n/', trim( (string) $text ) );
	return array_values(
		array_filter(
			array_map( 'trim', $lines ),
			static function ( $line ) {
				return '' !== $line;
			}
		)
	);
}

/**
 * Load modul tema.
 */
require_once FC_THEME_DIR . '/inc/svg-placeholders.php';
require_once FC_THEME_DIR . '/inc/post-types.php';
require_once FC_THEME_DIR . '/inc/seeder.php';
require_once FC_THEME_DIR . '/inc/ajax-handlers.php';
