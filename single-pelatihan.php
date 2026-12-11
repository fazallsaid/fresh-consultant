<?php
/**
 * Halaman Detail Pelatihan (Design 1.2).
 *
 * @package FreshConsultant
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id        = get_the_ID();
	$badge_text     = get_post_meta( $post_id, '_fc_badge_sertifikat', true ) ?: 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
	$tanggal_label  = get_post_meta( $post_id, '_fc_tanggal_label', true ) ?: '2 - 4 September 2026';
	$metode_terms   = wp_get_post_terms( $post_id, 'metode_pelatihan', array( 'fields' => 'names' ) );
	$lokasi_terms   = wp_get_post_terms( $post_id, 'lokasi_pelatihan', array( 'fields' => 'names' ) );
	$metode_label   = ! empty( $metode_terms ) ? $metode_terms[0] : 'Tatap Muka (Offline)';
	$lokasi_label   = ! empty( $lokasi_terms ) ? $lokasi_terms[0] : 'Yogyakarta';

	$modul_dasar     = fc_parse_lines( get_post_meta( $post_id, '_fc_modul_dasar', true ) );
	$modul_inti      = fc_parse_lines( get_post_meta( $post_id, '_fc_modul_inti', true ) );
	$modul_penunjang = fc_parse_lines( get_post_meta( $post_id, '_fc_modul_penunjang', true ) );
	$persyaratan     = fc_parse_lines( get_post_meta( $post_id, '_fc_persyaratan', true ) );
	$fasilitas       = fc_parse_lines( get_post_meta( $post_id, '_fc_fasilitas', true ) );
	$methods         = fc_parse_lines( get_post_meta( $post_id, '_fc_training_method', true ) );
	$jadwal_lines    = fc_parse_lines( get_post_meta( $post_id, '_fc_jadwal_json', true ) );

	$modul_groups = array(
		array( 'id' => 'modul-dasar', 'label' => 'Kelompok Dasar', 'items' => $modul_dasar ),
		array( 'id' => 'modul-inti', 'label' => 'Kelompok Inti', 'items' => $modul_inti ),
		array( 'id' => 'modul-penunjang', 'label' => 'Kelompok Penunjang', 'items' => $modul_penunjang ),
	);
	?>

<main id="main-content" class="fc-main fc-detail-page">
	<section class="fc-detail-hero">
		<div class="fc-container fc-detail-hero__grid">
			<div class="fc-detail-hero__info">
				<h1 class="fc-detail-hero__title"><?php the_title(); ?></h1>
				<div class="fc-detail-hero__callout">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
						<circle cx="12" cy="12" r="10"/>
						<polyline points="8 12.5 11 15.5 16.5 9.5"/>
					</svg>
					<span><?php echo esc_html( $badge_text ); ?></span>
				</div>
				<div class="fc-detail-hero__actions">
					<a href="#form-daftar-cepat" class="fc-btn fc-btn--primary">Daftar Pelatihan Sekarang</a>
				</div>
			</div>
			<div class="fc-detail-hero__media">
				<?php fc_render_training_image( $post_id, 'large', 'fc-detail-hero__img' ); ?>
			</div>
		</div>
	</section>

	<section class="fc-detail-meta-strip" aria-label="Ringkasan Pelaksanaan">
		<div class="fc-container fc-detail-meta-strip__grid">
			<div class="fc-meta-item">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<rect x="3" y="4" width="18" height="18" rx="2"/>
					<line x1="16" y1="2" x2="16" y2="6"/>
					<line x1="8" y1="2" x2="8" y2="6"/>
					<line x1="3" y1="10" x2="21" y2="10"/>
				</svg>
				<span><?php echo esc_html( $tanggal_label ); ?></span>
			</div>
			<div class="fc-meta-item">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
					<circle cx="9" cy="7" r="4"/>
					<path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
					<path d="M16 3.13a4 4 0 0 1 0 7.75"/>
				</svg>
				<span><?php echo esc_html( $metode_label ); ?></span>
			</div>
			<div class="fc-meta-item">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
					<circle cx="12" cy="10" r="3"/>
				</svg>
				<span><?php echo esc_html( $lokasi_label ); ?></span>
			</div>
		</div>
	</section>

	<nav class="fc-detail-tabs" aria-label="Navigasi Bagian Detail Pelatihan">
		<div class="fc-container fc-detail-tabs__inner">
			<a href="#overview" class="fc-detail-tab is-active">Overview</a>
			<a href="#kurikulum" class="fc-detail-tab">Kurikulum</a>
			<a href="#persyaratan" class="fc-detail-tab">Persyaratan</a>
			<a href="#fasilitas" class="fc-detail-tab">Fasilitas</a>
			<a href="#training-method" class="fc-detail-tab">Training Method</a>
			<a href="#jadwal" class="fc-detail-tab">Jadwal</a>
		</div>
	</nav>

	<section class="fc-detail-body">
		<div class="fc-container fc-detail-body__grid">
			<div class="fc-detail-content">
				<article id="overview" class="fc-detail-block">
					<h2 class="fc-detail-heading">Tentang Pelatihan</h2>
					<div class="fc-prose">
						<?php the_content(); ?>
					</div>
				</article>

				<article id="kurikulum" class="fc-detail-block">
					<h2 class="fc-detail-heading">Modul yang Dipelajari</h2>
					<div class="fc-accordion-stack">
						<?php foreach ( $modul_groups as $group ) : ?>
							<?php if ( empty( $group['items'] ) ) { continue; } ?>
							<div class="fc-accordion is-open">
								<button type="button" class="fc-accordion__trigger" aria-expanded="true" aria-controls="<?php echo esc_attr( $group['id'] ); ?>">
									<span><?php echo esc_html( $group['label'] ); ?></span>
									<svg class="fc-accordion__chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
										<polyline points="18 15 12 9 6 15"/>
									</svg>
								</button>
								<div class="fc-accordion__panel" id="<?php echo esc_attr( $group['id'] ); ?>">
									<ul class="fc-check-list">
										<?php foreach ( $group['items'] as $item ) : ?>
											<li>
												<span class="fc-check-icon" aria-hidden="true">
													<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
														<circle cx="12" cy="12" r="10"/>
														<polyline points="8 12.5 11 15.5 16.5 9.5"/>
													</svg>
												</span>
												<span><?php echo esc_html( $item ); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</article>

				<?php if ( ! empty( $persyaratan ) ) : ?>
				<article id="persyaratan" class="fc-detail-block">
					<h2 class="fc-detail-heading">Persyaratan Peserta</h2>
					<div class="fc-list-card">
						<ul class="fc-check-list">
							<?php foreach ( $persyaratan as $req ) : ?>
								<li>
									<span class="fc-check-icon" aria-hidden="true">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
											<circle cx="12" cy="12" r="10"/>
											<polyline points="8 12.5 11 15.5 16.5 9.5"/>
										</svg>
									</span>
									<span><?php echo esc_html( $req ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</article>
				<?php endif; ?>

				<?php if ( ! empty( $fasilitas ) ) : ?>
				<article id="fasilitas" class="fc-detail-block">
					<h2 class="fc-detail-heading">Fasilitas</h2>
					<div class="fc-list-card">
						<ul class="fc-check-list">
							<?php foreach ( $fasilitas as $fas ) : ?>
								<li>
									<span class="fc-check-icon" aria-hidden="true">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
											<circle cx="12" cy="12" r="10"/>
											<polyline points="8 12.5 11 15.5 16.5 9.5"/>
										</svg>
									</span>
									<span><?php echo esc_html( $fas ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</article>
				<?php endif; ?>

				<?php if ( ! empty( $methods ) ) : ?>
				<article id="training-method" class="fc-detail-block">
					<h2 class="fc-detail-heading">Training Method</h2>
					<div class="fc-list-card">
						<ul class="fc-check-list">
							<?php foreach ( $methods as $m ) : ?>
								<li>
									<span class="fc-check-icon" aria-hidden="true">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
											<circle cx="12" cy="12" r="10"/>
											<polyline points="8 12.5 11 15.5 16.5 9.5"/>
										</svg>
									</span>
									<span><?php echo esc_html( $m ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</article>
				<?php endif; ?>

				<article id="jadwal" class="fc-detail-block">
					<h2 class="fc-detail-heading">Jadwal Pelatihan Tersedia</h2>
					<div class="fc-table-wrap">
						<table class="fc-schedule-table">
							<thead>
								<tr>
									<th scope="col">Tanggal</th>
									<th scope="col">Tempat</th>
									<th scope="col">Kota</th>
								</tr>
							</thead>
							<tbody>
								<?php if ( ! empty( $jadwal_lines ) ) : ?>
									<?php foreach ( $jadwal_lines as $row ) : ?>
										<?php
										$cols   = array_map( 'trim', explode( '|', $row ) );
										$c_tgl  = $cols[0] ?? $tanggal_label;
										$c_tmp  = $cols[1] ?? 'Training Center FRESH';
										$c_kota = $cols[2] ?? $lokasi_label;
										?>
										<tr>
											<td>
												<span class="fc-schedule-date">
													<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
														<rect x="3" y="4" width="18" height="18" rx="2"/>
														<line x1="16" y1="2" x2="16" y2="6"/>
														<line x1="8" y1="2" x2="8" y2="6"/>
														<line x1="3" y1="10" x2="21" y2="10"/>
													</svg>
													<?php echo esc_html( $c_tgl ); ?>
												</span>
											</td>
											<td><?php echo esc_html( $c_tmp ); ?></td>
											<td><?php echo esc_html( $c_kota ); ?></td>
										</tr>
									<?php endforeach; ?>
								<?php else : ?>
									<tr>
										<td><?php echo esc_html( $tanggal_label ); ?></td>
										<td>Konfirmasi via Tim Konsultan</td>
										<td><?php echo esc_html( $lokasi_label ); ?></td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</article>
			</div>

			<aside class="fc-detail-sidebar" id="form-daftar-cepat" aria-label="Formulir Pendaftaran Cepat">
				<div class="fc-quick-form-card">
					<form id="fc-quick-reg-form" class="fc-form" novalidate>
						<input type="hidden" name="form_source" value="Form Detail Pelatihan">
						<input type="hidden" name="metode_pelatihan" value="<?php echo esc_attr( $metode_label ); ?>">
						<input type="hidden" name="lokasi_pelatihan" value="<?php echo esc_attr( $lokasi_label ); ?>">

						<div class="fc-field">
							<label for="q_nama">Nama Lengkap <span class="fc-req">*</span></label>
							<input type="text" id="q_nama" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>
							<span class="fc-field-error" data-error-for="nama_lengkap"></span>
						</div>

						<div class="fc-field">
							<label for="q_perusahaan">Nama Perusahaan <span class="fc-req">*</span></label>
							<input type="text" id="q_perusahaan" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required>
							<span class="fc-field-error" data-error-for="nama_perusahaan"></span>
						</div>

						<div class="fc-field">
							<label for="q_email">Email <span class="fc-req">*</span></label>
							<input type="email" id="q_email" name="email" placeholder="Masukkan email Anda" required>
							<span class="fc-field-error" data-error-for="email"></span>
						</div>

						<div class="fc-field">
							<label for="q_phone">No. HP <span class="fc-req">*</span></label>
							<input type="tel" id="q_phone" name="no_hp" placeholder="Masukkan nomor HP Anda" required>
							<span class="fc-field-error" data-error-for="no_hp"></span>
						</div>

						<div class="fc-field">
							<label for="q_judul">Judul Pelatihan <span class="fc-req">*</span></label>
							<input type="text" id="q_judul" name="judul_pelatihan" value="<?php echo esc_attr( get_the_title() ); ?>" required>
							<span class="fc-field-error" data-error-for="judul_pelatihan"></span>
						</div>

						<div class="fc-field">
							<label for="q_pesan">Pesan</label>
							<textarea id="q_pesan" name="pesan" rows="3" placeholder="Tulis pesan atau kebutuhan jumlah peserta Anda"></textarea>
							<span class="fc-field-error" data-error-for="pesan"></span>
						</div>

						<div class="fc-form-alert" id="fc-quick-form-alert" role="status" hidden></div>

						<button type="submit" class="fc-btn fc-btn--primary fc-btn--full" data-submit-btn>
							<span class="fc-btn__text">Daftar Pelatihan Sekarang</span>
							<span class="fc-btn__spinner" aria-hidden="true" hidden></span>
						</button>
					</form>
				</div>
			</aside>
		</div>
	</section>

	<?php
	$related_query = new WP_Query(
		array(
			'post_type'      => 'pelatihan',
			'posts_per_page' => 3,
			'post__not_in'   => array( $post_id ),
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	if ( $related_query->have_posts() ) :
		?>
		<section class="fc-related-section">
			<div class="fc-container">
				<h2 class="fc-detail-heading">Pelatihan yang Mungkin Anda Butuhkan</h2>
				<div class="fc-card-grid">
					<?php
					while ( $related_query->have_posts() ) :
						$related_query->the_post();
						fc_render_training_card( get_the_ID() );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
endwhile;
get_footer();
