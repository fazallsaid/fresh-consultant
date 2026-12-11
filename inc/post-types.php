<?php
/**
 * Registrasi CPT Pelatihan, CPT Pendaftaran, Taxonomies, dan Meta Box.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daftarkan CPT Pelatihan dan Pendaftaran Masuk beserta 4 taxonomy filter.
 */
function fc_register_post_types_and_taxonomies() {
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'          => __( 'Program Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Pelatihan Baru', 'fresh-consultant' ),
				'edit_item'     => __( 'Edit Pelatihan', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'pendaftaran_masuk',
		array(
			'labels'          => array(
				'name'          => __( 'Pendaftaran Masuk', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-clipboard',
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
		)
	);

	$taxonomies = array(
		'kategori_pelatihan'    => array( 'Kategori', 'kategori-pelatihan' ),
		'metode_pelatihan'      => array( 'Metode', 'metode-pelatihan' ),
		'sertifikasi_pelatihan' => array( 'Sertifikasi', 'sertifikasi-pelatihan' ),
		'lokasi_pelatihan'      => array( 'Lokasi', 'lokasi-pelatihan' ),
	);

	foreach ( $taxonomies as $slug => $info ) {
		register_taxonomy(
			$slug,
			'pelatihan',
			array(
				'label'             => $info[0],
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => $info[1] ),
			)
		);
	}
}
add_action( 'init', 'fc_register_post_types_and_taxonomies' );

/**
 * Meta Box detail program pelatihan untuk halaman Design 1.2.
 */
function fc_add_pelatihan_metaboxes() {
	add_meta_box(
		'fc_pelatihan_details',
		__( 'Detail Program Pelatihan (FRESH Consultant)', 'fresh-consultant' ),
		'fc_render_pelatihan_metabox',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_metaboxes' );

function fc_render_pelatihan_metabox( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

	$fields = array(
		'_fc_badge_sertifikat' => get_post_meta( $post->ID, '_fc_badge_sertifikat', true ),
		'_fc_tanggal_mulai'    => get_post_meta( $post->ID, '_fc_tanggal_mulai', true ),
		'_fc_tanggal_label'    => get_post_meta( $post->ID, '_fc_tanggal_label', true ),
		'_fc_tempat'           => get_post_meta( $post->ID, '_fc_tempat', true ),
		'_fc_modul_dasar'      => get_post_meta( $post->ID, '_fc_modul_dasar', true ),
		'_fc_modul_inti'       => get_post_meta( $post->ID, '_fc_modul_inti', true ),
		'_fc_modul_penunjang'  => get_post_meta( $post->ID, '_fc_modul_penunjang', true ),
		'_fc_persyaratan'      => get_post_meta( $post->ID, '_fc_persyaratan', true ),
		'_fc_fasilitas'        => get_post_meta( $post->ID, '_fc_fasilitas', true ),
		'_fc_training_method'  => get_post_meta( $post->ID, '_fc_training_method', true ),
		'_fc_jadwal_json'      => get_post_meta( $post->ID, '_fc_jadwal_json', true ),
	);
	?>
	<style>
		.fc-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		.fc-meta-field { margin-bottom: 12px; }
		.fc-meta-field label { display: block; font-weight: 600; margin-bottom: 4px; }
		.fc-meta-field input, .fc-meta-field textarea { width: 100%; }
	</style>
	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_badge_sertifikat">Highlight Sertifikat (Hero)</label>
			<input type="text" id="fc_badge_sertifikat" name="_fc_badge_sertifikat" value="<?php echo esc_attr( $fields['_fc_badge_sertifikat'] ); ?>" placeholder="Termasuk Sertifikat Kompetensi KEMNAKER RI">
		</div>
		<div class="fc-meta-field">
			<label for="fc_tanggal_label">Label Tanggal Tampil</label>
			<input type="text" id="fc_tanggal_label" name="_fc_tanggal_label" value="<?php echo esc_attr( $fields['_fc_tanggal_label'] ); ?>" placeholder="2 - 4 September 2026">
		</div>
		<div class="fc-meta-field">
			<label for="fc_tanggal_mulai">Tanggal Mulai (YYYY-MM-DD, untuk sorting)</label>
			<input type="date" id="fc_tanggal_mulai" name="_fc_tanggal_mulai" value="<?php echo esc_attr( $fields['_fc_tanggal_mulai'] ); ?>">
		</div>
		<div class="fc-meta-field">
			<label for="fc_tempat">Tempat / Venue</label>
			<input type="text" id="fc_tempat" name="_fc_tempat" value="<?php echo esc_attr( $fields['_fc_tempat'] ); ?>" placeholder="Training Center Yogyakarta">
		</div>
	</div>
	<p class="description">Pisahkan setiap item list dengan baris baru (Enter).</p>
	<div class="fc-meta-field">
		<label for="fc_modul_dasar">Modul: Kelompok Dasar (1 baris = 1 materi)</label>
		<textarea id="fc_modul_dasar" name="_fc_modul_dasar" rows="3"><?php echo esc_textarea( $fields['_fc_modul_dasar'] ); ?></textarea>
	</div>
	<div class="fc-meta-field">
		<label for="fc_modul_inti">Modul: Kelompok Inti (1 baris = 1 materi)</label>
		<textarea id="fc_modul_inti" name="_fc_modul_inti" rows="5"><?php echo esc_textarea( $fields['_fc_modul_inti'] ); ?></textarea>
	</div>
	<div class="fc-meta-field">
		<label for="fc_modul_penunjang">Modul: Kelompok Penunjang (1 baris = 1 materi)</label>
		<textarea id="fc_modul_penunjang" name="_fc_modul_penunjang" rows="3"><?php echo esc_textarea( $fields['_fc_modul_penunjang'] ); ?></textarea>
	</div>
	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_persyaratan">Persyaratan Peserta</label>
			<textarea id="fc_persyaratan" name="_fc_persyaratan" rows="4"><?php echo esc_textarea( $fields['_fc_persyaratan'] ); ?></textarea>
		</div>
		<div class="fc-meta-field">
			<label for="fc_fasilitas">Fasilitas</label>
			<textarea id="fc_fasilitas" name="_fc_fasilitas" rows="4"><?php echo esc_textarea( $fields['_fc_fasilitas'] ); ?></textarea>
		</div>
	</div>
	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_training_method">Training Method</label>
			<textarea id="fc_training_method" name="_fc_training_method" rows="4"><?php echo esc_textarea( $fields['_fc_training_method'] ); ?></textarea>
		</div>
		<div class="fc-meta-field">
			<label for="fc_jadwal_json">Jadwal Tersedia (Format per baris: Tanggal | Tempat | Kota)</label>
			<textarea id="fc_jadwal_json" name="_fc_jadwal_json" rows="4"><?php echo esc_textarea( $fields['_fc_jadwal_json'] ); ?></textarea>
		</div>
	</div>
	<?php
}

function fc_save_pelatihan_metabox( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array( '_fc_badge_sertifikat', '_fc_tanggal_mulai', '_fc_tanggal_label', '_fc_tempat' );
	foreach ( $text_fields as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}

	$textarea_fields = array(
		'_fc_modul_dasar',
		'_fc_modul_inti',
		'_fc_modul_penunjang',
		'_fc_persyaratan',
		'_fc_fasilitas',
		'_fc_training_method',
		'_fc_jadwal_json',
	);
	foreach ( $textarea_fields as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_metabox' );

/**
 * Kolom admin kustom untuk memantau Pendaftaran Masuk.
 */
function fc_pendaftaran_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => 'Pemohon / Perusahaan',
		'fc_program' => 'Program Pelatihan',
		'fc_kontak'  => 'Kontak',
		'fc_source'  => 'Sumber Form',
		'date'       => 'Tanggal Masuk',
	);
}
add_filter( 'manage_pendaftaran_masuk_posts_columns', 'fc_pendaftaran_columns' );

function fc_pendaftaran_column_content( $column, $post_id ) {
	if ( 'fc_program' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_fc_reg_judul', true ) ?: '-' );
	} elseif ( 'fc_kontak' === $column ) {
		$email = get_post_meta( $post_id, '_fc_reg_email', true );
		$phone = get_post_meta( $post_id, '_fc_reg_phone', true );
		echo esc_html( trim( $email . ' / ' . $phone, ' /' ) ?: '-' );
	} elseif ( 'fc_source' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_fc_reg_source', true ) ?: 'Form' );
	}
}
add_action( 'manage_pendaftaran_masuk_posts_custom_column', 'fc_pendaftaran_column_content', 10, 2 );
