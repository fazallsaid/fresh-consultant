<?php
/**
 * Template Name: Pendaftaran Pelatihan (Multi-Step)
 * Halaman Pendaftaran Pelatihan 3 Langkah (Design 1.3).
 *
 * @package FreshConsultant
 */

get_header();

$prefill_judul = isset( $_GET['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) : '';
?>

<main id="main-content" class="fc-main fc-reg-page">
	<div class="fc-container">
		<div class="fc-reg-card">
			<div class="fc-reg-card__side">
				<div class="fc-reg-card__side-head">
					<h1>Pendaftaran Pelatihan</h1>
					<p>Lengkapi data secara bertahap</p>
				</div>
				<?php fc_render_registration_visual(); ?>
			</div>

			<div class="fc-reg-card__main">
				<h2 class="fc-reg-card__heading">Daftarkan kebutuhan pelatihan Anda</h2>

				<div class="fc-stepper" aria-label="Progres langkah pendaftaran">
					<div class="fc-stepper__bars" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" id="fc-stepper-progress">
						<span class="fc-stepper__bar is-active" data-bar="1"></span>
						<span class="fc-stepper__bar" data-bar="2"></span>
						<span class="fc-stepper__bar" data-bar="3"></span>
					</div>
					<div class="fc-stepper__meta">
						<span id="fc-step-counter">Langkah 1 dari 3</span>
						<span id="fc-step-label">Kebutuhan Pelatihan</span>
					</div>
				</div>

				<form id="fc-multistep-form" class="fc-form" novalidate>
					<input type="hidden" name="form_source" value="Form Multi-Step Pendaftaran">

					<div class="fc-step-pane is-active" data-step="1">
						<h3 class="fc-step-pane__title">Informasi Pelatihan</h3>
						<div class="fc-form-row fc-form-row--2">
							<div class="fc-field">
								<label for="ms_judul">Judul Pelatihan <span class="fc-req">*</span></label>
								<input type="text" id="ms_judul" name="judul_pelatihan" value="<?php echo esc_attr( $prefill_judul ); ?>" placeholder="Masukkan judul pelatihan" required>
								<span class="fc-field-error" data-error-for="judul_pelatihan"></span>
							</div>
							<div class="fc-field">
								<label for="ms_peserta">Jumlah Peserta <span class="fc-req">*</span></label>
								<input type="text" id="ms_peserta" name="jumlah_peserta" placeholder="Contoh: 10 Peserta" required>
								<span class="fc-field-error" data-error-for="jumlah_peserta"></span>
							</div>
						</div>
						<div class="fc-field">
							<label for="ms_perusahaan">Nama Perusahaan <span class="fc-req">*</span></label>
							<input type="text" id="ms_perusahaan" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required>
							<span class="fc-field-error" data-error-for="nama_perusahaan"></span>
						</div>
						<div class="fc-step-actions fc-step-actions--end">
							<button type="button" class="fc-btn fc-btn--primary" data-next-step="2">
								<span>Selanjutnya</span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
									<polyline points="9 18 15 12 9 6"/>
								</svg>
							</button>
						</div>
					</div>

					<div class="fc-step-pane" data-step="2" hidden>
						<h3 class="fc-step-pane__title">Jadwal, Metode &amp; Lokasi</h3>
						<div class="fc-form-row fc-form-row--2">
							<div class="fc-field">
								<label for="ms_metode">Metode Pelatihan <span class="fc-req">*</span></label>
								<select id="ms_metode" name="metode_pelatihan" required>
									<option value="">Pilih metode</option>
									<option value="Online">Online (Live Class)</option>
									<option value="Tatap Muka (Offline)">Tatap Muka (Offline)</option>
									<option value="Blended Learning">Blended Learning</option>
									<option value="In-House Training">In-House Training</option>
								</select>
								<span class="fc-field-error" data-error-for="metode_pelatihan"></span>
							</div>
							<div class="fc-field">
								<label for="ms_sertifikasi">Jenis Sertifikasi <span class="fc-req">*</span></label>
								<select id="ms_sertifikasi" name="jenis_sertifikasi" required>
									<option value="">Pilih jenis sertifikasi</option>
									<option value="Sertifikasi KEMNAKER RI">Sertifikasi KEMNAKER RI</option>
									<option value="Sertifikasi BNSP">Sertifikasi BNSP</option>
									<option value="Non Sertifikasi (Internal)">Non Sertifikasi</option>
								</select>
								<span class="fc-field-error" data-error-for="jenis_sertifikasi"></span>
							</div>
						</div>
						<div class="fc-form-row fc-form-row--2">
							<div class="fc-field">
								<label for="ms_tanggal">Rencana Tanggal Pelaksanaan <span class="fc-req">*</span></label>
								<input type="date" id="ms_tanggal" name="rencana_tanggal" required>
								<span class="fc-field-error" data-error-for="rencana_tanggal"></span>
							</div>
							<div class="fc-field">
								<label for="ms_lokasi">Kota / Lokasi Pelatihan <span class="fc-req">*</span></label>
								<input type="text" id="ms_lokasi" name="lokasi_pelatihan" placeholder="Contoh: Yogyakarta / Online" required>
								<span class="fc-field-error" data-error-for="lokasi_pelatihan"></span>
							</div>
						</div>
						<div class="fc-step-actions">
							<button type="button" class="fc-btn fc-btn--outline" data-prev-step="1">Sebelumnya</button>
							<button type="button" class="fc-btn fc-btn--primary" data-next-step="3">
								<span>Selanjutnya</span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
									<polyline points="9 18 15 12 9 6"/>
								</svg>
							</button>
						</div>
					</div>

					<div class="fc-step-pane" data-step="3" hidden>
						<h3 class="fc-step-pane__title">Data Kontak PIC &amp; Konfirmasi</h3>
						<div class="fc-form-row fc-form-row--2">
							<div class="fc-field">
								<label for="ms_nama">Nama Lengkap PIC <span class="fc-req">*</span></label>
								<input type="text" id="ms_nama" name="nama_lengkap" placeholder="Masukkan nama lengkap PIC" required>
								<span class="fc-field-error" data-error-for="nama_lengkap"></span>
							</div>
							<div class="fc-field">
								<label for="ms_phone">No. HP / WhatsApp <span class="fc-req">*</span></label>
								<input type="tel" id="ms_phone" name="no_hp" placeholder="Contoh: 081234567890" required>
								<span class="fc-field-error" data-error-for="no_hp"></span>
							</div>
						</div>
						<div class="fc-field">
							<label for="ms_email">Alamat Email <span class="fc-req">*</span></label>
							<input type="email" id="ms_email" name="email" placeholder="nama@perusahaan.co.id" required>
							<span class="fc-field-error" data-error-for="email"></span>
						</div>
						<div class="fc-field">
							<label for="ms_pesan">Catatan Tambahan (Opsional)</label>
							<textarea id="ms_pesan" name="pesan" rows="3" placeholder="Tuliskan catatan khusus jika ada"></textarea>
						</div>

						<div class="fc-summary-box" id="fc-step-summary" aria-label="Ringkasan pendaftaran"></div>
						<div class="fc-form-alert" id="fc-multistep-alert" role="status" hidden></div>

						<div class="fc-step-actions">
							<button type="button" class="fc-btn fc-btn--outline" data-prev-step="2">Sebelumnya</button>
							<button type="submit" class="fc-btn fc-btn--primary" data-submit-btn>
								<span class="fc-btn__text">Kirim Pendaftaran</span>
								<span class="fc-btn__spinner" aria-hidden="true" hidden></span>
							</button>
						</div>
					</div>
				</form>

				<div class="fc-reg-success" id="fc-reg-success" hidden>
					<div class="fc-reg-success__icon" aria-hidden="true">
						<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<polyline points="20 6 9 17 4 12"/>
						</svg>
					</div>
					<h3>Pendaftaran Berhasil Dikirim</h3>
					<p id="fc-reg-success-msg">Terima kasih, data kebutuhan pelatihan Anda telah kami terima. Tim konsultan FRESH akan segera menghubungi Anda.</p>
					<div class="fc-reg-success__actions">
						<button type="button" class="fc-btn fc-btn--outline" id="fc-reg-reset-btn">Daftarkan Program Lain</button>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn--primary">Kembali ke Katalog</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
