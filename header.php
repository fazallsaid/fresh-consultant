<?php
/**
 * Header global FRESH Consultant (mendukung mode transparan di Hero Katalog & solid putih di Detail/Pendaftaran).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_catalog_hero = is_front_page() || is_home() || is_post_type_archive( 'pelatihan' ) || is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'sertifikasi_pelatihan', 'lokasi_pelatihan' ) );
$header_class    = $is_catalog_hero ? 'fc-header fc-header--overlay' : 'fc-header fc-header--solid';
$logo_variant    = $is_catalog_hero ? 'light' : 'dark';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="fc-skip-link" href="#main-content">Lewati ke konten utama</a>

<header class="<?php echo esc_attr( $header_class ); ?>" id="site-header" data-overlay="<?php echo $is_catalog_hero ? '1' : '0'; ?>">
	<div class="fc-container fc-header__inner">
		<a class="fc-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Beranda FRESH Consultant">
			<span class="fc-logo-default"><?php fc_render_logo( $logo_variant ); ?></span>
			<?php if ( $is_catalog_hero ) : ?>
				<span class="fc-logo-scrolled" aria-hidden="true"><?php fc_render_logo( 'dark' ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="fc-nav" aria-label="Navigasi Utama">
			<ul class="fc-nav__list">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo ( is_front_page() || is_home() ) ? 'is-current' : ''; ?>">Beranda</a></li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'tentang-kami' ) ); ?>" class="<?php echo is_page( 'tentang-kami' ) ? 'is-current' : ''; ?>">Tentang Kami</a></li>
				<li class="fc-nav__has-dropdown">
					<button type="button" class="fc-nav__dropdown-trigger <?php echo ( is_singular( 'pelatihan' ) || is_post_type_archive( 'pelatihan' ) || is_page( 'pendaftaran' ) ) ? 'is-current' : ''; ?>" aria-expanded="false" aria-controls="fc-pelatihan-submenu">
						<span>Pelatihan</span>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<polyline points="6 9 12 15 18 9"/>
						</svg>
					</button>
					<ul class="fc-nav__dropdown" id="fc-pelatihan-submenu">
						<li><a href="<?php echo esc_url( home_url( '/#section-sertifikasi' ) ); ?>">Program Sertifikasi</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#section-non-sertifikasi' ) ); ?>">Program Non Sertifikasi</a></li>
						<li><a href="<?php echo esc_url( fc_get_registration_url() ); ?>">Pendaftaran Pelatihan</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'artikel' ) ); ?>" class="<?php echo is_page( 'artikel' ) ? 'is-current' : ''; ?>">Artikel</a></li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'aktivitas' ) ); ?>" class="<?php echo is_page( 'aktivitas' ) ? 'is-current' : ''; ?>">Aktivitas</a></li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'kontak' ) ); ?>" class="<?php echo is_page( 'kontak' ) ? 'is-current' : ''; ?>">Kontak</a></li>
			</ul>
		</nav>

		<div class="fc-header__actions">
			<button type="button" class="fc-icon-btn" id="fc-open-search" aria-label="Buka pencarian pelatihan">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<circle cx="11" cy="11" r="8"/>
					<line x1="21" y1="21" x2="16.65" y2="16.65"/>
				</svg>
			</button>
			<a href="<?php echo esc_url( fc_get_registration_url() ); ?>" class="fc-btn fc-btn--primary fc-header__cta">Hubungi Kami</a>
			<button type="button" class="fc-mobile-toggle" id="fc-mobile-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="fc-mobile-drawer">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>

	<div class="fc-mobile-drawer" id="fc-mobile-drawer" hidden>
		<nav class="fc-container" aria-label="Navigasi Mobile">
			<ul class="fc-mobile-nav">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'tentang-kami' ) ); ?>">Tentang Kami</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#section-sertifikasi' ) ); ?>">Pelatihan Sertifikasi</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#section-non-sertifikasi' ) ); ?>">Pelatihan Non Sertifikasi</a></li>
				<li><a href="<?php echo esc_url( fc_get_registration_url() ); ?>">Pendaftaran Pelatihan</a></li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'artikel' ) ); ?>">Artikel</a></li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'aktivitas' ) ); ?>">Aktivitas</a></li>
				<li><a href="<?php echo esc_url( fc_get_page_url( 'kontak' ) ); ?>">Kontak</a></li>
			</ul>
			<a href="<?php echo esc_url( fc_get_registration_url() ); ?>" class="fc-btn fc-btn--primary fc-btn--full">Hubungi Kami</a>
		</nav>
	</div>
</header>

<div class="fc-search-modal" id="fc-search-modal" role="dialog" aria-modal="true" aria-labelledby="fc-search-modal-title" hidden>
	<div class="fc-search-modal__backdrop" data-close-search></div>
	<div class="fc-search-modal__dialog">
		<div class="fc-search-modal__head">
			<h2 id="fc-search-modal-title">Cari Program Pelatihan</h2>
			<button type="button" class="fc-icon-btn fc-icon-btn--dark" data-close-search aria-label="Tutup pencarian">&times;</button>
		</div>
		<form class="fc-search-modal__form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<label class="fc-sr-only" for="fc-modal-search-input">Kata kunci pelatihan</label>
			<input type="search" id="fc-modal-search-input" name="q" placeholder="Contoh: Ahli K3 Umum, TKBT, Forklift..." required>
			<button type="submit" class="fc-btn fc-btn--primary">Cari Pelatihan</button>
		</form>
	</div>
</div>

<div class="fc-toast-region" id="fc-toast-region" aria-live="polite" aria-atomic="true"></div>
