<?php
/**
 * Aset SVG untuk Logo FRESH Consultant, Badge Sertifikasi, dan Placeholder Foto K3.
 * Mendukung penggantian otomatis lewat Custom Logo & Featured Image WordPress.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render logo FRESH Consultant (fallback jika Custom Logo belum diunggah).
 *
 * @param string $variant 'dark' (untuk navbar putih) atau 'light' (untuk hero/footer gelap).
 */
function fc_render_logo( $variant = 'dark' ) {
	if ( 'dark' === $variant && has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	$main_color   = ( 'light' === $variant ) ? '#FFFFFF' : '#1D54B6';
	$accent_color = ( 'light' === $variant ) ? '#E2E8F0' : '#0F2A5F';
	?>
	<span class="fc-brand-mark fc-brand-mark--<?php echo esc_attr( $variant ); ?>" aria-label="FRESH Consultant">
		<svg width="136" height="38" viewBox="0 0 136 38" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
			<path d="M10 30C3 22 9 8 34 6C59 4 104 6 125 10" stroke="<?php echo esc_attr( $accent_color ); ?>" stroke-width="1.35" stroke-linecap="round" opacity="0.65"/>
			<path d="M18 34C44 37 94 32 120 24" stroke="<?php echo esc_attr( $main_color ); ?>" stroke-width="1.35" stroke-linecap="round" opacity="0.6"/>
			<text x="16" y="19" fill="<?php echo esc_attr( $accent_color ); ?>" font-family="Georgia, serif" font-size="14" font-weight="700" letter-spacing="2.2">FRESH</text>
			<text x="14" y="31" fill="<?php echo esc_attr( $main_color ); ?>" font-family="Plus Jakarta Sans, sans-serif" font-size="10.5" font-weight="800" font-style="italic" letter-spacing="0.4">Consultant</text>
		</svg>
	</span>
	<?php
}

/**
 * Render gambar thumbnail pelatihan atau placeholder ilustrasi K3 yang rapi.
 */
function fc_render_training_image( $post_id, $size = 'medium', $class = '' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail(
			$post_id,
			$size,
			array(
				'class'   => trim( 'fc-media-img ' . $class ),
				'loading' => 'lazy',
			)
		);
		return;
	}

	$title = get_the_title( $post_id );
	?>
	<div class="fc-photo-placeholder <?php echo esc_attr( $class ); ?>" role="img" aria-label="<?php echo esc_attr( 'Ilustrasi ' . $title ); ?>">
		<svg viewBox="0 0 320 220" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
			<rect width="320" height="220" fill="#E6EEF9"/>
			<rect x="20" y="24" width="64" height="196" rx="4" fill="#D4E2F4"/>
			<rect x="92" y="48" width="52" height="172" rx="4" fill="#DCE8F8"/>
			<rect x="32" y="40" width="12" height="12" fill="#FFFFFF" opacity="0.7"/>
			<rect x="54" y="40" width="12" height="12" fill="#FFFFFF" opacity="0.7"/>
			<rect x="32" y="64" width="12" height="12" fill="#FFFFFF" opacity="0.7"/>
			<rect x="54" y="64" width="12" height="12" fill="#FFFFFF" opacity="0.7"/>
			<circle cx="152" cy="96" r="18" fill="#F1C2A0"/>
			<path d="M132 94C132 82 141 73 152 73C163 73 172 82 172 94H132Z" fill="#FFFFFF"/>
			<rect x="128" y="92" width="48" height="5" rx="2.5" fill="#E2E8F0"/>
			<path d="M120 220V146C120 128 134 118 152 118C170 118 184 128 184 146V220H120Z" fill="#1E3A8A"/>
			<path d="M130 124H144V220H130V124Z" fill="#EA580C"/>
			<path d="M160 124H174V220H160V124Z" fill="#EA580C"/>
			<rect x="130" y="168" width="44" height="7" fill="#CBD5E1"/>
			<circle cx="222" cy="88" r="19" fill="#EAB693"/>
			<path d="M201 86C201 73 210 64 222 64C234 64 243 73 243 86H201Z" fill="#F97316"/>
			<rect x="197" y="84" width="50" height="5" rx="2.5" fill="#EA580C"/>
			<path d="M188 220V140C188 122 203 111 222 111C241 111 256 122 256 140V220H188Z" fill="#0F2A5F"/>
			<path d="M198 117H214V220H198V117Z" fill="#EA580C"/>
			<path d="M230 117H246V220H230V117Z" fill="#EA580C"/>
			<rect x="198" y="164" width="48" height="7" fill="#CBD5E1"/>
		</svg>
	</div>
	<?php
}

/**
 * Render visual placeholder untuk panel samping halaman pendaftaran (Design 1.3).
 */
function fc_render_registration_visual() {
	?>
	<div class="fc-reg-visual" role="img" aria-label="Ilustrasi praktisi K3 dengan helm proyek">
		<svg viewBox="0 0 320 340" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMax meet">
			<circle cx="160" cy="148" r="46" fill="#F2C6A6"/>
			<path d="M108 134C108 100 131 76 160 76C189 76 212 100 212 134H108Z" fill="#F8FAFC"/>
			<rect x="100" y="130" width="120" height="12" rx="6" fill="#E2E8F0"/>
			<path d="M150 78H170V128H150V78Z" fill="#E2E8F0" opacity="0.7"/>
			<rect x="128" y="144" width="26" height="14" rx="5" stroke="#1E293B" stroke-width="2.5" fill="#FFFFFF" fill-opacity="0.35"/>
			<rect x="166" y="144" width="26" height="14" rx="5" stroke="#1E293B" stroke-width="2.5" fill="#FFFFFF" fill-opacity="0.35"/>
			<line x1="154" y1="150" x2="166" y2="150" stroke="#1E293B" stroke-width="2.5"/>
			<path d="M64 340V250C64 214 96 196 160 196C224 196 256 214 256 250V340H64Z" fill="#172554"/>
			<path d="M134 198L160 242L186 198" fill="#1E3A8A"/>
			<rect x="168" y="232" width="96" height="74" rx="8" fill="#0F172A" stroke="#475569" stroke-width="3"/>
			<rect x="178" y="244" width="76" height="10" rx="3" fill="#22C55E" opacity="0.85"/>
			<rect x="178" y="262" width="54" height="6" rx="2" fill="#94A3B8"/>
			<rect x="178" y="274" width="66" height="6" rx="2" fill="#64748B"/>
		</svg>
	</div>
	<?php
}

/**
 * Render badge footer ALPK3 dan ISO (placeholder SVG bersih sesuai mockup).
 */
function fc_render_footer_badges() {
	?>
	<div class="fc-footer-badges">
		<div class="fc-badge-group">
			<span class="fc-badge-label">Terdaftar di</span>
			<div class="fc-badge-pill fc-badge-pill--wide" aria-label="ALPK3 Indonesia">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<circle cx="12" cy="12" r="10" fill="#16A34A"/>
					<path d="M12 6V18M6 12H18" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
				</svg>
				<span><strong>ALPK3</strong><small>INDONESIA</small></span>
			</div>
		</div>
		<div class="fc-badge-group">
			<span class="fc-badge-label">Tersertifikasi</span>
			<div class="fc-badge-iso-row">
				<span class="fc-badge-circle" aria-label="ISO 9001">ISO<small>9001</small></span>
				<span class="fc-badge-circle" aria-label="ISO 45001">ISO<small>45001</small></span>
			</div>
		</div>
	</div>
	<?php
}
