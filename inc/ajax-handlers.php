<?php
/**
 * AJAX Handler untuk Filter Katalog Pelatihan & Submit Form Pendaftaran.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper render 1 kartu pelatihan (dipakai di SSR maupun AJAX response).
 */
function fc_render_training_card( $post_id ) {
	$metode_terms   = wp_get_post_terms( $post_id, 'metode_pelatihan', array( 'fields' => 'names' ) );
	$kategori_terms = wp_get_post_terms( $post_id, 'kategori_pelatihan', array( 'fields' => 'names' ) );
	$lokasi_terms   = wp_get_post_terms( $post_id, 'lokasi_pelatihan', array( 'fields' => 'names' ) );

	$metode_raw   = ! empty( $metode_terms ) ? $metode_terms[0] : 'Online';
	$metode_badge = ( false !== stripos( $metode_raw, 'Offline' ) ) ? 'Offline' : ( ( false !== stripos( $metode_raw, 'Blended' ) ) ? 'Blended' : 'Online' );
	$kategori     = ! empty( $kategori_terms ) ? $kategori_terms[0] : 'K3 & Safety';
	$lokasi       = ! empty( $lokasi_terms ) ? $lokasi_terms[0] : 'Yogyakarta';
	$tanggal      = get_post_meta( $post_id, '_fc_tanggal_label', true ) ?: '12 September 2026';
	?>
	<article class="fc-card">
		<a class="fc-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<div class="fc-card__thumb">
				<span class="fc-card__badge"><?php echo esc_html( $metode_badge ); ?></span>
				<?php fc_render_training_image( $post_id, 'medium', 'fc-card__img' ); ?>
			</div>
			<div class="fc-card__body">
				<h3 class="fc-card__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
				<p class="fc-card__meta">
					<span><?php echo esc_html( $kategori ); ?></span>
					<span class="fc-card__sep" aria-hidden="true">|</span>
					<span><?php echo esc_html( $lokasi ); ?></span>
				</p>
				<p class="fc-card__date">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
						<rect x="3" y="4" width="18" height="18" rx="2"/>
						<line x1="16" y1="2" x2="16" y2="6"/>
						<line x1="8" y1="2" x2="8" y2="6"/>
						<line x1="3" y1="10" x2="21" y2="10"/>
					</svg>
					<span><?php echo esc_html( $tanggal ); ?></span>
				</p>
			</div>
		</a>
	</article>
	<?php
}

/**
 * Helper query & render grid + pagination untuk 1 grup sertifikasi.
 */
