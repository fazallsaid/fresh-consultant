<?php
/**
 * Footer global PT FRESH GALANG MANDIRI.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kontak_sosial_url = fc_get_page_url( 'kontak' ) . '#sosial-media';
?>
<footer class="fc-footer">
	<div class="fc-container">
		<div class="fc-footer__top">
			<div class="fc-footer__brand-col">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-footer__logo" aria-label="FRESH Consultant">
					<?php fc_render_logo( 'light' ); ?>
				</a>
				<p class="fc-footer__company">PT FRESH GALANG MANDIRI</p>
				<address class="fc-footer__address">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</address>
				<div class="fc-footer__divider-short"></div>
				<?php fc_render_footer_badges(); ?>
			</div>

			<div class="fc-footer__nav-col">
				<h2 class="fc-footer__heading">Navigasi</h2>
				<ul class="fc-footer__links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
					<li><a href="<?php echo esc_url( fc_get_page_url( 'tentang-kami' ) ); ?>">Tentang Kami</a></li>
					<li><a href="<?php echo esc_url( fc_get_page_url( 'kontak' ) ); ?>">Kontak</a></li>
					<li><a href="<?php echo esc_url( fc_get_page_url( 'artikel' ) ); ?>">Artikel</a></li>
					<li><a href="<?php echo esc_url( fc_get_page_url( 'aktivitas' ) ); ?>">Aktivitas</a></li>
				</ul>
			</div>

			<div class="fc-footer__help-col">
				<h2 class="fc-footer__heading">Butuh bantuan?</h2>
				<ul class="fc-footer__contacts">
					<li>
						<a href="tel:+622744221986" class="fc-footer__contact-item">
							<span class="fc-footer__contact-icon" aria-hidden="true">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/>
								</svg>
							</span>
							<span>
								<span class="fc-footer__contact-label">Kontak</span>
								<strong class="fc-footer__contact-val">(0274) 422-1986</strong>
							</span>
						</a>
					</li>
					<li>
						<a href="mailto:fresh_consultant@yahoo.com" class="fc-footer__contact-item">
							<span class="fc-footer__contact-icon" aria-hidden="true">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<rect x="2" y="4" width="20" height="16" rx="2"/>
									<polyline points="22,6 12,13 2,6"/>
								</svg>
							</span>
							<span>
								<span class="fc-footer__contact-label">Email</span>
								<strong class="fc-footer__contact-val">fresh_consultant@yahoo.com</strong>
							</span>
						</a>
					</li>
				</ul>
			</div>
		</div>

		<div class="fc-footer__bottom">
			<p class="fc-footer__copy">Copyright <?php echo esc_html( date_i18n( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</p>
			<div class="fc-footer__socials" aria-label="Kanal Sosial Media">
				<a href="<?php echo esc_url( $kontak_sosial_url ); ?>" class="fc-social-btn" aria-label="LinkedIn PT Fresh Galang Mandiri">in</a>
				<a href="<?php echo esc_url( $kontak_sosial_url ); ?>" class="fc-social-btn" aria-label="Instagram PT Fresh Galang Mandiri">ig</a>
				<a href="<?php echo esc_url( $kontak_sosial_url ); ?>" class="fc-social-btn" aria-label="Facebook PT Fresh Galang Mandiri">f</a>
				<a href="<?php echo esc_url( $kontak_sosial_url ); ?>" class="fc-social-btn" aria-label="YouTube PT Fresh Galang Mandiri">yt</a>
				<a href="<?php echo esc_url( $kontak_sosial_url ); ?>" class="fc-social-btn" aria-label="TikTok PT Fresh Galang Mandiri">tt</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
