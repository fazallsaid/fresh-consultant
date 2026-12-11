<?php
/**
 * Template halaman standar (Tentang Kami, Artikel, Aktivitas, Kontak).
 *
 * @package FreshConsultant
 */

get_header();
?>

<main id="main-content" class="fc-main fc-static-page">
	<div class="fc-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article class="fc-page-card">
				<header class="fc-page-card__head">
					<h1><?php the_title(); ?></h1>
				</header>
				<div class="fc-prose">
					<?php the_content(); ?>
				</div>
				<div class="fc-page-card__cta">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn--outline">Lihat Program Pelatihan</a>
					<a href="<?php echo esc_url( fc_get_registration_url() ); ?>" class="fc-btn fc-btn--primary">Daftar Pelatihan</a>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