function fc_get_catalog_section_html( $args = array() ) {
	$defaults = array(
		'group'    => 'sertifikasi',
		'paged'    => 1,
		'search'   => '',
		'kategori' => '',
		'metode'   => '',
		'lokasi'   => '',
		'sort'     => 'date_asc',
		'per_page' => 12,
	);
	$params   = wp_parse_args( $args, $defaults );

	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'sertifikasi_pelatihan',
			'field'    => 'slug',
			'terms'    => $params['group'],
		),
	);

	if ( ! empty( $params['kategori'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => $params['kategori'],
		);
	}
	if ( ! empty( $params['metode'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'metode_pelatihan',
			'field'    => 'slug',
			'terms'    => $params['metode'],
		);
	}
	if ( ! empty( $params['lokasi'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'lokasi_pelatihan',
			'field'    => 'slug',
			'terms'    => $params['lokasi'],
		);
	}

	$query_args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => (int) $params['per_page'],
		'paged'          => max( 1, (int) $params['paged'] ),
		'tax_query'      => $tax_query,
	);

	if ( ! empty( $params['search'] ) ) {
		$query_args['s'] = $params['search'];
	}

	switch ( $params['sort'] ) {
		case 'title_asc':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'ASC';
			break;
		case 'title_desc':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'DESC';
			break;
		case 'date_desc':
			$query_args['meta_key'] = '_fc_tanggal_mulai';
			$query_args['orderby']  = 'meta_value';
			$query_args['order']    = 'DESC';
			break;
		default:
			$query_args['meta_key'] = '_fc_tanggal_mulai';
			$query_args['orderby']  = 'meta_value';
			$query_args['order']    = 'ASC';
			break;
	}

	$query = new WP_Query( $query_args );

	ob_start();
	if ( $query->have_posts() ) {
		echo '<div class="fc-card-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			fc_render_training_card( get_the_ID() );
		}
		echo '</div>';
		wp_reset_postdata();

		$total_pages = (int) $query->max_num_pages;
		$current     = max( 1, (int) $params['paged'] );
		if ( $total_pages > 1 ) {
			echo '<nav class="fc-pagination" aria-label="Navigasi halaman ' . esc_attr( $params['group'] ) . '" data-group="' . esc_attr( $params['group'] ) . '">';
			$prev_disabled = ( $current <= 1 ) ? ' disabled' : '';
			echo '<button type="button" class="fc-page-btn fc-page-btn--arrow" data-page="' . esc_attr( max( 1, $current - 1 ) ) . '" aria-label="Halaman sebelumnya"' . $prev_disabled . '>&lsaquo;</button>';
			for ( $i = 1; $i <= $total_pages; $i++ ) {
				$active = ( $i === $current ) ? ' is-active' : '';
				echo '<button type="button" class="fc-page-btn' . $active . '" data-page="' . esc_attr( $i ) . '"' . ( $i === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $i ) . '</button>';
			}
			$next_disabled = ( $current >= $total_pages ) ? ' disabled' : '';
			echo '<button type="button" class="fc-page-btn fc-page-btn--arrow" data-page="' . esc_attr( min( $total_pages, $current + 1 ) ) . '" aria-label="Halaman berikutnya"' . $next_disabled . '>&rsaquo;</button>';
			echo '</nav>';
		}
	} else {
		?>
		<div class="fc-empty-state" role="status">
			<p class="fc-empty-state__title">Belum ada program pelatihan yang cocok dengan filter ini.</p>
			<p class="fc-empty-state__desc">Coba ubah kata kunci pencarian atau reset pilihan filter untuk melihat seluruh program tersedia.</p>
			<button type="button" class="fc-btn fc-btn--outline fc-reset-filter-btn">Reset Filter</button>
		</div>
		<?php
	}

	return array(
		'html'  => ob_get_clean(),
		'found' => (int) $query->found_posts,
	);
}

/**
 * AJAX endpoint filter & pagination katalog pelatihan.
 */
