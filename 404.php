<?php get_header(); ?>

<main class="site-main page-404">
	<section class="error-404">
		<div class="error-404__inner container">

			<?php $label = dgs_get_option( '404_error_label', 'Error' ); ?>
			<span class="error-404__code">404 — <?php echo esc_html( $label ); ?></span>

			<?php $subheading = dgs_get_option( '404_subheading', 'Page not found.' ); ?>
			<h1 class="error-404__heading"><?php echo esc_html( $subheading ); ?></h1>

			<?php $desc = dgs_get_option( '404_description', "The page you are looking for doesn't exist or has been moved." ); ?>
			<p class="error-404__description"><?php echo wp_kses_post( $desc ); ?></p>

			<?php $cta = dgs_get_option( '404_cta_label', 'Go to Homepage' ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
				<?php echo esc_html( $cta ); ?>
			</a>

		</div>
	</section>
</main>

<?php get_footer(); ?>
