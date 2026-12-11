<?php
/**
 * Halaman Utama / Katalog Program Pelatihan (Design 1.1).
 *
 * @package FreshConsultant
 */

get_header();

$initial_q = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';

$terms_kategori    = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$terms_metode      = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$terms_sertifikasi = get_terms( array( 'taxonomy' => 'sertifikasi_pelatihan', 'hide_empty' => false ) );
$terms_lokasi      = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );

$cert_initial    = fc_get_catalog_section_html( array( 'group' => 'sertifikasi', 'search' => $initial_q ) );
$noncert_initial = fc_get_catalog_section_html( array( 'group' => 'non-sertifikasi', 'search' => $initial_q ) );
?>

<main id="main-content" class="fc-main">
	<section class="fc-catalog-hero">
		<div class="fc-catalog-hero__bg" aria-hidden="true">
			<svg viewBox="0 0 1440 460" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
				<rect width="1440" height="460" fill="#0B192C"/>
				<rect x="80" y="90" width="240" height="370" fill="#132946" opacity="0.55"/>
				<rect x="360" y="140" width="180" height="320" fill="#183357" opacity="0.45"/>
				<rect x="920" y="70" width="260" height="390" fill="#132946" opacity="0.5"/>
				<circle cx="520" cy="180" r="56" fill="#2A4870" opacity="0.45"/>
				<path d="M452 174C452 134 482 106 520 106C558 106 588 134 588 174H452Z" fill="#CBD5E1" opacity="0.22"/>
				<path d="M412 460V304C412 252 458 228 520 228C582 228 628 252 628 304V460H412Z" fill="#1E3A5F" opacity="0.55"/>
				<circle cx="780" cy="196" r="52" fill="#2A4870" opacity="0.45"/>
				<path d="M718 190C718 152 746 126 780 126C814 126 842 152 842 190H718Z" fill="#E2E8F0" opacity="0.25"/>
				<path d="M684 460V316C684 268 726 244 780 244C834 244 876 268 876 316V460H684Z" fill="#162B47" opacity="0.6"/>
			</svg>
		</div>
		<div class="fc-catalog-hero__scrim" aria-hidden="true"></div>
		<div class="fc-container fc-catalog-hero__content">
			<p class="fc-catalog-hero__eyebrow">Program Pelatihan</p>
			<h1 class="fc-catalog-hero__title">Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
		</div>
	</section>

	<section class="fc-catalog-controls" aria-label="Pencarian dan Filter Pelatihan">
		<div class="fc-container">
			<form class="fc-filter-bar" id="fc-catalog-filter-form" role="search">
				<div class="fc-search-row">
					<div class="fc-search-input-wrap">
						<svg class="fc-search-input-wrap__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<circle cx="11" cy="11" r="8"/>
							<line x1="21" y1="21" x2="16.65" y2="16.65"/>
						</svg>
						<label class="fc-sr-only" for="fc-search-input">Cari pelatihan atau kompetensi</label>
						<input type="search" id="fc-search-input" name="search" value="<?php echo esc_attr( $initial_q ); ?>" placeholder="Cari pelatihan atau kompetensi...">
					</div>
					<button type="submit" class="fc-btn fc-btn--primary fc-search-submit">Cari Pelatihan</button>
				</div>

				<div class="fc-filter-pills">
					<div class="fc-select-pill">
						<label class="fc-sr-only" for="fc-filter-kategori">Kategori</label>
						<select id="fc-filter-kategori" name="kategori">
							<option value="">Kategori</option>
							<?php if ( ! is_wp_error( $terms_kategori ) ) : ?>
								<?php foreach ( $terms_kategori as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>

					<div class="fc-select-pill">
						<label class="fc-sr-only" for="fc-filter-metode">Metode</label>
						<select id="fc-filter-metode" name="metode">
							<option value="">Metode</option>
							<?php if ( ! is_wp_error( $terms_metode ) ) : ?>
								<?php foreach ( $terms_metode as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>

					<div class="fc-select-pill">
						<label class="fc-sr-only" for="fc-filter-sertifikasi">Sertifikasi</label>
						<select id="fc-filter-sertifikasi" name="sertifikasi">
							<option value="">Sertifikasi</option>
							<?php if ( ! is_wp_error( $terms_sertifikasi ) ) : ?>
								<?php foreach ( $terms_sertifikasi as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>

					<div class="fc-select-pill">
						<label class="fc-sr-only" for="fc-filter-lokasi">Lokasi</label>
						<select id="fc-filter-lokasi" name="lokasi">
							<option value="">Lokasi</option>
							<?php if ( ! is_wp_error( $terms_lokasi ) ) : ?>
								<?php foreach ( $terms_lokasi as $term ) : ?>
									<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>

					<div class="fc-select-pill">
						<label class="fc-sr-only" for="fc-filter-sort">Urutkan</label>
						<select id="fc-filter-sort" name="sort">
							<option value="date_asc">Urutkan</option>
							<option value="date_asc">Jadwal Terdekat</option>
							<option value="date_desc">Jadwal Terbaru</option>
							<option value="title_asc">Nama A - Z</option>
							<option value="title_desc">Nama Z - A</option>
						</select>
					</div>
				</div>
			</form>

			<div class="fc-catalog-status" id="fc-catalog-error" role="alert" hidden>
				<p>Gagal memuat data pelatihan. Periksa koneksi Anda lalu coba lagi.</p>
				<button type="button" class="fc-btn fc-btn--outline" id="fc-catalog-retry">Coba Lagi</button>
			</div>
		</div>
	</section>

	<section class="fc-catalog-section fc-catalog-section--light" id="section-sertifikasi">
		<div class="fc-container">
			<div class="fc-section-head">
				<h2 class="fc-section-title">Sertifikasi</h2>
				<span class="fc-loading-pill" id="fc-loading-sertifikasi" hidden>Memuat program...</span>
			</div>
			<div class="fc-catalog-results" id="fc-results-sertifikasi">
				<?php echo $cert_initial['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>

	<section class="fc-catalog-section fc-catalog-section--tinted" id="section-non-sertifikasi">
		<div class="fc-container">
			<div class="fc-section-head">
				<h2 class="fc-section-title">Non Sertifikasi</h2>
				<span class="fc-loading-pill" id="fc-loading-non-sertifikasi" hidden>Memuat program...</span>
			</div>
			<div class="fc-catalog-results" id="fc-results-non-sertifikasi">
				<?php echo $noncert_initial['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