function fc_ajax_filter_pelatihan() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$search       = isset( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '';
	$kategori     = isset( $_POST['kategori'] ) ? sanitize_text_field( wp_unslash( $_POST['kategori'] ) ) : '';
	$metode       = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '';
	$sertifikasi  = isset( $_POST['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_POST['sertifikasi'] ) ) : '';
	$lokasi       = isset( $_POST['lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi'] ) ) : '';
	$sort         = isset( $_POST['sort'] ) ? sanitize_text_field( wp_unslash( $_POST['sort'] ) ) : 'date_asc';
	$page_cert    = isset( $_POST['page_sertifikasi'] ) ? absint( $_POST['page_sertifikasi'] ) : 1;
	$page_noncert = isset( $_POST['page_non_sertifikasi'] ) ? absint( $_POST['page_non_sertifikasi'] ) : 1;

	$cert_res = fc_get_catalog_section_html(
		array(
			'group'    => 'sertifikasi',
			'paged'    => $page_cert,
			'search'   => $search,
			'kategori' => $kategori,
			'metode'   => $metode,
			'lokasi'   => $lokasi,
			'sort'     => $sort,
		)
	);

	$noncert_res = fc_get_catalog_section_html(
		array(
			'group'    => 'non-sertifikasi',
			'paged'    => $page_noncert,
			'search'   => $search,
			'kategori' => $kategori,
			'metode'   => $metode,
			'lokasi'   => $lokasi,
			'sort'     => $sort,
		)
	);

	wp_send_json_success(
		array(
			'sertifikasi'        => $cert_res,
			'non_sertifikasi'    => $noncert_res,
			'filter_sertifikasi' => $sertifikasi,
		)
	);
}
add_action( 'wp_ajax_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );
add_action( 'wp_ajax_nopriv_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );

/**
 * AJAX endpoint pendaftaran pelatihan (mendukung form detail 1.2 & multi-step 1.3).
 */
function fc_ajax_submit_pendaftaran() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$source      = isset( $_POST['form_source'] ) ? sanitize_text_field( wp_unslash( $_POST['form_source'] ) ) : 'Detail Pelatihan';
	$nama        = isset( $_POST['nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ) ) : '';
	$perusahaan  = isset( $_POST['nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ) ) : '';
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone       = isset( $_POST['no_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['no_hp'] ) ) : '';
	$judul       = isset( $_POST['judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ) ) : '';
	$peserta     = isset( $_POST['jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ) ) : '1 Peserta';
	$metode      = isset( $_POST['metode_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['metode_pelatihan'] ) ) : '-';
	$sertifikasi = isset( $_POST['jenis_sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_POST['jenis_sertifikasi'] ) ) : '-';
	$tanggal     = isset( $_POST['rencana_tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['rencana_tanggal'] ) ) : '-';
	$lokasi      = isset( $_POST['lokasi_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi_pelatihan'] ) ) : '-';
	$pesan       = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';

	$errors = array();
	if ( empty( $nama ) ) {
		$errors['nama_lengkap'] = 'Nama lengkap wajib diisi.';
	}
	if ( empty( $perusahaan ) ) {
		$errors['nama_perusahaan'] = 'Nama perusahaan wajib diisi.';
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors['email'] = 'Format alamat email tidak valid.';
	}
	if ( empty( $phone ) || ! preg_match( '/^[0-9+\-\s]{9,18}$/', $phone ) ) {
		$errors['no_hp'] = 'Masukkan nomor HP/WhatsApp yang valid (9-18 digit).';
	}
	if ( empty( $judul ) ) {
		$errors['judul_pelatihan'] = 'Judul pelatihan wajib diisi.';
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => 'Mohon periksa kembali data formulir yang ditandai.',
				'errors'  => $errors,
			),
			422
		);
	}

	$summary = sprintf(
		"Sumber Form: %s\nProgram Pelatihan: %s\nJumlah Peserta: %s\nPerusahaan: %s\nNama PIC: %s\nEmail: %s\nNo. HP/WA: %s\nMetode: %s\nSertifikasi: %s\nRencana Tanggal: %s\nLokasi: %s\n\nPesan / Catatan:\n%s",
		$source,
		$judul,
		$peserta,
		$perusahaan,
		$nama,
		$email,
		$phone,
		$metode,
		$sertifikasi,
		$tanggal,
		$lokasi,
		$pesan ?: '-'
	);

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'pendaftaran_masuk',
			'post_status'  => 'publish',
			'post_title'   => $nama . ' - ' . $perusahaan,
			'post_content' => $summary,
		)
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error(
			array(
				'message' => 'Terjadi kendala saat menyimpan pendaftaran. Silakan coba lagi beberapa saat.',
			),
			500
		);
	}

	update_post_meta( $post_id, '_fc_reg_judul', $judul );
	update_post_meta( $post_id, '_fc_reg_email', $email );
	update_post_meta( $post_id, '_fc_reg_phone', $phone );
	update_post_meta( $post_id, '_fc_reg_source', $source );

	wp_send_json_success(
		array(
			'message' => 'Pendaftaran berhasil dikirim! Tim FRESH Consultant akan segera menghubungi Anda melalui email atau WhatsApp.',
			'id'      => $post_id,
		)
	);
}
add_action( 'wp_ajax_fc_submit_pendaftaran', 'fc_ajax_submit_pendaftaran' );
add_action( 'wp_ajax_nopriv_fc_submit_pendaftaran', 'fc_ajax_submit_pendaftaran' );
